<?php
function requireAuth() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: /index.php?page=login');
    }
}