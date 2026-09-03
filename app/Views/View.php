<?php
declare(strict_types=1);

namespace App\Views;

class View {
    public function render(
        string $view, 
        array $data = [],
        string $layout = 'site'
        ): void {
        $data['assets'] ??= [
            'css' => [],
            'js' => []
        ];

        extract($data);

        ob_start();

        require __DIR__ . '/../../views/pages/' . $view . '.php';

        $content = ob_get_clean();

        require __DIR__ . '/../../views/layouts/' . $layout . '.php';
    }
}