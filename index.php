<?php
declare(strict_types=1);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require __DIR__ . '/config/bootstrap.php';

$pageRouter = require __DIR__ . '/app/Routing/PageRouter.php';

$pageRouter($container);
?>

<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="http://localhost:5173/style/main.css">
    <title>Расчет северного и южного узла</title>
</head>
<body>
    <?php
    require __DIR__ . '/app/Routing/PageRouter.php';
    ?>

    <script type="module" src="http://localhost:5173/js/main.js"></script>
    <script type="module" src="http://localhost:5173/js/forms.js"></script>
    <script type="module" src="http://localhost:5173/js/auth.js"></script>
</body>
</html> -->