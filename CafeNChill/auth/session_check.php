<?php
// Ilagay ito sa pinakataas ng iyong mga dashboard pages
session_start();
include "../config/db.php";

// Kung hindi pa naka-login pero may "Remember Me" cookie
if (!isset($_SESSION['user']) && isset($_COOKIE['user_login'])) {
    $username = $_COOKIE['user_login'];
    
    // I-query ang user sa database
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    // Kung valid ang user, i-login sila nang kusa
    if ($user && $user['status'] === 'active') {
        $_SESSION['user'] = $user;
    }
}

// Redirect kung hindi pa rin naka-login
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}
?>