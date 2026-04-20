<?php
session_start();
require_once 'config/db.php';

// Clear remember me cookie
if (isset($_COOKIE['remember_token'])) {
    $token = $_COOKIE['remember_token'];
    $deleteQuery = "DELETE FROM user_sessions WHERE session_token = ?";
    $deleteStmt = mysqli_prepare($conn, $deleteQuery);
    mysqli_stmt_bind_param($deleteStmt, "s", $token);
    mysqli_stmt_execute($deleteStmt);
    setcookie('remember_token', '', time() - 3600, "/");
}

// Destroy session
$_SESSION = array();
session_destroy();

// Redirect to home page
header('Location: index.php');
exit();
?>