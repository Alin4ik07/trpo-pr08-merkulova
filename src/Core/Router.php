<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];

    /** @var array<string, callable> */
    private array $controllerFactories = [];

    public function registerFactory(string $controllerShortName, callable $factory): void
    {
        $this->controllerFactories[$controllerShortName] = $factory;
    }

    public function add(string $method, string $path, string $controller, string $action): void
    {
        $this->routes[] = [
            'method'     => strtoupper(trim($method)),
            'path'       => $this->normalizePath($path),
            'controller' => $controller,
            'action'     => $action,
        ];
    }

    public function loadFromCsv(string $filePath): void
    {
        if (!file_exists($filePath)) {
            throw new \RuntimeException("Файл маршрутов не найден: {$filePath}");
        }

        $handle = fopen($filePath, 'r');
        fgetcsv($handle, 1000, ';');

        while (($row = fgetcsv($handle, 1000, ';')) !== false) {
            if (count($row) === 4) {
                $this->add($row[0], $row[1], trim($row[2]), trim($row[3]));
            }
        }

        fclose($handle);
    }

    public function dispatch(string $requestMethod, string $requestUri): void
    {
        $uriPath = parse_url($requestUri, PHP_URL_PATH) ?? '/';
        $normalizedPath = $this->normalizePath($uriPath);
        $method = strtoupper($requestMethod);

        // Поддержка красивого ЧПУ-маршрута /catalog/{id}
        if ($method === 'GET' && preg_match('#^/catalog/(\d+)$#', $normalizedPath, $matches)) {
            $controller = $this->resolveController('CatalogController');
            if ($controller !== null && method_exists($controller, 'show')) {
                $controller->show((int)$matches[1]);
                return;
            }
        }

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $route['path'] === $normalizedPath) {
                $controller = $this->resolveController($route['controller']);
                $action = $route['action'];

                if ($controller !== null && method_exists($controller, $action)) {
                    $controller->$action();
                    return;
                }
            }
        }

        $this->handleNotFound();
    }

    private function resolveController(string $shortName): ?object
    {
        if (isset($this->controllerFactories[$shortName])) {
            return ($this->controllerFactories[$shortName])();
        }

        $controllerClass = 'App\\Controller\\' . $shortName;
        if (class_exists($controllerClass)) {
            return new $controllerClass();
        }

        return null;
    }

    private function normalizePath(string $path): string
    {
        $path = '/' . trim($path, '/');
        return $path === '//' ? '/' : $path;
    }

    private function handleNotFound(): void
    {
        http_response_code(404);
        $controller = $this->resolveController('ErrorController');

        if ($controller !== null && method_exists($controller, 'notFound')) {
            $controller->notFound();
            return;
        }

        echo '404 Not Found';
    }
}
