<?php

abstract class Model
{
    protected string $table = '';
    protected string $primaryKey = 'id';
    protected array $fillable = [];
    protected array $casts = [];
    protected array $relations = [];
    protected array $attributes = [];
    protected array $hidden = [];


    protected $query = [
        'select' => '*',
        'where' => [],
        'orderBy' => '',
        'limit' => '',
        'with' => [],
    ];

    public function __construct($attributes = [])
    {
        $this->fill($attributes);
    }


    public static function query()
    {
        return new static();
    }

    public static function all()
    {
        return static::query()->get();
    }

    public static function find($id)
    {
        return static::query()->where((new static)->primaryKey, $id)->first();
    }

    public function where($column, $value)
    {
        $this->query['where'][] = [$column, '=', $value];
        return $this;
    }



    public function orderBy($column, $direction = 'ASC')
    {
        $this->query['orderBy'] = " ORDER BY {$column} {$direction} ";
        return $this;
    }

    public function limit($count)
    {
        $this->query['limit'] = " LIMIT {$count} ";
        return $this;
    }

    public function with($relations)
    {
        $this->query['with'] = is_array($relations) ? $relations : [$relations];
        return $this;
    }


    public function buildQuery()
    {
        $sql = "SELECT {$this->query['select']} FROM {$this->table}";
        $params = [];

        if (!empty($this->query['where'])) {
            $sql .= " WHERE ";
            $clauses = [];

            // foreach ($this->query['where'] as $w) {
            //     [$col, $op, $val] = $w;
            //     $clauses[] = "$col $op ?";
            //     $params[] = $val;
            // }

            foreach ($this->query['where'] as $index => $w) {

                // FORMAT A: normal where()
                if (isset($w[0], $w[1], $w[2])) {
                    $col = $w[0];
                    $op  = $w[1];
                    $val = $w[2];
                    $connector = $index === 0 ? '' : 'AND';
                } elseif (isset($w['type']) && $w['type'] === 'in') {
                    $connector = $index === 0 ? '' : strtoupper($w['connector']);
                    $col = $w['column'];

                    // (?, ?, ?, ...)
                    $placeholders = implode(',', array_fill(0, count($w['values']), '?'));

                    $clauses[] = ($connector ? "$connector " : "") . "$col IN ($placeholders)";

                    foreach ($w['values'] as $v) {
                        $params[] = $v;
                    }

                    continue;
                }

                // FORMAT B: whereLike(), orWhereLike()
                else {
                    $connector = $index === 0 ? '' : strtoupper($w['connector'] ?? 'AND');
                    $col = $w['column'];
                    $op  = $w['operator'];
                    $val = $w['value'];
                }



                $clauses[] = ($connector ? "$connector " : "") . "$col $op ?";
                $params[] = $val;
            }




            $sql .= implode(' ', $clauses);
        }

        $sql .= $this->query['orderBy'];
        $sql .= $this->query['limit'];

        return [$sql, $params];
    }

