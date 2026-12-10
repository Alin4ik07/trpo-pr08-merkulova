# trpo-pr08-merkulova

# Практическая работа №8 — Каталог товаров, модели и репозиторий (PHP MVC)

Веб-приложение каталога товаров на нативном PHP 8 с разделением слоёв **Model — View — Controller — Repository**, внедрением зависимостей (DI) через конструктор и поддержкой фильтрации, сортировки и детальной карточки товара.

## Архитектурная схема взаимодействия (MVC + Repository)

```text
HTTP-запрос (браузер)
       │
       ▼
public/index.php (Front Controller + PSR-4 Autoloader + DI-сборка)
       │
       ▼
App\Core\Router (разбор URL, маршруты из routes.csv + ЧПУ /catalog/{id})
       │
       ▼
App\Controller\CatalogController (валидация GET-параметров category, sort, id)
       │
       ▼
App\Repository\ProductRepository ──► dataset/products.json & categories.json
       │
       ▼
App\Model\Product & App\Model\Category (типизированные модели предметной области)
       │
       ▼
views/catalog.php | views/product.php | views/404.php ──► views/layout.php
```

## Структура проекта

```text
trpo-pr08-merkulova/
├── dataset/                # Данные и тест-кейсы (products.json, categories.json, routes.csv, catalog_cases.csv, pages.json)
├── public/                 # Корень веб-сервера
│   ├── assets/             # Статика (style.css, shop-logo.svg)
│   └── index.php           # Единая точка входа и сборка зависимостей
├── src/
│   ├── Controller/         # HomeController, CatalogController, ErrorController
│   ├── Core/               # Router, BaseController
│   ├── Model/              # Product, Category
│   └── Repository/         # ProductRepository
└── views/                  # Шаблоны (layout, home, about, catalog, product, 404)
```

## Запуск проекта локально

Из корневой директории проекта выполните команду запуска встроенного сервера PHP:

```bash
php -S localhost:8000 -t public
```

Приложение откроется по адресу: `http://localhost:8000/`

## Маршруты и сценарии проверки (`catalog_cases.csv`)

| Метод | URL-путь / Пример запроса | Контроллер и метод | Ожидаемый результат |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | `HomeController::index` | Главная страница магазина |
| `GET` | `/catalog` | `CatalogController::index` | Весь каталог товаров (24 позиции) |
| `GET` | `/catalog?category=&sort=name` | `CatalogController::index` | Кейс `all`: все товары, сортировка по названию |
| `GET` | `/catalog?category=1&sort=price` | `CatalogController::index` | Кейс `books`: товары категории «Книги» (id=1) по цене |
| `GET` | `/catalog?category=99&sort=name` | `CatalogController::index` | Кейс `unknown`: пустой результат (0 товаров) без ошибок |
| `GET` | `/catalog/{id}` или `/product?id={id}` | `CatalogController::show` | Детальная карточка товара (или `404`, если товар не найден) |
| `GET` | `/about` | `HomeController::about` | Информация о проекте |
| `GET` | `/missing` | `ErrorController::notFound` | Страница ошибки `404 Not Found` |
