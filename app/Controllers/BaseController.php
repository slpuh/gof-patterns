<?php

namespace App\Controllers;

class BaseController
{
    protected function render(string $view, array $data = []): void
    {
        extract($data);
        require __DIR__ . '/../Views/' . $view . '.php';
    }

    protected function notFound(string $message = 'The requested page does not exist or has been moved.'): void
    {
        http_response_code(404);
        $this->render('errors/error', [
            'code' => 404,
            'title' => 'Page Not Found',
            'message' => $message,
        ]);
    }

    protected function error(int $code = 500, string $title = 'Error', string $message = 'An unexpected error occurred.'): void
    {
        http_response_code($code);
        $this->render('errors/error', [
            'code' => $code,
            'title' => $title,
            'message' => $message,
        ]);
    }
}
