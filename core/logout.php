<?php
session_start();
$_SESSION = array();
session_destroy();
header("Location: /astrologiaWebSite/index.php?page=main");
exit();
?>