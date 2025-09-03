<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Informasi Posyandu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body class="bg-gradient-to-br from-blue-500 to-purple-600">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-sm bg-white rounded-xl shadow-xl p-6 space-y-6">
            <div class="text-center">
                <img class="mx-auto h-16 w-auto drop-shadow-md" src="../assets/img/logo.png" alt="Posyandu Logo">
                <h2 class="mt-4 text-2xl font-bold text-gray-900">
                    Selamat Datang
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    Silakan masuk ke akun Anda
                </p>
            </div>

            <?php if (isset($_SESSION['error'])): ?>
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-3 rounded-lg text-sm" role="alert">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                    <div class="ml-2">
                        <p class="font-medium"><?php echo $_SESSION['error']; ?></p>
                    </div>
                </div>
            </div>
            <?php unset($_SESSION['error']);
            endif; ?>

            <form class="space-y-4" action="login_process.php" method="POST">
                <div class="space-y-3">
                    <div>
                        <label for="username" class="block text-xs font-medium text-gray-700">Username</label>
                        <div class="relative mt-1">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="bi bi-person text-gray-400"></i>
                            </div>
                            <input id="username" name="username" type="text" required
                                class="appearance-none rounded-lg block w-full pl-10 pr-3 py-2.5 text-sm border border-gray-300 placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-transparent"
                                placeholder="Masukkan username Anda">
                        </div>
                    </div>
                    <div>
                        <label for="password" class="block text-xs font-medium text-gray-700">Password</label>
                        <div class="relative mt-1">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="bi bi-lock text-gray-400"></i>
                            </div>
                            <input id="password" name="password" type="password" required
                                class="appearance-none rounded-lg block w-full pl-10 pr-3 py-2.5 text-sm border border-gray-300 placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-transparent"
                                placeholder="Masukkan password Anda">
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember_me" name="remember_me" type="checkbox"
                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded cursor-pointer">
                        <label for="remember_me" class="ml-2 block text-xs text-gray-900">
                            Ingat saya
                        </label>
                    </div>

                    <div class="text-xs">
                        <a href="#" class="font-medium text-blue-600 hover:text-blue-500">
                         
                        </a>
                    </div>
                </div>

                <div>
                    <button type="submit"
                        class="group relative w-full flex justify-center py-2.5 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200 hover:scale-[1.02] shadow">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <i class="bi bi-box-arrow-in-right text-blue-300 group-hover:text-blue-200"></i>
                        </span>
                        Masuk
                    </button>
                </div>
            </form>

            <div class="text-center">
                <p class="text-xs text-gray-500">
                    &copy; <?php echo date('Y'); ?> Sistem Informasi Posyandu. All rights reserved.
                </p>
            </div>
        </div>
    </div>
</body>

</html>