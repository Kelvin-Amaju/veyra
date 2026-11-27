<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        require VIEW_PATH . '/' . $view . '.php';
    }

    protected function page(string $view, string $pageTitle, string $activePage, array $data = []): void
    {
        $this->render($view, array_merge($data, [
            'page_title' => $pageTitle,
            'active_page' => $activePage,
            'layout_prefix' => '../',
        ]));
    }
}
