<?php

class User extends Model
{
    protected string $table = 'users';

    protected array $fillable = [
        'id',
        'first_name',
        'last_name',
        'email',
        'profile',
        'role',
        'password',
        'remember_token',
        'created_at',
        'updated_at',
    ];

    protected array $casts = ['id' => 'int'];

    protected array $hidden = ['password', 'remember_token'];

    public function setPassword($value)
    {
        $this->attributes['password'] = password_hash($value, PASSWORD_BCRYPT);
    }

    public function setRememberToken($token)
    {
        $this->attributes['remember_token'] = password_hash($token, PASSWORD_BCRYPT);
    }

    public function recipes()
    {
        return $this->hasMany(Recipe::class, 'user_id');
    }
}
