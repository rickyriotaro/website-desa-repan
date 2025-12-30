<?php $__env->startSection('title', 'Detail Permohonan Surat'); ?>

<?php $__env->startSection('content'); ?>
<div class='container mx-auto p-6 bg-white rounded-lg shadow-md'>
    <h1 class='text-2xl font-bold text-gray-800 mb-6'>Detail Permohonan Surat</h1>

    <?php if(session('success')): ?>
    <div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4' role='alert'>
        <span class='block sm:inline'><?php echo e(session('success')); ?></span>
    </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
    <div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4' role='alert'>
        <span class='block sm:inline'><?php echo e(session('error')); ?></span>
    </div>
    <?php endif; ?>

    <div class='grid grid-cols-1 md:grid-cols-2 gap-6 mb-8'>
        <div>
            <p class='text-gray-600 mb-2'><span class='font-medium'>Tracking Number:</span> <?php echo e($letterRequest->request_number); ?></p>
            <p class='text-gray-600 mb-2'><span class='font-medium'>Jenis Surat:</span> <?php echo e(ucfirst($letterRequest->letter_type)); ?></p>
            <p class='text-gray-600 mb-2'><span class='font-medium'>Nama Pemohon:</span> <?php echo e($letterRequest->applicant_name); ?></p>
            <p class='text-gray-600 mb-2'><span class='font-medium'>NIK:</span> <?php echo e($letterRequest->applicant_nik); ?></p>
            <p class='text-gray-600 mb-2'><span class='font-medium'>Alamat:</span> <?php echo e($letterRequest->applicant_address); ?></p>
            <p class='text-gray-600 mb-2'><span class='font-medium'>Telepon:</span> <?php echo e($letterRequest->applicant_phone); ?></p>
            <p class='text-gray-600 mb-2'><span class='font-medium'>Keperluan:</span> <?php echo e($letterRequest->purpose); ?></p>
            <p class='text-gray-600 mb-2'><span class='font-medium'>Tanggal Pengajuan:</span> <?php echo e($letterRequest->created_at->format('d M Y H:i')); ?></p>
            
            <?php if($letterRequest->additional_data): ?>
            <div class='mt-4'>
                <h4 class='font-medium text-gray-800 mb-2'>Data Tambahan:</h4>
                <?php $__currentLoopData = $letterRequest->additional_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <p class='text-gray-600 mb-1 text-sm'><span class='font-medium'><?php echo e(ucwords(str_replace('_', ' ', $key))); ?>:</span> <?php echo e($value); ?></p>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php endif; ?>
        </div>
        <div>
            <p class='text-gray-600 mb-2'><span class='font-medium'>Status:</span> 
                <span class='px-3 py-1 rounded-full text-sm font-semibold
                    <?php if($letterRequest->status == 'pending'): ?> bg-yellow-100 text-yellow-800
                    <?php elseif($letterRequest->status == 'processing'): ?> bg-blue-100 text-blue-800
                    <?php elseif($letterRequest->status == 'ready'): ?> bg-purple-100 text-purple-800
                    <?php elseif($letterRequest->status == 'completed'): ?> bg-green-100 text-green-800
                    <?php elseif($letterRequest->status == 'rejected'): ?> bg-red-100 text-red-800
                    <?php endif; ?>'>
                    <?php echo e(ucfirst($letterRequest->status)); ?>

                </span>
            </p>
            <?php if($letterRequest->admin_notes): ?>
            <p class='text-gray-600 mb-2'><span class='font-medium'>Catatan Admin:</span> <?php echo e($letterRequest->admin_notes); ?></p>
            <?php endif; ?>
            <?php if($letterRequest->processed_at): ?>
            <p class='text-gray-600 mb-2'><span class='font-medium'>Tanggal Diproses:</span> <?php echo e($letterRequest->processed_at->format('d M Y H:i')); ?></p>
            <?php endif; ?>
            <?php if($letterRequest->processor): ?>
            <p class='text-gray-600 mb-2'><span class='font-medium'>Diproses Oleh:</span> <?php echo e($letterRequest->processor->name); ?></p>
            <?php endif; ?>

            <h3 class='text-lg font-semibold text-gray-800 mt-6 mb-3'>Aksi</h3>
            <form action='<?php echo e(route('admin.letter-requests.update-status', $letterRequest->id)); ?>' method='POST'>
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class='flex items-center space-x-2 mb-4'>
                    <select name='status' class='px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent'>
                        <option value='pending' <?php echo e($letterRequest->status == 'pending' ? 'selected' : ''); ?>>Pending</option>
                        <option value='processing' <?php echo e($letterRequest->status == 'processing' ? 'selected' : ''); ?>>Processing</option>
                        <option value='ready' <?php echo e($letterRequest->status == 'ready' ? 'selected' : ''); ?>>Ready</option>
                        <option value='completed' <?php echo e($letterRequest->status == 'completed' ? 'selected' : ''); ?>>Completed</option>
                        <option value='rejected' <?php echo e($letterRequest->status == 'rejected' ? 'selected' : ''); ?>>Rejected</option>
                    </select>
                    <button type='submit' class='inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150'>
                        Ubah Status
                    </button>
                </div>
                <textarea name='admin_notes' rows='3' placeholder='Catatan Admin (opsional)' class='mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50'><?php echo e(old('admin_notes', $letterRequest->admin_notes)); ?></textarea>
            </form>

            <!-- PDF Actions -->
            <div class='mt-6 space-y-3'>
                <!-- Preview PDF Button -->
                <a href='<?php echo e(route('admin.letter-requests.preview-pdf', $letterRequest->id)); ?>' target='_blank' class='inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150'>
                    <svg class='w-4 h-4 mr-2' fill='none' stroke='currentColor' viewBox='0 0 24 24'>
                        <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M15 12a3 3 0 11-6 0 3 3 0 016 0z'></path>
                        <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z'></path>
                    </svg>
                    Preview PDF
                </a>

                <!-- Generate & Download PDF Button -->
                <?php if(in_array($letterRequest->status, ['ready', 'completed'])): ?>
                <a href='<?php echo e(route('admin.letter-requests.download-pdf', $letterRequest->id)); ?>' class='inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150'>
                    <svg class='w-4 h-4 mr-2' fill='none' stroke='currentColor' viewBox='0 0 24 24'>
                        <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'></path>
                    </svg>
                    Generate & Download PDF
                </a>
                <?php endif; ?>

                <?php if($letterRequest->generated_file && $letterRequest->status == 'completed'): ?>
                <p class='text-sm text-gray-600'>
                    <span class='font-medium'>File PDF:</span> 
                    <span class='text-green-600'>Sudah tersedia</span>
                    <br>
                    <span class='text-xs text-gray-500'>Dibuat: <?php echo e($letterRequest->processed_at ? $letterRequest->processed_at->format('d M Y H:i') : '-'); ?></span>
                </p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class='mt-6 text-center'>
        <a href='<?php echo e(route('admin.letter-requests.index')); ?>' class='inline-flex items-center text-gray-600 hover:text-gray-900 font-medium'>
            <svg class='w-4 h-4 mr-1' fill='none' stroke='currentColor' viewBox='0 0 24 24'>
                <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M10 19l-7-7m0 0l7-7m-7 7h18'></path>
            </svg>
            Kembali ke Daftar Permohonan
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\website-desa\resources\views/admin/letter-requests/show.blade.php ENDPATH**/ ?>