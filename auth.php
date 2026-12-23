<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin()
{
    if (!isset($_SESSION["user_id"], $_SESSION["role"])) {
        header("Location: /demo_pro/login.php");
        exit;
    }
}

function requireRole($role)
{
    requireLogin();

    if ($_SESSION["role"] !== $role) {
        http_response_code(403);
        echo "<h1>403 - Access Denied</h1>";
        echo "<p>You do not have permission to access this page.</p>";
        exit;
    }
}

function isStudent()
{
    return isset($_SESSION["role"]) && $_SESSION["role"] === "student";
}

function isFaculty()
{
    return isset($_SESSION["role"]) && $_SESSION["role"] === "faculty";
}
?>