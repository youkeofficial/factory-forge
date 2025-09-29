<?php

namespace App\Core;

class EnvManager
{
    private array $data = [];
    private string $path;

    public function __construct()
    {
        $this->path = getcwd() . "/../.env";
        $this->load();
    }

    private function load(): void
    {
        if (!file_exists($this->path)) {
            throw new \RuntimeException(".env introuvable à {$this->path}");
        }

        $lines = file($this->path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) continue;

            [$key, $value] = array_pad(explode('=', $line, 2), 2, null);
            $this->data[trim($key)] = trim($value);
        }
    }

    public function get(string $key, $default = null)
    {
        return $this->data[$key] ?? $default;
    }

    public function set(string $key, string $value): void
    {
        $this->data[$key] = $value;
    }

    public function save(): void
    {
        $lines = [];
        foreach ($this->data as $key => $value) {
            $lines[] = "{$key}={$value}";
        }

        file_put_contents($this->path, implode("\n", $lines));
    }

    public function all(): array
    {
        return $this->data;
    }
}
