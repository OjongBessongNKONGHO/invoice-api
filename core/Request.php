<?php
declare(strict_types=1);

class Request
{
    public string $method;
    public string $path;
    public array $body;
    public array $query;
    public array $headers;

    public function __construct()
    {
        $this->method  = $_SERVER['REQUEST_METHOD'];
        $rawPath       = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $basePath      = '/invoice-api';
        $this->path    = str_starts_with($rawPath, $basePath)
                         ? substr($rawPath, strlen($basePath))
                         : $rawPath;
        $this->path    = $this->path === '' ? '/' : $this->path;
        $this->body    = json_decode(file_get_contents('php://input'), true) ?? [];
        $this->query   = $_GET;
        $this->headers = getallheaders();
    }
}