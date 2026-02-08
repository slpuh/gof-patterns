<?php

require_once __DIR__ . '/../app/bootstrap.php';

use FastRoute\Dispatcher;

$dispatcher = FastRoute\simpleDispatcher(require __DIR__ . '/../routes/web.php');

$httpMethod = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$routeInfo = $dispatcher->dispatch($httpMethod, $uri);

switch ($routeInfo[0]) {
    case Dispatcher::NOT_FOUND:
        http_response_code(404);
        $code = 404;
        $title = 'Page Not Found';
        $message = 'The requested page does not exist or has been moved.';
        require __DIR__ . '/../app/Views/errors/error.php';
        break;

    case Dispatcher::METHOD_NOT_ALLOWED:
        http_response_code(405);
        $code = 405;
        $title = 'Method Not Allowed';
        $message = 'The HTTP method is not supported for this URL.';
        require __DIR__ . '/../app/Views/errors/error.php';
        break;

    case Dispatcher::FOUND:
        try {
            [$controllerName, $method] = explode('@', $routeInfo[1]);
            $controller = new ("App\\Controllers\\{$controllerName}")();
            $controller->$method(...$routeInfo[2]);
        } catch (\Throwable $e) {
            http_response_code(500);
            $code = 500;
            $title = 'Internal Server Error';
            $message = 'An unexpected error occurred. Please try again later.';
            App\Services\Logger::getLogger()->error($e->getMessage(), ['trace' => $e->getTrace()]);
            require __DIR__ . '/../app/Views/errors/error.php';
        }
        break;
}
