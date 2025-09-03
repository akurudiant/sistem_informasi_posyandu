<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validasi input
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $_SESSION['error'] = 'Username dan password harus diisi';
        header('Location: login-form.php');
        exit;
    }

    try {
        // Debug input yang diterima
        error_log("=== Debug Login ===");
        error_log("Username input: " . $username);
        error_log("Password input: " . $password);

        // 1. Cari user berdasarkan username (case sensitive)
        $stmt = $pdo->prepare("SELECT * FROM petugas WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // Debug hasil pencarian user
        error_log("User found: " . ($user ? "Yes" : "No"));
        if ($user) {
            error_log("Database username: " . $user['username']);
            error_log("Database password hash: " . $user['password']);

            // Debug verifikasi password
            $verify_result = password_verify($password, $user['password']);
            error_log("Password verify result: " . ($verify_result ? "TRUE" : "FALSE"));

            // Debug hash baru untuk perbandingan
            $new_hash = password_hash($password, PASSWORD_DEFAULT);
            error_log("New hash generated: " . $new_hash);
            error_log("Verify with new hash: " . (password_verify($password, $new_hash) ? "TRUE" : "FALSE"));
        }

        // 2. Verifikasi password jika user ditemukan
        if ($user && password_verify($password, $user['password'])) {
            // Login berhasil
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nama'] = $user['nama'];
            $_SESSION['user_jabatan'] = $user['jabatan'];

            error_log("Login successful!");
            header('Location: ../index.php');
            exit;
        } else {
            // Login gagal
            error_log("Login failed - Invalid credentials");
            $_SESSION['error'] = 'Username atau password salah';
            header('Location: login-form.php');
            exit;
        }
    } catch (PDOException $e) {
        // Log error untuk administrator
        error_log("Database error: " . $e->getMessage());
        $_SESSION['error'] = 'Terjadi kesalahan sistem';
        header('Location: login-form.php');
        exit;
    }
} else {
    // Jika bukan POST request
    header('Location: login-form.php');
    exit;
}
