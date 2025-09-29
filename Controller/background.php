<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (isset($_POST['bgColor'])) {
    $bgColor = $_POST['bgColor'];
    setcookie('bgColor', $bgColor, time() + 86400, "/");
    $_COOKIE['bgColor'] = $bgColor;
}

$backgroundColor = $_COOKIE['bgColor'] ?? '#ffffff';
?>