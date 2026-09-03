<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="http://localhost:5173/style/main.css">

    <?php foreach ($assets['css'] as $css): ?>
        <link 
            rel="stylesheet"
            href="http://localhost:5173/style<?= htmlspecialchars($css) ?>"
        >
    <?php endforeach; ?>

    <title><?= htmlspecialchars($title ?? 'Астрология') ?></title>
</head>

<body>

<?= $content ?>

<?php foreach ($assets['js'] as $js): ?>
    <script
        type="module"
        src="http://localhost:5173/js/<?=  htmlspecialchars($js) ?>"
    ></script>
<?php endforeach; ?>

</body>
</html>