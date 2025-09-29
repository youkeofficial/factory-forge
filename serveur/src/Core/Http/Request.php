<?php

namespace App\Core\Http;

class Request
{
    protected array $query;
    protected array $post;
    protected array $files;
    protected array $server;
    protected string $rawBody;
    protected array $all;

    public function __construct()
    {
        $this->query   = $_GET ?? [];
        $this->post    = $_POST ?? [];
        $this->files   = $_FILES ?? [];
        $this->server  = $_SERVER ?? [];
        $this->all  = array_merge($this->query, $this->post);
        $this->rawBody = file_get_contents('php://input') ?: '';
    }

    // --- Accès aux Query Params
    public function query(?string $key, mixed $default = null): mixed
    {
        if ($key === null) return $this->query;
        return $this->query[$key] ?? $default;
    }

    // --- Accès aux Post Params
    public function input(?string $key, mixed $default = null): mixed
    {
        if ($key === null) return $this->all;
        return $this->all[$key] ?? $default;
    }

    // --- Accès aux fichiers uploadés
    public function file(string $key): ?array
    {
        return $this->files[$key] ?? null;
    }

    // --- Headers
    public function header(?string $key): string|array|null
    {
        $headers = [];

        foreach ($this->server as $name => $value) {
            if (str_starts_with($name, 'HTTP_')) {
                $headerName = str_replace('_', '-', substr($name, 5));
                $headers[$headerName] = $value;
            }
        }

        if ($key === null) {
            return $headers;
        }

        $normalizedKey = strtoupper(str_replace('-', '_', $key));
        return $headers[$normalizedKey] ?? null;
    }

    // --- JSON Body
    public function json(): array
    {
        $decoded = json_decode($this->rawBody, true);
        return is_array($decoded) ? $decoded : [];
    }

    // --- Méthode HTTP
    public function method(): string
    {
        $method = "GET";
        if (isset($this->all['_method']) || isset($this->all['_METHOD'])) {
            $method = $this->all['_method'] ?? $this->all['_METHOD'];
        }
        $method = match (strtoupper($method)) {
            'GET' => 'GET',
            'POST' => 'POST',
            'PUT' => 'PUT',
            'PATCH' => "PUT",
            default => $this->server['REQUEST_METHOD'] ?? 'GET',
        };
        return strtoupper($method);
    }

    // --- URI demandée
    public function uri(): string
    {
        $uri = $this->server['REQUEST_URI'] ?? '/';
        return strtok($uri, '?'); // sans query string
    }

    // --- route
    public function route(): array
    {
        $uri = $this->query['route'] ?? '/';
        return explode(".", $uri); // sans query string
    }
}
