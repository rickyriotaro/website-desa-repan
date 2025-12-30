<?php $__env->startSection('title', 'Detail Permohonan Surat'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white">
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-purple-600 to-purple-800 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Detail Permohonan Surat</h1>
                <p class="text-xl">Lacak status permohonan surat Anda</p>
            </div>
        </div>
    </section>

    <!-- Content -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-lg p-8">
                <?php if($letterRequest): ?>
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Permohonan Surat #<?php echo e($letterRequest->request_number); ?></h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <p class="text-gray-600 mb-2"><span class="font-medium">Jenis Surat:</span> <?php echo e(ucfirst($letterRequest->letter_type)); ?></p>
                        <p class="text-gray-600 mb-2"><span class="font-medium">Nama Pemohon:</span> <?php echo e($letterRequest->applicant_name); ?></p>
                        <p class="text-gray-600 mb-2"><span class="font-medium">NIK:</span> <?php echo e($letterRequest->applicant_nik); ?></p>
                        <p class="text-gray-600 mb-2"><span class="font-medium">Tanggal Pengajuan:</span> <?php echo e($letterRequest->created_at->format('d M Y H:i')); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-600 mb-2"><span class="font-medium">Status:</span> 
                            <span class="px-3 py-1 rounded-full text-sm font-semibold
                                <?php if($letterRequest->status == 'pending'): ?> bg-yellow-100 text-yellow-800
                                <?php elseif($letterRequest->status == 'processed'): ?> bg-blue-100 text-blue-800
                                <?php elseif($letterRequest->status == 'completed'): ?> bg-green-100 text-green-800
                                <?php elseif($letterRequest->status == 'rejected'): ?> bg-red-100 text-red-800
                                <?php endif; ?>">
                                <?php echo e(ucfirst($letterRequest->status)); ?>

                            </span>
                        </p>
                        <?php if($letterRequest->admin_notes): ?>
                        <p class="text-gray-600 mb-2"><span class="font-medium">Catatan Admin:</span> <?php echo e($letterRequest->admin_notes); ?></p>
                        <?php endif; ?>
                        <?php if($letterRequest->completed_at): ?>
                        <p class="text-gray-600 mb-2"><span class="font-medium">Tanggal Selesai:</span> <?php echo e($letterRequest->completed_at->format('d M Y H:i')); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if($letterRequest->status == 'completed'): ?>
                <div class="bg-green-50 border border-green-200 rounded-lg p-6 text-center mb-8">
                    <p class="text-green-800 text-lg font-semibold mb-4">Surat Anda telah selesai diproses dan siap dicetak!</p>
                    <a href="<?php echo e(route('letter-requests.download-pdf', $letterRequest->tracking_number)); ?>" class="inline-flex items-center bg-green-600 text-white px-6 py-3 rounded-md hover:bg-green-700 transition-colors font-medium">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Unduh Surat (PDF)
                    </a>
                </div>
                <?php endif; ?>

                <div class="text-center">
                    <a href="<?php echo e(route('letter-requests.index')); ?>" class="inline-flex items-center text-purple-600 hover:text-purple-800 font-medium">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Kembali ke Layanan Surat
                    </a>
                </div>

                <?php else: ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">Nomor tracking tidak ditemukan atau tidak valid.</span>
                </div>
                <div class="text-center">
                    <a href="<?php echo e(route('letter-requests.index')); ?>" class="inline-flex items-center text-purple-600 hover:text-purple-800 font-medium">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Kembali ke Layanan Surat
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\website-desa\resources\views/letter-requests/show.blade.php ENDPATH**/ ?>