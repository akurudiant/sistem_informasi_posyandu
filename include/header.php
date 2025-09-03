<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Posyandu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body class="bg-gray-50">
    <!-- Mobile menu button -->
    <button id="mobile-menu-button"
        class="fixed top-4 left-4 z-50 lg:hidden text-gray-600 hover:text-gray-900 focus:outline-none">
        <i class="bi bi-list text-2xl"></i>
    </button>

    <nav class="bg-white shadow-md fixed w-full z-40">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/index.php" class="flex items-center ml-8 lg:ml-0">
                        <img src="/assets/img/logo.png" alt="Posyandu Logo" class="h-10 w-auto">
                        <span class="ml-2 text-xl font-bold text-gray-800">Posyandu</span>
                    </a>
                </div>
                <div class="flex items-center">
                    <div class="ml-4 relative">
                        <button id="profile-menu-button"
                            class="flex items-center space-x-2 p-2 rounded-md hover:bg-gray-100 focus:outline-none">
                            <img class="h-8 w-8 rounded-full bg-gray-300"
                                src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user_nama']); ?>"
                                alt="<?php echo htmlspecialchars($_SESSION['user_nama']); ?>">
                            <span
                                class="text-sm font-medium text-gray-700 hidden sm:block"><?php echo htmlspecialchars($_SESSION['user_nama']); ?></span>
                            <i class="bi bi-chevron-down text-gray-500"></i>
                        </button>

                        <!-- Dropdown menu -->
                        <div id="profile-dropdown"
                            class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                            <div class="px-4 py-2 text-sm text-gray-700 border-b">
                                <p class="font-medium"><?php echo htmlspecialchars($_SESSION['user_nama']); ?></p>
                                <p class="text-gray-500 text-xs">
                                    <?php echo htmlspecialchars($_SESSION['user_jabatan']); ?></p>
                            </div>
                            <a href="/auth/logout.php" class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                                <i class="bi bi-box-arrow-right mr-2"></i>Logout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <script>
    // Mobile menu toggle
    document.getElementById('mobile-menu-button').addEventListener('click', function() {
        document.querySelector('.sidebar').classList.toggle('-translate-x-full');
    });

    // Profile dropdown toggle
    document.getElementById('profile-menu-button').addEventListener('click', function() {
        document.getElementById('profile-dropdown').classList.toggle('hidden');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('profile-dropdown');
        const button = document.getElementById('profile-menu-button');

        if (!button.contains(event.target) && !dropdown.contains(event.target)) {
            dropdown.classList.add('hidden');
        }
    });
    </script>
</body>

</html>