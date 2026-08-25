<?php

declare(strict_types=1);

error_reporting(E_ALL);

if (session_status()==PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/database.php';