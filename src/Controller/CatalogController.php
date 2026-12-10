<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\BaseController;
use App\Repository\ProductRepository;

class CatalogController extends BaseController
{
    public function __construct(
        private ProductRepository $repository
    ) {
    }

    /**
     * Список товаров с фильтрацией и сортировкой (GET /catalog)
     */
    public function index(): void
    {
        $rawCategory = $_GET['category'] ?? '';
        $selectedCategory = ($rawCategory !== '' && is_numeric($rawCategory))
            ? (int)$rawCategory
            : null;

        $allowedSorts = ['name', 'price', 'price_desc'];
        $sort = $_GET['sort'] ?? 'name';
        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'name';
        }

        $products = $this->repository->findAll($selectedCategory, $sort);
        $categories = $this->repository->getAllCategories();

        $this->render('catalog', [
            'products'         => $products,
            'categories'       => $categories,
            'selectedCategory' => $selectedCategory,
            'currentSort'      => $sort,
        ], 'Каталог — Учебный магазин');
    }

    /**
     * Детальная страница товара (GET /product?id=1 или GET /catalog/1)
     */
    public function show(?int $routeId = null): void
    {
        $rawId = $routeId ?? ($_GET['id'] ?? null);
        $id = ($rawId !== null && is_numeric($rawId)) ? (int)$rawId : 0;

        $product = $id > 0 ? $this->repository->findById($id) : null;

        if ($product === null) {
            http_response_code(404);
            $this->render('404', [
                'requestedUri' => $_SERVER['REQUEST_URI'] ?? '',
            ], '404 — Товар не найден');
            return;
        }

        $this->render('product', [
            'product' => $product,
        ], $product->getName() . ' — Учебный магазин');
    }
}
