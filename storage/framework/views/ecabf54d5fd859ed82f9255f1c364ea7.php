<?php $__env->startSection('title', 'Visi & Misi Desa'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white">
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-green-600 to-green-800 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Visi & Misi Desa</h1>
                <?php if($profile): ?>
                <p class="text-xl"><?php echo e($profile->village_name); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php if($profile): ?>
    <!-- Content -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <!-- Navigation Menu -->
                    <div class="bg-white shadow-lg rounded-lg overflow-hidden mb-8">
                        <div class="grid grid-cols-2 md:grid-cols-4">
                            <a href="<?php echo e(route('village-profile.index')); ?>" class="bg-gray-100 text-gray-700 p-4 text-center hover:bg-gray-200 transition-colors">
                                <div class="text-sm font-medium">Profil Umum</div>
                            </a>
                            <a href="<?php echo e(route('village-profile.history')); ?>" class="bg-gray-100 text-gray-700 p-4 text-center hover:bg-gray-200 transition-colors">
                                <div class="text-sm font-medium">Sejarah</div>
                            </a>
                            <a href="<?php echo e(route('village-profile.vision-mission')); ?>" class="bg-green-600 text-white p-4 text-center hover:bg-green-700 transition-colors">
                                <div class="text-sm font-medium">Visi & Misi</div>
                            </a>
                            <a href="<?php echo e(route('village-profile.organization')); ?>" class="bg-gray-100 text-gray-700 p-4 text-center hover:bg-gray-200 transition-colors">
                                <div class="text-sm font-medium">Struktur Organisasi</div>
                            </a>
                        </div>
                    </div>

                    <!-- Vision & Mission Content -->
                    <div class="bg-white shadow-lg rounded-lg p-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Visi & Misi <?php echo e($profile->village_name); ?></h2>
                        
                        <?php if($profile->vision): ?>
                        <h3 class="text-xl font-semibold text-gray-800 mb-3">Visi</h3>
                        <div class="prose prose-lg max-w-none mb-6">
                            <?php echo nl2br(e($profile->vision)); ?>

                        </div>
                        <?php endif; ?>

                        <?php if($profile->mission): ?>
                        <h3 class="text-xl font-semibold text-gray-800 mb-3">Misi</h3>
                        <div class="prose prose-lg max-w-none">
                            <?php echo nl2br(e($profile->mission)); ?>

                        </div>
                        <?php endif; ?>

                        <?php if(!$profile->vision && !$profile->mission): ?>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                            <p class="text-yellow-800">Informasi visi dan misi desa belum tersedia.</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <!-- Quick Links -->
                    <div class="bg-white shadow-lg rounded-lg p-6 mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Menu Profil</h3>
                        <ul class="space-y-3">
                            <li>
                                <a href="<?php echo e(route('village-profile.index')); ?>" class="flex items-center text-green-600 hover:text-green-800 transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                    Profil Umum
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('village-profile.history')); ?>" class="flex items-center text-green-600 hover:text-green-800 transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    Sejarah
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('village-profile.organization')); ?>" class="flex items-center text-green-600 hover:text-green-800 transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    Struktur Organisasi
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Village Info -->
                    <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-green-900 mb-4">Informasi Desa</h3>
                        <div class="space-y-3">
                            <div>
                                <span class="text-sm font-medium text-green-800">Nama Desa:</span>
                                <p class="text-green-700"><?php echo e($profile->village_name); ?></p>
                            </div>
                            <?php if($profile->head_of_village): ?>
                            <div>
                                <span class="text-sm font-medium text-green-800">Kepala Desa:</span>
                                <p class="text-green-700"><?php echo e($profile->head_of_village); ?></p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php else: ?>
    <!-- No Profile Data -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-8">
                <h2 class="text-2xl font-bold text-yellow-800 mb-4">Profil Desa Belum Tersedia</h2>
                <p class="text-yellow-700">Data profil desa belum diatur. Silakan hubungi administrator untuk informasi lebih lanjut.</p>
            </div>
        </div>
    </section>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\website-desa\resources\views/village-profile/vision-mission.blade.php ENDPATH**/ ?>