<?php
declare(strict_types=1);

require_once __DIR__ . '/core/Request.php';
require_once __DIR__ . '/core/Response.php';
require_once __DIR__ . '/core/Router.php';
require_once __DIR__ . '/core/Model.php';
require_once __DIR__ . '/core/MiddlewareBasic.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Invoice.php';
require_once __DIR__ . '/controllers/InvoiceController.php';
require_once __DIR__ . '/middleware/AuthMiddleware.php';

// Pass the database connection to the model
Invoice::setDatabase($pdo);

$request    = new Request();
$router     = new Router();
$controller = new InvoiceController();

// Run auth middleware on every request
$auth = new AuthMiddleware();
$auth->handle($request);

// Public routes
$router->add('GET',  '/ping',     function(Request $request) {
    Response::json(['message' => 'pong']);
});

$router->add('POST', '/invoices', function(Request $request) use ($controller) {
    $controller->store($request);
});

// Protected routes
$router->add('GET',    '/invoices',            function(Request $request) use ($controller) {
    $controller->index($request);
});

$router->add('GET',    '/invoices/{id}',       function(Request $request, string $id) use ($controller) {
    $controller->show($request, $id);
});

$router->add('PUT',    '/invoices/{id}',       function(Request $request, string $id) use ($controller) {
    $controller->update($request, $id);
});

$router->add('DELETE', '/invoices/{id}',       function(Request $request, string $id) use ($controller) {
    $controller->destroy($request, $id);
});

$router->add('GET',    '/invoices/{id}/total', function(Request $request, string $id) use ($controller) {
    $controller->total($request, $id);
});

$router->add('GET',    '/stats',               function(Request $request) use ($controller) {
    $controller->stats($request);
});

$router->dispatch($request);