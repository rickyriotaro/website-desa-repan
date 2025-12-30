<?php $__env->startSection('title', 'Pengajuan Surat'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white">
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-green-600 to-green-800 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Pengajuan Surat</h1>
                <p class="text-xl">Ajukan permohonan surat keterangan secara online</p>
            </div>
        </div>
    </section>

    <!-- Form Section -->
    <section class="py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Form Pengajuan Surat</h2>
                    
                    <?php if($errors->any()): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                        <ul class="list-disc list-inside">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                    <?php endif; ?>

                    <form action="<?php echo e(route('letter-requests.store')); ?>" method="POST" class="space-y-6">
                        <?php echo csrf_field(); ?>
                        
                        <!-- Jenis Surat -->
                        <div>
                            <label for="letter_type" class="block text-sm font-medium text-gray-700 mb-2">
                                Jenis Surat <span class="text-red-500">*</span>
                            </label>
                            <select name="letter_type" id="letter_type" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                <option value="">Pilih Jenis Surat</option>
                                <option value="domisili" <?php echo e(old('letter_type') == 'domisili' ? 'selected' : ''); ?>>Surat Keterangan Domisili</option>
                                <option value="usaha" <?php echo e(old('letter_type') == 'usaha' ? 'selected' : ''); ?>>Surat Keterangan Usaha</option>
                                <option value="keterangan" <?php echo e(old('letter_type') == 'keterangan' ? 'selected' : ''); ?>>Surat Keterangan Umum</option>
                                <option value="pengantar" <?php echo e(old('letter_type') == 'pengantar' ? 'selected' : ''); ?>>Surat Pengantar</option>
                                <option value="lainnya" <?php echo e(old('letter_type') == 'lainnya' ? 'selected' : ''); ?>>Lainnya</option>
                            </select>
                        </div>

                        <!-- Data Pemohon -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="applicant_name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="applicant_name" id="applicant_name" value="<?php echo e(old('applicant_name')); ?>" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            </div>

                            <div>
                                <label for="applicant_nik" class="block text-sm font-medium text-gray-700 mb-2">
                                    NIK <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="applicant_nik" id="applicant_nik" value="<?php echo e(old('applicant_nik')); ?>" required maxlength="16" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            </div>
                        </div>

                        <div>
                            <label for="applicant_phone" class="block text-sm font-medium text-gray-700 mb-2">
                                Nomor Telepon <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" name="applicant_phone" id="applicant_phone" value="<?php echo e(old('applicant_phone')); ?>" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        </div>

                        <div>
                            <label for="applicant_address" class="block text-sm font-medium text-gray-700 mb-2">
                                Alamat Lengkap <span class="text-red-500">*</span>
                            </label>
                            <textarea name="applicant_address" id="applicant_address" rows="3" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"><?php echo e(old('applicant_address')); ?></textarea>
                        </div>

                        <div>
                            <label for="purpose" class="block text-sm font-medium text-gray-700 mb-2">
                                Keperluan/Tujuan <span class="text-red-500">*</span>
                            </label>
                            <textarea name="purpose" id="purpose" rows="3" required placeholder="Jelaskan keperluan atau tujuan pengajuan surat..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"><?php echo e(old('purpose')); ?></textarea>
                        </div>

                        <div>
                            <label for="additional_data" class="block text-sm font-medium text-gray-700 mb-2">
                                Keterangan Tambahan
                            </label>
                            <textarea name="additional_data" id="additional_data" rows="3" placeholder="Informasi tambahan yang diperlukan (opsional)" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"><?php echo e(old('additional_data')); ?></textarea>
                        </div>

                        <!-- Informasi Proses -->
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <h3 class="font-semibold text-blue-900 mb-2">Informasi Proses:</h3>
                            <ul class="text-sm text-blue-800 space-y-1">
                                <li>• Pengajuan akan diproses dalam 1-3 hari kerja</li>
                                <li>• Anda akan mendapat nomor tracking untuk memantau status</li>
                                <li>• Surat yang sudah jadi dapat diunduh melalui website</li>
                                <li>• Pastikan data yang diisi sudah benar dan lengkap</li>
                            </ul>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-center justify-between">
                            <a href="<?php echo e(route('letter-requests.index')); ?>" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 transition-colors">
                                Kembali
                            </a>
                            <button type="submit" class="bg-green-600 text-white px-8 py-2 rounded-lg hover:bg-green-700 transition-colors">
                                Ajukan Permohonan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- How to Track -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Cara Melacak Status Pengajuan</h2>
                <p class="text-gray-600">Ikuti langkah-langkah berikut untuk memantau status pengajuan surat Anda</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-green-600">1</span>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Ajukan Permohonan</h3>
                    <p class="text-gray-600">Isi form pengajuan dengan data yang lengkap dan benar</p>
                </div>

                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-green-600">2</span>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Dapatkan Nomor Tracking</h3>
                    <p class="text-gray-600">Setelah submit, Anda akan mendapat nomor tracking</p>
                </div>

                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-green-600">3</span>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Pantau Status</h3>
                    <p class="text-gray-600">Gunakan nomor tracking untuk memantau progress pengajuan</p>
                </div>
            </div>

            <div class="text-center mt-12">
                <a href="<?php echo e(route('letter-requests.track')); ?>" class="bg-green-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-700 transition-colors">
                    Lacak Status Pengajuan
                </a>
            </div>
        </div>
    </section>
</div>

<script>
document.getElementById('applicant_nik').addEventListener('input', function(e) {
    // Only allow numbers
    this.value = this.value.replace(/[^0-9]/g, '');
    
    // Limit to 16 characters
    if (this.value.length > 16) {
        this.value = this.value.slice(0, 16);
    }
});

document.getElementById('applicant_phone').addEventListener('input', function(e) {
    // Only allow numbers, +, -, and spaces
    this.value = this.value.replace(/[^0-9+\-\s]/g, '');
});
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\PROJEK JOKI\website-desa\resources\views/letter-requests/create.blade.php ENDPATH**/ ?>