<?php
$page = $_GET['page'] ?? 'main';

$allowedPages = [
    'main',
    'profile',
    'services'
];

if(!in_array($page, $allowedPages)) {
    $page = 'main';
}

include __DIR__ . '/../../views/partials/header.php';

//защита страниц
if($page === 'profile' && !isset($_SESSION['user_id'])) {
    include __DIR__ . '/../../views/pages/login.php';
} else {
   $file = __DIR__ . '/../../views/pages/' . $page . '.php';

    if (file_exists($file)) {
        include $file;
    } else {
        echo "Page not found";
    }
}

include __DIR__ . '/../../views/partials/footer.php';