<?php
declare(strict_types=1);

echo '<!-- SITE LAYOUT -->';

ob_start();

require __DIR__ . '/../partials/header.php';

echo $content;

require __DIR__ . '/../partials/footer.php';

$content = ob_get_clean();

$scripts = '
<script type="module" src="http://localhost:5173/js/main.js"></script>
<script type="module" src="http://localhost:5173/js/forms.js"></script>
<script type="module" src="http://localhost:5173/js/auth.js"></script>
';

require __DIR__ . '/base.php';