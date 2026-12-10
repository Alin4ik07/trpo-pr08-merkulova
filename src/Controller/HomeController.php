<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\BaseController;

class HomeController extends BaseController
{
    private function loadPageData(): array
    {
        $jsonPath = BASE_PATH . '/dataset/pages.json';
        if (!file_exists($jsonPath)) {
            return [
                'store_name' => 'Учебный магазин',
                'tagline'    => 'Каталог учебных товаров',
                'benefits'   => [],
            ];
        }

        $json = file_get_contents($jsonPath);
        return json_decode($json, true) ?? [];
    }

    /**
     * Главная страница (GET /)
     */
    public function index(): void
    {
        $pageData = $this->loadPageData();

        $this->render('home', [
            'storeName' => $pageData['store_name'] ?? 'Учебный магазин',
            'tagline'   => $pageData['tagline'] ?? '',
            'benefits'  => $pageData['benefits'] ?? [],
        ], 'Главная — ' . ($pageData['store_name'] ?? 'Учебный магазин'));
    }

    /**
     * Страница «О проекте» (GET /about)
     */
    public function about(): void
    {
        $pageData = $this->loadPageData();

        $this->render('about', [
            'storeName' => $pageData['store_name'] ?? 'Учебный магазин',
            'tagline'   => $pageData['tagline'] ?? '',
            'benefits'  => $pageData['benefits'] ?? [],
        ], 'О магазине — ' . ($pageData['store_name'] ?? 'Учебный магазин'));
    }
}