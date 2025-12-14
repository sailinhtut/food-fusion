<?php

class View
{
    public static function render(string $path, array $data = [])
    {
        $engine = new TemplateEngine();

        $viewFile = self::resolvePath($path);
        if (!file_exists($viewFile)) {
            throw new Exception("View not found: $viewFile");
        }

        echo $engine->render($viewFile, $data);
    }

    public static function resolvePath(string $path): string
    {
        $file = str_replace('.', '/', $path) . '.php';
        return __DIR__ . '/../../../views/' . $file;
    }
}

class TemplateEngine
{
    protected array $sections = [];
    protected array $stacks   = [];
    protected array $componentData = [];
    protected ?string $extends = null;

    public function render(string $file, array $data = [])
    {
        extract($data);

        ob_start();
        include $file;
        $content = ob_get_clean();

        // Handle extends first
        $content = $this->parseExtends($content);
        $content = $this->parseHasSection($content);
        $content = $this->parseHasNotSection($content);
        $content = $this->parseSections($content);
        $content = $this->parsePush($content);


        if ($this->extends !== null) {
            $parent = $this->extends;
            $this->extends = null;

            $parentPath = View::resolvePath($parent);
            $parentContent = $this->render($parentPath, $data);

            $parentContent = $this->parseYields($parentContent);
            $parentContent = $this->parseStack($parentContent);
            $parentContent = $this->parseComponents($parentContent);
            $parentContent = $this->parseEcho($parentContent, $data);

            return $parentContent;
        }

        // No extends — parse components on the current file
        $content = $this->parseYields($content);
        $content = $this->parseStack($content);
        $content = $this->parseComponents($content);
        $content = $this->parseEcho($content, $data);

        return $content;
    }



    protected function parseExtends(string $content): string
    {
        if (preg_match('/@extends\(\'(.+?)\'\)/', $content, $m)) {
            $this->extends = $m[1];
            return str_replace($m[0], '', $content); // remove @extends tag
        }
        return $content;
    }

    protected function parseSections(string $content): string
    {
        return preg_replace_callback('/@section\(\'(.+?)\'\)(.*?)@endsection/s', function ($m) {
            $this->sections[$m[1]] = $m[2];
            return '';
        }, $content);
    }

    protected function parseYields(string $content): string
    {
        return preg_replace_callback('/@yield\(\'(.+?)\'\)/', function ($m) {
            return $this->sections[$m[1]] ?? '';
        }, $content);
    }

    protected function parsePush(string $content): string
    {
        return preg_replace_callback('/@push\(\'(.+?)\'\)(.*?)@endpush/s', function ($m) {
            $this->stacks[$m[1]][] = $m[2];
            return '';
        }, $content);
    }

    protected function parseStack(string $content): string
    {
        return preg_replace_callback('/@stack\(\'(.+?)\'\)/', function ($m) {
            return implode("\n", $this->stacks[$m[1]] ?? []);
        }, $content);
    }

    protected function parseComponents(string $content): string
    {
        return preg_replace_callback(
            '/@component\(\s*\'(.+?)\'\s*(?:,\s*(\[.*?\]))?\s*\)(.*?)((?=@endcomponent)|$)(?:@endcomponent)?/s',
            function ($m) {
                $component = $m[1];

                // Parse data safely
                $data = isset($m[2]) ? @eval("return {$m[2]};") : [];
                if (!is_array($data)) $data = [];

                // Slot content (optional)
                $slot = trim($m[3] ?? '');

                $componentPath = View::resolvePath("components.$component");
                if (!file_exists($componentPath)) {
                    die("Component file not found: $componentPath");
                }

                extract($data);

                ob_start();
                $slotContent = $slot;
                include $componentPath;
                return ob_get_clean();
            },
            $content
        );
    }

    protected function parseHasSection(string $content): string
    {
        return preg_replace_callback(
            '/@hasSection\(\'(.+?)\'\)(.*?)@endhasSection/s',
            fn($m) => isset($this->sections[$m[1]]) ? $m[2] : '',
            $content
        );
    }

    protected function parseHasNotSection(string $content): string
    {
        return preg_replace_callback(
            '/@hasNotSection\(\'(.+?)\'\)(.*?)@endhasNotSection/s',
            fn($m) => !isset($this->sections[$m[1]]) ? $m[2] : '',
            $content
        );
    }

    protected function parseEcho(string $content, array $data = []): string
    {
        // Escaped: {{ $var }}
        $content = preg_replace_callback('/\{\{\s*(.+?)\s*\}\}/s', function ($m) use ($data) {
            extract($data); // bring $message and others into this scope

            try {
                $value = eval("return {$m[1]};");
            } catch (\Throwable $e) {
                $value = null;
            }

            return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
        }, $content);

        // Raw: {!! $var !!}
        $content = preg_replace_callback('/\{\!\!\s*(.+?)\s*\!\!\}/s', function ($m) use ($data) {
            extract($data);
            try {
                return eval("return {$m[1]};");
            } catch (\Throwable $e) {
                return '';
            }
        }, $content);

        return $content;
    }
}
