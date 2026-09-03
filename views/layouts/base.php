<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="http://localhost:5173/style/main.css">

    <?=  $styles ?? '' ?>

    <title><?= htmlspecialchars($title ?? 'Астрология') ?></title>
</head>

<body>

<?= $content ?>

<?= $scripts ?? '' ?>

</body>
</html>