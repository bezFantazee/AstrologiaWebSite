<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Views\View;

class MainController {
    public function __construct(
        private View $view
    ) {}

    public function index(): void {
        $this->view->render('main');
    }
}