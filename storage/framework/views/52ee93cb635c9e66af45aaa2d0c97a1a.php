<?php $__env->startSection('title', 'Layanan Surat'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white">
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-purple-600 to-purple-800 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Layanan Surat</h1>
                <p class="text-xl">Ajukan permohonan surat secara online</p>
            </div>
        </div>
    </section>

    <!-- Content -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <div class="bg-white shadow-lg rounded-lg p-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Jenis Layanan Surat</h2>
                        <p class="text-gray-700 mb-8">Pilih jenis surat yang ingin Anda ajukan:</p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                                <h3 class="text-xl font-semibold text-gray-900 mb-3">Surat Keterangan Domisili</h3>
                                <p class="text-gray-600 mb-4">Surat yang menyatakan bahwa seseorang berdomisili di suatu tempat.</p>
                                <a href="<?php echo e(route('letter-requests.create', ['type' => 'domisili'])); ?>" class="inline-flex items-center text-purple-600 hover:text-purple-800 font-medium">
                                    Ajukan Sekarang
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                    </svg>
                                </a>
                            </div>

                            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                                <h3 class="text-xl font-semibold text-gray-900 mb-3">Surat Keterangan Usaha</h3>
                                <p class="text-gray-600 mb-4">Surat yang menyatakan bahwa seseorang memiliki usaha di suatu tempat.</p>
                                <a href="<?php echo e(route('letter-requests.create', ['type' => 'usaha'])); ?>" class="inline-flex items-center text-purple-600 hover:text-purple-800 font-medium">
                                    Ajukan Sekarang
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                    </svg>
                                </a>
                            </div>

                            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                                <h3 class="text-xl font-semibold text-gray-900 mb-3">Surat Keterangan Tidak Mampu</h3>
                                <p class="text-gray-600 mb-4">Surat yang menyatakan bahwa seseorang tergolong tidak mampu.</p>
                                <a href="<?php echo e(route('letter-requests.create', ['type' => 'sktm'])); ?>" class="inline-flex items-center text-purple-600 hover:text-purple-800 font-medium">
                                    Ajukan Sekarang
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                    </svg>
                                </a>
                            </div>

                            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                                <h3 class="text-xl font-semibold text-gray-900 mb-3">Surat Pengantar Nikah</h3>
                                <p class="text-gray-600 mb-4">Surat pengantar untuk keperluan pernikahan.</p>
                                <a href="<?php echo e(route('letter-requests.create', ['type' => 'nikah'])); ?>" class="inline-flex items-center text-purple-600 hover:text-purple-800 font-medium">
                                    Ajukan Sekarang
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <!-- Track Request -->
                    <div class="bg-white shadow-lg rounded-lg p-6 mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Lacak Status Permohonan</h3>
                        <p class="text-gray-600 mb-4">Masukkan nomor tracking Anda untuk melihat status permohonan surat.</p>
                        <form action="<?php echo e(route('letter-requests.track')); ?>" method="GET">
                            <input type="text" name="tracking_number" placeholder="Nomor Tracking" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent mb-4">
                            <button type="submit" class="w-full bg-purple-600 text-white py-2 px-4 rounded-md hover:bg-purple-700 transition-colors font-medium">
                                Lacak
                            </button>
                        </form>
                    </div>

                    <!-- Contact Info -->
                    <div class="bg-purple-50 border border-purple-200 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-purple-900 mb-4">Butuh Bantuan?</h3>
                        <p class="text-purple-800 mb-4">Jika Anda memiliki pertanyaan atau membutuhkan bantuan, silakan hubungi kami:</p>
                        <ul class="space-y-2 text-purple-700">
                            <li><i class="fas fa-phone-alt mr-2"></i> Telepon: (021) 123-4567</li>
                            <li><i class="fas fa-envelope mr-2"></i> Email: info@desa.com</li>
                            <li><i class="fas fa-map-marker-alt mr-2"></i> Alamat: Jl. Raya Desa No. 123</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\PROJEK JOKI\website-desa\resources\views/letter-requests/index.blade.php ENDPATH**/ ?>