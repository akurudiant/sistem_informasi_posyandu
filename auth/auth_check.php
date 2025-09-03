<?php
session_start();

// Fungsi untuk memeriksa apakah user sudah login
function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

// Fungsi untuk redirect ke halaman login jika belum login
function requireLogin()
{
    if (!isLoggedIn()) {
        header('Location: auth/login-form.php');
        exit;
    }
}
// Fungsi untuk logout
function logout()
{
    session_destroy();
    setcookie('remember_token', '', time() - 3600, '/');
    header('Location: login-form.php');
    exit;
}