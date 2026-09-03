<?php
declare(strict_types=1);

echo '<!-- SITE LAYOUT -->';

ob_start();

require __DIR__ . '/../partials/header.php';

echo $content;

require __DIR__ . '/../partials/footer.php';

$content = ob_get_clean();

require __DIR__ . '/base.php';