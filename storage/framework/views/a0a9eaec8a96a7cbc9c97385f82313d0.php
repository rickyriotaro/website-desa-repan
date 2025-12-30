<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', 'Website Desa'); ?></title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="font-sans antialiased bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="<?php echo e(route('home')); ?>" class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-sm">D</span>
                        </div>
                        <span class="font-bold text-xl text-gray-900">Website Desa</span>
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="<?php echo e(route('home')); ?>" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                        Beranda
                    </a>
                    
                    <div class="relative group">
                        <button class="text-gray-700 hover:text-blue-600 px-0 py-2 rounded-md text-sm font-medium transition-colors flex items-center">
                            Profil Desa
                            <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="absolute left-0 mt-2 w-48 bg-white rounded-md shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                            <a href="<?php echo e(route('village-profile.index')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profil Umum</a>
                            <a href="<?php echo e(route('village-profile.history')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Sejarah</a>
                            <a href="<?php echo e(route('village-profile.vision-mission')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Visi & Misi</a>
                            <a href="<?php echo e(route('village-profile.organization')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Struktur Organisasi</a>
                        </div>
                    </div>

                    <a href="<?php echo e(route('village-statistics.index')); ?>" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                        Statistik
                    </a>

                    <!-- New Publikasi Dropdown -->
                    <div class="relative group">
                        <button class="text-gray-700 hover:text-blue-600 px-0 py-2 rounded-md text-sm font-medium transition-colors flex items-center">
                            Publikasi
                            <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="absolute left-0 mt-2 w-48 bg-white rounded-md shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                            <a href="<?php echo e(route('news.index')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Berita</a>
                            <a href="<?php echo e(route('gallery.index')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Galeri</a>
                            <a href="<?php echo e(route('agendas.index')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Agenda</a>
                        </div>
                    </div>

                    <a href="<?php echo e(route('village-potentials.index')); ?>" class="text-gray-700 hover:text-blue-600 px-0 py-2 rounded-md text-sm font-medium transition-colors">
                        Potensi Desa
                    </a>
                    <a href="<?php echo e(route('letter-requests.index')); ?>" class="text-gray-700 hover:text-blue-600 px-0 py-2 rounded-md text-sm font-medium transition-colors">
                        Layanan Surat
                    </a>
                    <a href="<?php echo e(route('contact.index')); ?>" class="text-gray-700 hover:text-blue-600 px-0 py-2 rounded-md text-sm font-medium transition-colors">
                        Kontak
                    </a>

                    <?php if(auth()->guard()->check()): ?>
                        <?php if(auth()->user()->role === 'admin'): ?>
                            <a href="<?php echo e(route('admin.dashboard')); ?>" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700 transition-colors">
                                Admin Panel
                            </a>
                        <?php endif; ?>
                        <form method="POST" action="<?php echo e(route('logout')); ?>" class="inline">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                Logout
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                            Login
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button type="button" class="mobile-menu-button text-gray-700 hover:text-blue-600 focus:outline-none focus:text-blue-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <div class="mobile-menu hidden md:hidden">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 bg-white border-t">
                <a href="<?php echo e(route('home')); ?>" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50 rounded-md">Beranda</a>
                
                <!-- Profil Desa submenu for mobile -->
                <div class="mobile-dropdown">
                    <button type="button" class="mobile-dropdown-button w-full text-left px-3 py-2 text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50 rounded-md flex items-center justify-between">
                        Profil Desa
                        <svg class="h-4 w-4 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="mobile-dropdown-content hidden pl-6 space-y-1">
                        <a href="<?php echo e(route('village-profile.index')); ?>" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-gray-50 rounded-md">Profil Umum</a>
                        <a href="<?php echo e(route('village-profile.history')); ?>" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-gray-50 rounded-md">Sejarah</a>
                        <a href="<?php echo e(route('village-profile.vision-mission')); ?>" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-gray-50 rounded-md">Visi & Misi</a>
                        <a href="<?php echo e(route('village-profile.organization')); ?>" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-gray-50 rounded-md">Struktur Organisasi</a>
                    </div>
                </div>

                <a href="<?php echo e(route('village-statistics.index')); ?>" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50 rounded-md">Statistik</a>
                
                <!-- Publikasi submenu for mobile -->
                <div class="mobile-dropdown">
                    <button type="button" class="mobile-dropdown-button w-full text-left px-3 py-2 text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50 rounded-md flex items-center justify-between">
                        Publikasi
                        <svg class="h-4 w-4 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="mobile-dropdown-content hidden pl-6 space-y-1">
                        <a href="<?php echo e(route('news.index')); ?>" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-gray-50 rounded-md">Berita</a>
                        <a href="<?php echo e(route('gallery.index')); ?>" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-gray-50 rounded-md">Galeri</a>
                        <a href="<?php echo e(route('agendas.index')); ?>" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-gray-50 rounded-md">Agenda</a>
                    </div>
                </div>

                <a href="<?php echo e(route('village-potentials.index')); ?>" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50 rounded-md">Potensi Desa</a>
                <a href="<?php echo e(route('letter-requests.index')); ?>" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50 rounded-md">Layanan Surat</a>
                <a href="<?php echo e(route('contact.index')); ?>" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50 rounded-md">Kontak</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-sm">D</span>
                        </div>
                        <span class="font-bold text-xl">Website Desa</span>
                    </div>
                    <p class="text-gray-300 mb-4">
                        Website resmi desa yang menyediakan informasi lengkap tentang profil, berita, layanan, dan potensi desa.
                    </p>
                </div>
                
                <div>
                    <h3 class="font-semibold text-lg mb-4">Menu Utama</h3>
                    <ul class="space-y-2">
                        <li><a href="<?php echo e(route('home')); ?>" class="text-gray-300 hover:text-white transition-colors">Beranda</a></li>
                        <li><a href="<?php echo e(route('village-profile.index')); ?>" class="text-gray-300 hover:text-white transition-colors">Profil Desa</a></li>
                        <li><a href="<?php echo e(route('news.index')); ?>" class="text-gray-300 hover:text-white transition-colors">Berita</a></li>
                        <li><a href="<?php echo e(route('gallery.index')); ?>" class="text-gray-300 hover:text-white transition-colors">Galeri</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="font-semibold text-lg mb-4">Layanan</h3>
                    <ul class="space-y-2">
                        <li><a href="<?php echo e(route('letter-requests.index')); ?>" class="text-gray-300 hover:text-white transition-colors">Layanan Surat</a></li>
                        <li><a href="<?php echo e(route('agendas.index')); ?>" class="text-gray-300 hover:text-white transition-colors">Agenda</a></li>
                        <li><a href="<?php echo e(route('contact.index')); ?>" class="text-gray-300 hover:text-white transition-colors">Kontak</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-8 text-center">
                <p class="text-gray-300">
                    &copy; <?php echo e(date('Y')); ?> Website Desa. Semua hak cipta dilindungi.
                </p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.querySelector('.mobile-menu-button').addEventListener('click', function() {
            document.querySelector('.mobile-menu').classList.toggle('hidden');
        });

        // Mobile dropdown functionality
        document.querySelectorAll('.mobile-dropdown-button').forEach(button => {
            button.addEventListener('click', function() {
                const content = this.parentNode.querySelector('.mobile-dropdown-content');
                const icon = this.querySelector('svg');
                
                content.classList.toggle('hidden');
                icon.classList.toggle('rotate-180');
            });
        });
    </script>
</body>
</html><?php /**PATH C:\laragon\www\PROJEK JOKI\website-desa\resources\views/layouts/app.blade.php ENDPATH**/ ?>