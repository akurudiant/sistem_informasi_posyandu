<script src="//unpkg.com/alpinejs" defer></script>

<div
    class="sidebar fixed inset-y-0 left-0 w-64 bg-white shadow-lg pt-16 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out z-30">
    <nav class="mt-5 px-4">
        <div class="space-y-1">
            <a href="/index.php"
                class="flex items-center px-4 py-3 text-sm font-medium rounded-lg <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?>">
                <i class="bi bi-speedometer2 text-xl mr-3"></i>
                Dashboard
            </a>
            <?php if ($_SESSION['user_id'] == 1): ?>
            <a href="/crud/petugas/index.php"
                class="flex items-center px-4 py-3 text-sm font-medium rounded-lg <?= strpos($_SERVER['PHP_SELF'], 'crud/petugas') !== false ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?>">
                <i class="bi bi-person-fill-dash text-xl mr-3"></i>
                Data Petugas
            </a>
            <a href="/crud/vaksin/index.php"
                class="flex items-center px-4 py-3 text-sm font-medium rounded-lg <?= strpos($_SERVER['PHP_SELF'], 'crud/vaksin') !== false ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?>">
                <i class="bi bi-eyedropper text-xl mr-3"></i>
                Data Vaksin
            </a>
            <a href="/crud/pos/index.php"
                class="flex items-center px-4 py-3 text-sm font-medium rounded-lg <?= strpos($_SERVER['PHP_SELF'], 'crud/pos') !== false ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?>">
                <i class="bi bi-hospital text-xl mr-3"></i>
                Pos Pelayanan
            </a>
            <?php endif; ?>

            <!-- Menu Layanan Pemantauan dengan x-data di level parent -->
            <div x-data="{ isOpen: false }">
                <button @click="isOpen = !isOpen"
                    class="flex items-center justify-between w-full px-4 py-3 text-sm font-medium text-left text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg focus:outline-none">
                    <div class="flex items-center">
                        <i class="bi bi-graph-up text-xl mr-3"></i>
                        Perkembangan
                    </div>
                    <i class="bi bi-chevron-down text-sm transition-transform" :class="{ 'rotate-180': isOpen }"></i>
                </button>

                <!-- Dropdown content -->
                <div x-show="isOpen" x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="transform opacity-0 scale-95"
                    x-transition:enter-end="transform opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-75"
                    x-transition:leave-start="transform opacity-100 scale-100"
                    x-transition:leave-end="transform opacity-0 scale-95" class="mt-1 pl-8 space-y-1">
                    <!-- KMS Laki-laki -->
                    <div class="space-y-1">
                        <p class="px-3 text-xs font-semibold text-gray-500 uppercase">Laki-laki</p>
                        <a href="/layanan/kms/bb-laki.php"
                            class="flex items-center px-4 py-2 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-50 hover:text-gray-900">
                            <i class="bi bi-arrow-up-right-circle text-lg mr-3"></i>
                            Perkembangan BB & TB Laki-laki
                        </a>
                    </div>
                    <!-- KMS Perempuan -->
                    <div class="space-y-1 mt-2">
                        <p class="px-3 text-xs font-semibold text-gray-500 uppercase">Perempuan</p>
                        <a href="/layanan/kms/bb-perempuan.php"
                            class="flex items-center px-4 py-2 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-50 hover:text-gray-900">
                            <i class="bi bi-arrow-up-right-circle text-lg mr-3"></i>
                            Perkembangan BB & TB Perempuan
                        </a>
                    </div>
                </div>
            </div>

            <a href="/crud/anak/index.php"
                class="flex items-center px-4 py-3 text-sm font-medium rounded-lg <?= strpos($_SERVER['PHP_SELF'], 'crud/anak') !== false ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?>">
                <i class="bi bi-people text-xl mr-3"></i>
                Data Balita
            </a>
            <a href="/crud/ibu/index.php"
                class="flex items-center px-4 py-3 text-sm font-medium rounded-lg <?= strpos($_SERVER['PHP_SELF'], 'crud/ibu') !== false ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?>">
                <i class="bi bi-person text-xl mr-3"></i>
                Data Ibu Hamil
            </a>
            <a href="/crud/lansia/index.php"
                class="flex items-center px-4 py-3 text-sm font-medium rounded-lg <?= strpos($_SERVER['PHP_SELF'], 'crud/lansia') !== false ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?>">
                <i class="bi bi-person-fill-dash text-xl mr-3"></i>
                Data Lansia
            </a>
            <a href="/crud/laporan/index.php"
                class="flex items-center px-4 py-3 text-sm font-medium rounded-lg <?= strpos($_SERVER['PHP_SELF'], 'laporan') !== false ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?>">
                <i class="bi bi-file-earmark-text text-xl mr-3"></i>
                Laporan
            </a>
        </div>
    </nav>
</div>

<!-- Overlay untuk mobile -->
<div id="sidebar-overlay" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden lg:hidden z-20"
    onclick="document.querySelector('.sidebar').classList.add('-translate-x-full'); this.classList.add('hidden');">
</div>

<script>
document.getElementById('mobile-menu-button').addEventListener('click', function() {
    const overlay = document.getElementById('sidebar-overlay');
    overlay.classList.toggle('hidden');
});
</script>

<style>
.sidebar {
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

.nav-link {
    color: #333;
    padding: 10px 15px;
    border-radius: 5px;
}

.nav-link:hover {
    background-color: #e9ecef;
    color: #0d6efd;
}

.nav-link.active {
    background-color: #0d6efd;
    color: white;
}

.nav-link i {
    margin-right: 10px;
}
</style>