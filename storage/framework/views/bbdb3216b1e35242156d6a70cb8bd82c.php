<?php $__env->startSection('title', 'Beranda - Website Desa'); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-blue-600 to-blue-800 text-white">
    <div class="absolute inset-0 bg-black opacity-20"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">
                Selamat Datang di Website Desa
            </h1>
            <?php if($villageProfile): ?>
                <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto">
                    <?php echo e($villageProfile->welcome_message ?? 'Portal informasi resmi desa yang menyediakan layanan dan informasi terkini untuk masyarakat.'); ?>

                </p>
            <?php endif; ?>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="<?php echo e(route('village-profile.index')); ?>" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                    Profil Desa
                </a>
                <a href="<?php echo e(route('letter-requests.index')); ?>" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition-colors">
                    Layanan Surat
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Welcome Message from Village Head -->
<?php if($villageProfile): ?>
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-2xl p-8 md:p-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                <!-- Village Head Photo -->
                <div class="order-2 lg:order-1 relative flex justify-center">
                    <style>
                        .village-head-photo {
                            width: 250px;
                            height: 300px;
                            border-radius: 20px;
                            position: relative;
                            overflow: hidden;
                        }
                        
                        .photo-decorations::before {
                            content: '';
                            position: absolute;
                            top: -10px;
                            left: -10px;
                            right: -10px;
                            bottom: -10px;
                            background: linear-gradient(45deg, #3b82f6, #8b5cf6, #06b6d4, #10b981);
                            background-size: 400% 400%;
                            border-radius: 25px;
                            z-index: -1;
                            animation: gradientShift 3s ease infinite;
                        }
                        
                        .floating-elements {
                            position: absolute;
                            pointer-events: none;
                        }
                        
                        .float-1 { top: 20px; right: -20px; animation: float 3s ease-in-out infinite; }
                        .float-2 { bottom: 30px; left: -30px; animation: float 3s ease-in-out infinite reverse; }
                        .float-3 { top: 50%; right: -15px; animation: bounce 2s infinite; }
                        .float-4 { top: 10px; left: -25px; animation: pulse 2s infinite; }
                        
                        @keyframes gradientShift {
                            0%, 100% { background-position: 0% 50%; }
                            50% { background-position: 100% 50%; }
                        }
                        
                        @keyframes float {
                            0%, 100% { transform: translateY(0px); }
                            50% { transform: translateY(-10px); }
                        }
                        
                        @keyframes bounce {
                            0%, 100% { transform: translateY(0); }
                            50% { transform: translateY(-5px); }
                        }
                        
                        .village-head-photo:hover {
                            transform: scale(1.05);
                            transition: transform 0.3s ease;
                        }
                        
                        .photo-overlay {
                            position: absolute;
                            inset: 0;
                            background: linear-gradient(135deg, transparent 0%, rgba(59, 130, 246, 0.1) 100%);
                            border-radius: 20px;
                        }
                    </style>
                    
                    <?php if($villageProfile->logo): ?>
                    <div class="relative photo-decorations">
                        <!-- Floating Decorative Elements -->
                        <div class="floating-elements float-1">
                            <div class="w-8 h-8 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-full shadow-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            </div>
                        </div>
                        
                        <div class="floating-elements float-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-green-400 to-blue-500 rounded-lg shadow-lg rotate-45 flex items-center justify-center">
                                <div class="w-6 h-6 bg-white rounded-sm -rotate-45"></div>
                            </div>
                        </div>
                        
                        <div class="floating-elements float-3">
                            <div class="w-6 h-6 bg-gradient-to-r from-pink-500 to-purple-500 rounded-full shadow-md"></div>
                        </div>
                        
                        <div class="floating-elements float-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full shadow-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </div>
                        
                        <!-- Floating Quote -->
                        <div class="absolute -top-4 -left-4 w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white text-2xl font-serif shadow-xl z-20 transform rotate-12">
                            "
                        </div>
                        
                        <!-- Main Photo -->
                        <img src="<?php echo e(asset('storage/' . $villageProfile->logo)); ?>" 
                             alt="Foto <?php echo e($villageProfile->head_of_village ?? 'Kepala Desa'); ?>" 
                             class="village-head-photo object-cover shadow-2xl border-4 border-white relative z-10">
                        
                        <!-- Photo Overlay -->
                        <div class="photo-overlay"></div>
                        
                        <!-- Corner Accents -->
                        <div class="absolute top-2 right-2 w-4 h-4 border-t-2 border-r-2 border-white rounded-tr-lg z-15"></div>
                        <div class="absolute bottom-2 left-2 w-4 h-4 border-b-2 border-l-2 border-white rounded-bl-lg z-15"></div>
                    </div>
                    <?php else: ?>
                    <div class="village-head-photo bg-gradient-to-br from-gray-100 to-gray-200 shadow-2xl border-4 border-white flex items-center justify-center">
                        <div class="text-center">
                            <svg class="w-16 h-16 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <p class="text-gray-500 text-xs">Foto Kepala Desa</p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Welcome Message -->
                <div class="order-1 lg:order-2">
                    <div class="text-6xl text-blue-500 mb-4 font-serif leading-none">"</div>
                    
                    <blockquote class="text-gray-700 text-lg leading-relaxed mb-8">
                        Selamat datang di website resmi Kelurahan/Desa kami. Saya sangat bangga dapat menyambut Anda ke website ini dan berbagi dengan Anda visi kami untuk membuat kelurahan ini menjadi tempat yang lebih baik untuk ditinggali. Kami akan terus bekerja keras untuk meningkatkan pelayanan publik, meningkatkan keselamatan, dan meningkatkan kualitas hidup masyarakat kami. Kami berharap Anda akan menemukan informasi yang berguna di website ini dan kami selalu siap untuk menerima masukan dan saran dari Anda. Terima kasih atas dukungan Anda.
                    </blockquote>

                    <div class="border-l-4 border-blue-500 pl-4">
                        <h3 class="text-xl font-bold text-blue-600 mb-1">
                            <?php echo e($villageProfile->head_of_village ?? 'Nama Kepala Desa'); ?>

                        </h3>
                        <p class="text-gray-600 font-medium">
                            Lurah <?php echo e($villageProfile->village_name ?? 'Nama Desa'); ?>

                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Quick Stats -->
<?php if($villageProfile): ?>
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-2">Lokasi</h3>
                <p class="text-gray-600"><?php echo e($villageProfile->address ?? 'Alamat Desa'); ?></p>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-2">Pemerintah Desa</h3>
                <p class="text-gray-600"><?php echo e($villageProfile->village_name ?? 'Nama Desa'); ?></p>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-2">Kontak</h3>
                <p class="text-gray-600"><?php echo e($villageProfile->phone ?? 'Nomor Telepon'); ?></p>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Latest News -->
<?php if($latestNews->count() > 0): ?>
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Berita Terkini</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Informasi dan berita terbaru dari desa</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php $__currentLoopData = $latestNews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $news): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                <?php if($news->featured_image): ?>
                <img src="<?php echo e(asset('storage/' . $news->featured_image)); ?>" alt="<?php echo e($news->title); ?>" class="w-full h-48 object-cover">
                <?php else: ?>
                <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <?php endif; ?>
                
                <div class="p-6">
                    <div class="flex items-center text-sm text-gray-500 mb-2">
                        <span><?php echo e($news->published_at->format('d M Y')); ?></span>
                        <?php if($news->category): ?>
                        <span class="mx-2">•</span>
                        <span class="text-blue-600"><?php echo e($news->category->name); ?></span>
                        <?php endif; ?>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3 line-clamp-2">
                        <a href="<?php echo e(route('news.show', $news->slug)); ?>" class="hover:text-blue-600 transition-colors">
                            <?php echo e($news->title); ?>

                        </a>
                    </h3>
                    <p class="text-gray-600 line-clamp-3 mb-4">
                        <?php echo e($news->excerpt ?? Str::limit(strip_tags($news->content), 120)); ?>

                    </p>
                    <a href="<?php echo e(route('news.show', $news->slug)); ?>" class="text-blue-600 font-medium hover:text-blue-800 transition-colors">
                        Baca Selengkapnya →
                    </a>
                </div>
            </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        
        <div class="text-center mt-12">
            <a href="<?php echo e(route('news.index')); ?>" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                Lihat Semua Berita
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Gallery Preview -->
<?php if($latestGalleries->count() > 0): ?>
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Galeri Kegiatan</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Dokumentasi kegiatan dan momen penting di desa</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <?php $__currentLoopData = $latestGalleries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gallery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="relative group cursor-pointer">
                <?php if($gallery->type === 'image'): ?>
                <img src="<?php echo e(asset('storage/' . $gallery->file_path)); ?>" alt="<?php echo e($gallery->title); ?>" class="w-full h-48 object-cover rounded-lg">
                <?php else: ?>
                <div class="w-full h-48 bg-gray-200 rounded-lg flex items-center justify-center">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <?php endif; ?>
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-300 rounded-lg flex items-center justify-center">
                    <span class="text-white font-medium opacity-0 group-hover:opacity-100 transition-opacity"><?php echo e($gallery->title); ?></span>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        
        <div class="text-center mt-12">
            <a href="<?php echo e(route('gallery.index')); ?>" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                Lihat Semua Galeri
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Upcoming Agendas -->
<?php if($upcomingAgendas->count() > 0): ?>
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Agenda Mendatang</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Kegiatan dan acara yang akan datang di desa</p>
        </div>
        
        <div class="space-y-6">
            <?php $__currentLoopData = $upcomingAgendas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agenda): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-white rounded-lg shadow-md p-6 flex flex-col md:flex-row md:items-center justify-between">
                <div class="flex-1">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2"><?php echo e($agenda->title); ?></h3>
                    <p class="text-gray-600 mb-2"><?php echo e($agenda->description); ?></p>
                    <div class="flex flex-wrap gap-4 text-sm text-gray-500">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <?php echo e($agenda->start_date->format('d M Y, H:i')); ?>

                        </span>
                        <?php if($agenda->location): ?>
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <?php echo e($agenda->location); ?>

                        </span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="mt-4 md:mt-0 md:ml-6">
                    <a href="<?php echo e(route('agendas.show', $agenda->id)); ?>" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors">
                        Detail
                    </a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        
        <div class="text-center mt-12">
            <a href="<?php echo e(route('agendas.index')); ?>" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                Lihat Semua Agenda
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Call to Action -->
<section class="py-16 bg-blue-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold mb-4">Butuh Layanan Administrasi?</h2>
        <p class="text-xl mb-8 max-w-2xl mx-auto">
            Ajukan permohonan surat keterangan dan dokumen administrasi lainnya secara online
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="<?php echo e(route('letter-requests.create')); ?>" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                Ajukan Surat
            </a>
            <a href="<?php echo e(route('letter-requests.track')); ?>" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition-colors">
                Lacak Status
            </a>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\PROJEK JOKI\website-desa\resources\views/home.blade.php ENDPATH**/ ?>