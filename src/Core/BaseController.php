<?php

declare(strict_types=1);

namespace App\Core;

abstract class BaseController
{
    /**
     * Отрисовка страницы внутри общего макета layout.php
     */
    protected function render(string $view, array $data = [], string $title = 'Учебный магазин'): void
    {
        $viewFile = BASE_PATH . '/views/' . $view . '.php';
        $layoutFile = BASE_PATH . '/views/layout.php';

        if (!file_exists($viewFile)) {
            throw new \RuntimeException("Шаблон представления не найден: {$viewFile}");
        }

        // Превращаем ключи массива $data в обычные переменные внутри шаблона
        extract($data, EXTR_SKIP);

        // Включаем буферизацию вывода, чтобы перехватить HTML шаблона в переменную $content
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        // Подключаем общий каркас сайта, который выведет $title и $content
        require $layoutFile;
    }

    /**
     * Безопасный вывод текста в HTML (защита от XSS)
     */
    protected function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}