<?php

namespace App\Core\Http;

use App\Core\MiniBlade;



class Response
{
    protected int $statusCode = 200;
    protected array $headers = [];
    protected string $content = '';

    public function __construct(string $content = '', int $status = 200, array $headers = [])
    {
        $this->setContent($content);
        $this->setStatusCode($status);
        $this->headers = $headers;
    }

    // --- Setter du contenu
    public function setContent(string $content): self
    {
        $this->content = $content;
        return $this;
    }

    // --- Getter du contenu
    public function getContent(): string
    {
        return $this->content;
    }

    // --- Status code
    public function setStatusCode(int $code): self
    {
        $this->statusCode = $code;
        return $this;
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    // --- Headers
    public function header(string|array $key, ?string $value): self
    {
        if (is_array($key)) {
            foreach ($key as $k => $v) {
                $this->headers[$k] = $v;
            }
            return $this;
        }
        $this->headers[$key] = $value ?? $key;
        return $this;
    }

    public function getHeaders(): array
    {
        return $this->headers;
    }

    // --- Formats de sortie
    public static function text(string $content, int $status = 200): self
    {
        return (new self($content, $status))->header('Content-Type', 'text/plain; charset=utf-8');
    }

    public static function html(string $content, int $status = 200): self
    {
        return (new self($content, $status))->header('Content-Type', 'text/html; charset=utf-8');
    }

    public static function json(array|object $data, int $status = 200): self
    {
        return (new self(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), $status))
            ->header('Content-Type', 'application/json');
    }

    public static function file(string $path, ?string $downloadName, int $status = 200): self
    {
        if (!file_exists($path)) {
            return self::text("File not found", 404);
        }

        $response = new self(file_get_contents($path), $status);
        $mimeType = mime_content_type($path) ?: 'application/octet-stream';
        $response->header('Content-Type', $mimeType);

        if ($downloadName) {
            $response->header('Content-Disposition', 'attachment; filename="' . basename($downloadName) . '"');
        }

        return $response;
    }

    // --- Redirection
    public static function redirect(string $url, int $status = 302): self
    {
        return (new self('', $status))->header('Location', $url);
    }

    // --- No Content (204)
    public static function noContent(): self
    {
        return new self('', 204);
    }
    // --- Envoyer la réponse
    public function send(): void
    {
        // Status
        http_response_code($this->statusCode);

        // Headers
        foreach ($this->headers as $key => $value) {
            header("$key: $value");
        }

        // Contenu
        echo $this->content;
    }

    public static function view(string $template, array $data = [], int $status = 200): mixed
    {
        $blade = new MiniBlade(null);
        http_response_code($status);
        $html = $blade->render($template, $data);
        return (new self($html, $status))->header('Content-Type', 'text/html; charset=utf-8');
        // exit;
    }
}
