<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/MiddlewareBasic.php';
require_once __DIR__ . '/../models/Invoice.php';

class AuthMiddleware extends MiddlewareBasic
{
    // Routes that do not need authentication
    private array $publicRoutes = [
        'GET /ping',
        'POST /invoices'
    ];

    public function handle(Request $request): void
    {
        $routeKey = $request->method . ' ' . $request->path;

        // Check if this is a public route
        foreach ($this->publicRoutes as $public) {
            if ($routeKey === $public) {
                return;
            }
        }

        // Also allow public routes with dynamic segments
        if ($request->method === 'POST' && $request->path === '/invoices') {
            return;
        }

        // Read the Authorization header
        $authHeader = $request->headers['Authorization'] ?? '';

        if (empty($authHeader)) {
            Response::error('Missing Authorization header', 401);
            exit;
        }

        // Remove "Bearer " prefix
        if (!str_starts_with($authHeader, 'Bearer ')) {
            Response::error('Invalid Authorization format', 401);
            exit;
        }

        $token = trim(substr($authHeader, 7));

        if (empty($token)) {
            Response::error('Missing token', 401);
            exit;
        }

        // Check if the token exists in the database
        $invoice = Invoice::findByToken($token);

        if (!$invoice) {
            Response::error('Invalid token', 401);
            exit;
        }
    }
}