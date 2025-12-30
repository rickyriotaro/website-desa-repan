<?php $__env->startSection('title', 'Profil Desa'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white">
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-green-600 to-green-800 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Profil Desa</h1>
                <?php if($profile): ?>
                <p class="text-xl"><?php echo e($profile->village_name); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php if($profile): ?>
    <!-- Profile Content -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <!-- Welcome Message -->
                    <?php if($profile->welcome_message): ?>
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-6 mb-8">
                        <h2 class="text-xl font-semibold text-blue-900 mb-3">Sambutan Kepala Desa</h2>
                        <?php if($profile->logo): ?>
                        <div class="flex justify-center mb-4">
                            <img src="<?php echo e(asset('storage/' . $profile->logo)); ?>" alt="Foto Kepala Desa" class="object-cover rounded-full border-2 border-blue-200 shadow-md" style="width: 100px; height: 100px;">
                        </div>
                        <?php endif; ?>
                        <p class="text-blue-800 leading-relaxed"><?php echo e($profile->welcome_message); ?></p>
                        <?php if($profile->head_of_village): ?>
                        <p class="text-blue-900 font-medium mt-4">- <?php echo e($profile->head_of_village); ?></p>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <!-- Navigation Menu -->
                    <div class="bg-white shadow-lg rounded-lg overflow-hidden mb-8">
                        <div class="grid grid-cols-2 md:grid-cols-4">
                            <a href="<?php echo e(route('village-profile.index')); ?>" class="bg-blue-600 text-white p-4 text-center hover:bg-blue-700 transition-colors">
                                <div class="text-sm font-medium">Profil Umum</div>
                            </a>
                            <a href="<?php echo e(route('village-profile.history')); ?>" class="bg-gray-100 text-gray-700 p-4 text-center hover:bg-gray-200 transition-colors">
                                <div class="text-sm font-medium">Sejarah</div>
                            </a>
                            <a href="<?php echo e(route('village-profile.vision-mission')); ?>" class="bg-gray-100 text-gray-700 p-4 text-center hover:bg-gray-200 transition-colors">
                                <div class="text-sm font-medium">Visi & Misi</div>
                            </a>
                            <a href="<?php echo e(route('village-profile.organization')); ?>" class="bg-gray-100 text-gray-700 p-4 text-center hover:bg-gray-200 transition-colors">
                                <div class="text-sm font-medium">Struktur Organisasi</div>
                            </a>
                        </div>
                    </div>

                    <!-- General Information -->
                    <div class="bg-white shadow-lg rounded-lg p-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Informasi Umum</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-2">Nama Desa</h3>
                                <p class="text-gray-600"><?php echo e($profile->village_name); ?></p>
                            </div>
                            
                            <?php if($profile->head_of_village): ?>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-2">Kepala Desa</h3>
                                <p class="text-gray-600"><?php echo e($profile->head_of_village); ?></p>
                            </div>
                            <?php endif; ?>
                            
                            <?php if($profile->address): ?>
                            <div class="md:col-span-2">
                                <h3 class="font-semibold text-gray-900 mb-2">Alamat</h3>
                                <p class="text-gray-600"><?php echo e($profile->address); ?></p>
                            </div>
                            <?php endif; ?>
                            
                            <?php if($profile->phone): ?>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-2">Telepon</h3>
                                <p class="text-gray-600"><?php echo e($profile->phone); ?></p>
                            </div>
                            <?php endif; ?>
                            
                            <?php if($profile->email): ?>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-2">Email</h3>
                                <p class="text-gray-600"><?php echo e($profile->email); ?></p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <!-- Quick Links -->
                    <div class="bg-white shadow-lg rounded-lg p-6 mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Menu Profil</h3>
                        <ul class="space-y-3">
                            <li>
                                <a href="<?php echo e(route('village-profile.history')); ?>" class="flex items-center text-blue-600 hover:text-blue-800 transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                    Sejarah Desa
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('village-profile.vision-mission')); ?>" class="flex items-center text-blue-600 hover:text-blue-800 transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    Visi & Misi
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('village-profile.organization')); ?>" class="flex items-center text-blue-600 hover:text-blue-800 transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    Struktur Organisasi
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Contact Info -->
                    <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-green-900 mb-4">Kontak Desa</h3>
                        <div class="space-y-3">
                            <?php if($profile->phone): ?>
                            <div class="flex items-center text-green-800">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                                <?php echo e($profile->phone); ?>

                            </div>
                            <?php endif; ?>
                            
                            <?php if($profile->email): ?>
                            <div class="flex items-center text-green-800">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                <?php echo e($profile->email); ?>

                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <?php if($profile->map_embed_url): ?>
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Lokasi Desa</h2>
                <p class="text-gray-600">Peta lokasi <?php echo e($profile->village_name); ?></p>
            </div>
            
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <iframe 
                    src="<?php echo e($profile->map_embed_url); ?>" 
                    width="100%" 
                    height="400" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </section>
    <?php endif; ?>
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
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\website-desa\resources\views/village-profile/index.blade.php ENDPATH**/ ?>