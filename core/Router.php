<?php
declare(strict_types=1);

class Router
{
    private array $routes = [];

    public function add(string $method, string $path, callable $handler): void
    {
        $this->routes[] = [
            'method'  => strtoupper($method),
            'path'    => $path,
            'handler' => $handler
        ];
    }

    public function dispatch(Request $request): void
    {
        foreach ($this->routes as $route) {
            $pattern = $this->buildPattern($route['path']);
            if (
                $route['method'] === $request->method &&
                preg_match($pattern, $request->path, $matches)
            ) {
                array_shift($matches);
                call_user_func($route['handler'], $request, ...$matches);
                return;
            }
        }
        Response::notFound('Route not found');
    }

    private function buildPattern(string $path): string
    {
        $pattern = preg_replace('/\{[a-z]+\}/', '([^/]+)', $path);
        return '#^' . $pattern . '$#';
    }
}