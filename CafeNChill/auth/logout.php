<?php
session_start();

// 1. Clear session variables
$_SESSION = [];
session_unset();
session_destroy();

// 2. Clear Session Cookie (yung PHPSESSID)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// 3. IMPORTANT: Dito mo buburahin ang "Remember Me" cookie
if (isset($_COOKIE['user_login'])) {
    setcookie("user_login", "", time() - 3600, "/");
}

header("Location: login.php");
exit;
?>