    public function get()
    {
        [$sql, $params] = $this->buildQuery();

        $stmt = DatabaseService::getInstance()->query($sql, $params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $models = array_map(fn($row) => new static($row), $rows);

        // EAGER LOAD RELATIONS
        foreach ($models as $m) {
            $m->loadRelations($this->query['with']);
        }

        return $models;
    }

    public function first()
    {
        $this->limit(1);
        $data = $this->get();
        return $data[0] ?? null;
    }

    public function whereIn($column, array $values)
    {
        $this->query['where'][] = [
            'type'      => 'in',
            'column'    => $column,
            'values'    => $values,
            'connector' => 'AND'
        ];
        return $this;
    }

    public function whereLike($column, $value)
    {
        $this->query['where'][] = [
            'connector' => 'AND',
            'column'    => $column,
            'operator'  => 'LIKE',
            'value'     => "%{$value}%"
        ];
        return $this;
    }

    public function orWhereLike($column, $value)
    {
        $this->query['where'][] = [
            'connector' => 'OR',
            'column'    => $column,
            'operator'  => 'LIKE',
            'value'     => "%{$value}%"
        ];
        return $this;
    }


    public function save()
    {
        $attrs = $this->attributes;
        $pk = $this->primaryKey;

        $db = DatabaseService::getInstance();

        //         if (!isset($attrs[$pk])) {
        //             // INSERT
        //             $columns = array_keys($attrs);
        //             $values = array_values($attrs);
        // 
        //             $placeholders = implode(',', array_fill(0, count($columns), '?'));
        //             $cols = implode(',', $columns);
        // 
        //             $sql = "INSERT INTO {$this->table} ($cols) VALUES ($placeholders)";
        //             $db->query($sql, $values);
        // 
        //             $this->attributes[$pk] = $db->getPDO()->lastInsertId();
        //         } 

        if (!isset($attrs[$pk])) {
            $columns = array_keys($attrs);
            $placeholders = implode(',', array_fill(0, count($columns), '?'));
            $cols = implode(',', $columns);

            $values = [];

            foreach ($attrs as $col => $value) {
                if (isset($this->casts[$col]) && $this->casts[$col] === 'array') {
                    $values[] = json_encode($value, JSON_UNESCAPED_UNICODE);
                } else {
                    $values[] = $value;
                }
            }

            $sql = "INSERT INTO {$this->table} ($cols) VALUES ($placeholders)";
            $db->query($sql, $values);

            $this->attributes[$pk] = $db->getPDO()->lastInsertId();
        } else {
            // UPDATE
            $set = [];
            $params = [];

            // foreach ($attrs as $col => $value) {
            //     if ($col == $pk) continue;
            //     $set[] = "$col = ?";
            //     $params[] = $value;
            // }

            foreach ($attrs as $col => $value) {
                if ($col == $pk) continue;

                if (isset($this->casts[$col]) && $this->casts[$col] === 'array') {
                    $json = json_encode($value, JSON_UNESCAPED_UNICODE);
                    $set[] = "$col = ?";
                    $params[] = $json;
                    continue;
                }

                $set[] = "$col = ?";
                $params[] = $value;
            }

            $params[] = $attrs[$pk];

            $sql = "UPDATE {$this->table} SET " . implode(',', $set) . " WHERE {$pk} = ?";
            $db->query($sql, $params);
        }

        return $this;
    }


    public function fill($data)
    {
        foreach ($data as $key => $value) {
            if (empty($this->fillable) || in_array($key, $this->fillable)) {

                // cast values
                if (isset($this->casts[$key])) {
                    $type = $this->casts[$key];

                    if ($type === 'array') {
                        if (is_array($value)) {
                            $this->attributes[$key] = $value;
                        } else {
                            $this->attributes[$key] = json_decode($value, true);
                        }
                    } elseif ($type === 'int') {
                        $this->attributes[$key] = (int)$value;
                    } elseif ($type === 'bool') {
                        $this->attributes[$key] = (bool)$value;
                    } else {
                        $this->attributes[$key] = $value;
                    }
                } else {
                    $this->attributes[$key] = $value;
                }
            }
        }
    }

    public function delete()
    {
        $pk = $this->primaryKey;

        if (!isset($this->attributes[$pk])) {
            throw new Exception("Cannot delete model without primary key.");
        }

        $db = DatabaseService::getInstance();
        $sql = "DELETE FROM {$this->table} WHERE {$pk} = ?";
        $db->query($sql, [$this->attributes[$pk]]);

        $this->attributes = [];
        $this->relations = [];

        return true;
    }


    public function __get($key)
    {
        if (array_key_exists($key, $this->relations)) {
            return $this->relations[$key];
        }

        if (array_key_exists($key, $this->attributes)) {
            return $this->attributes[$key];
        }

        return null;
    }

    public function __set($key, $value)
    {
        if (!empty($this->fillable) && !in_array($key, $this->fillable)) {
            return;
        }

        if (isset($this->casts[$key])) {
            $type = $this->casts[$key];

            if ($type === 'array') {
                $this->attributes[$key] = is_array($value) ? $value : json_decode($value, true);
                return;
            }

            if ($type === 'int') {
                $this->attributes[$key] = (int)$value;
                return;
            }

            if ($type === 'bool') {
                $this->attributes[$key] = (bool)$value;
                return;
            }
        }

        $this->attributes[$key] = $value;
    }

    public function belongsTo($model, $foreignKey, $ownerKey = 'id')
    {
        $m = $model::find($this->$foreignKey);
        return $m;
    }

    public function hasMany($model, $foreignKey, $localKey = 'id')
    {
        return $model::query()->where($foreignKey, $this->$localKey)->get();
    }

    public function belongsToMany($model, $pivotTable, $localKey, $foreignKey)
    {
        $sql = "
            SELECT m.* FROM {$model->table} m
            JOIN {$pivotTable} p ON p.{$foreignKey} = m.id
            WHERE p.{$localKey} = ?
        ";

        $stmt = DatabaseService::getInstance()->query($sql, [$this->id]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($r) => new $model($r), $rows);
    }

    /** Eager load */
    public function loadRelations($relations)
    {
        foreach ($relations as $relation) {
            if (method_exists($this, $relation)) {
                $this->relations[$relation] = $this->$relation();
            }
        }
    }

    public function paginate($perPage = 10, $page = 1)
    {
        $offset = ($page - 1) * $perPage;

        // Get total count for this query
        [$sql, $params] = $this->buildQuery();

        $countSql = "SELECT COUNT(*) as total FROM ({$sql}) as sub";
        $stmt = DatabaseService::getInstance()->query($countSql, $params);
        $totalItems = (int) $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // Apply limit for pagination
        $this->query['limit'] = " LIMIT {$offset}, {$perPage} ";
        $items = $this->get();

        // return (object)[
        //     'items' => $items,
        //     'page' => $page,
        //     'per_page' => $perPage,
        //     'total' => $totalItems, // total items for all pages
        //     'count' => count($items),
        // ];

        return new Pagination($items, $page, $perPage, $totalItems);
    }


    public function toArray(): array
    {
        $data = $this->attributes;

        // Cast values
        foreach ($this->casts as $key => $type) {
            if (isset($data[$key])) {
                settype($data[$key], $type);
            }
        }

        // Remove hidden fields
        foreach ($this->hidden as $field) {
            unset($data[$field]);
        }

        return $data;
    }

    public function toJson()
    {
        return json_encode($this->toArray());
    }
}


class Pagination
{
    public array $items;
    public int $page;
    public int $perPage;
    public int $total;

    public function __construct($items, $page, $perPage, $total)
    {
        $this->items = $items;
        $this->page = $page;
        $this->perPage = $perPage;
        $this->total = $total;
    }

    public function total()
    {
        return $this->total;
    }

    public function currentPage()
    {
        return $this->page;
    }

    public function lastPage()
    {
        return (int) ceil($this->total / $this->perPage);
    }

    public function firstItem()
    {
        return $this->total ? (($this->page - 1) * $this->perPage) + 1 : 0;
    }

    public function lastItem()
    {
        return min($this->page * $this->perPage, $this->total);
    }

    public function hasMorePages()
    {
        return $this->page < $this->lastPage();
    }

    public function previousPageUrl()
    {
        if ($this->page <= 1) return null;
        return trim("?page=" . ($this->page - 1), '/');
    }

    public function nextPageUrl()
    {
        if (!$this->hasMorePages()) return null;
        return trim("?page=" . ($this->page + 1), '/');
    }

    public function url($page)
    {
        return trim("?page=" . $page, '/');
    }

    public function onFirstPage()
    {
        return $this->page == 1;
    }
}
