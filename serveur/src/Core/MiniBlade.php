<?php

namespace App\Core;

class MiniBlade
{
    private string $viewsPath;
    private bool $dev = false;
    public function __construct(?string $viewsPath)
    {
        $this->viewsPath = $viewsPath != null ? rtrim($viewsPath, '/') :
            __DIR__ . '/../../resources/html';
        try {
            $env = new EnvManager();
            $mode = $env->get('mode');
            $this->dev = match ($mode) {
                'dev' => true,
                default => false,
            };
        } catch (\Throwable $th) {
            // throw $th;
        }
    }

    public function render(string $template, array $data = []): string
    {
        $templatePath = $this->viewsPath . '/' . $template . '.php';

        if (!file_exists($templatePath)) {
            throw new \Exception("Template '$template' introuvable !");
        }

        $content = file_get_contents($templatePath);

        // 1. Remplacer les {{ variable }} par echo htmlspecialchars($variable)
        $content = preg_replace_callback('/\{\{\s*(.+?)\s*\}\}/', function ($matches) use ($data) {
            $var = $matches[1];
            return '<?php print htmlspecialchars(' . $var . ' ?? ""); ?>';
        }, $content);

        // 2. Transformer @if(...) en if(...)
        $content = preg_replace('/@if\((.+?)\)/', '<?php if($1): ?>', $content);
        $content = preg_replace('/@elseif\((.+?)\)/', '<?php elseif($1): ?>', $content);
        $content = preg_replace('/@else/', '<?php else: ?>', $content);
        $content = preg_replace('/@endif/', '<?php endif; ?>', $content);

        // 3. Transformer @foreach(...) en foreach(...)
        $content = preg_replace('/@foreach\((.+?)\)/', '<?php foreach($1): ?>', $content);
        $content = preg_replace('/@endforeach/', '<?php endforeach; ?>', $content);
        $content = $this->hydrateScript($content);
        $content = $this->hydrateCss($content);
        // 4. Inclure les variables
        extract($data);
        extract(['mode' => $this->dev ? 'dev' : 'prod']);
        $tmpFile = sys_get_temp_dir() . '/mini_blade_' . md5($template) . '.php';
        file_put_contents($tmpFile, $content);

        ob_start();
        include $tmpFile;
        return ob_get_clean();
    }
    private function hydrateCss(string $content): string
    {
        return preg_replace_callback('/@style\(\'(.+?)\'\)/', function ($matches) {
            $file = $matches[1];
            // if ($this->dev) {
            //     return '<script type="module" src="http://localhost:5173/@vite/client"></script>' .
            //         '<script type="module" src="http://localhost:5173/src/' . $file . '.css"></script>';
            // }
            return '<link rel="stylesheet" href="/assets/' . $file . '.css">';
        }, $content);
    }

    private function hydrateScript(string $content): string
    {
        return preg_replace_callback('/@script\(\'(.+?)\'\)/', function ($matches) {
            $file = $matches[1];
            // if ($this->dev) {
            //     return '<script type="module" src="http://localhost:5173/src/' . $file . '.js"></script>';
            // }
            return '<script type="module" src="/assets/' . $file . '.js"></script>';
        }, $content);
    }
}
