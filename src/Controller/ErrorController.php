<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\BaseController;

class ErrorController extends BaseController
{
    /**
     * Страница 404 (GET /missing и любые неизвестные пути)
     */
    public function notFound(): void
    {
        http_response_code(404);

        $this->render('404', [
            'requestedUri' => $_SERVER['REQUEST_URI'] ?? '',
        ], '404 — Страница не найдена');
    }
}