<?php
declare(strict_types=1);

namespace App\Views;

class View {
    public function render(string $view, array $data = []) {
        extract($data);

        require __DIR__ . '/../../views/partials/header.php';

        require __DIR__ . '/../../views/pages/' . $view . '.php';

        require __DIR__ . '/../../views/partials/footer.php';
    }
}