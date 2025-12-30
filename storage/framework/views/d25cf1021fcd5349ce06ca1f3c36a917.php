<?php $__env->startSection('title', 'Manajemen Permohonan Surat'); ?>

<?php $__env->startSection('content'); ?>
<div class='container mx-auto p-6 bg-white rounded-lg shadow-md'>
    <h1 class='text-2xl font-bold text-gray-800 mb-6'>Manajemen Permohonan Surat</h1>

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

    <div class='mb-4 flex justify-end'>
        <form action='<?php echo e(route('admin.letter-requests.index')); ?>' method='GET' class='flex items-center space-x-2'>
            <input type='text' name='search' placeholder='Cari berdasarkan nama/NIK/tracking...' value='<?php echo e(request('search')); ?>' class='px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent'>
            <select name='status' onchange='this.form.submit()' class='px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent'>
                <option value=''>Semua Status</option>
                <option value='pending' <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>Pending</option>
                <option value='processing' <?php echo e(request('status') == 'processing' ? 'selected' : ''); ?>>Processing</option>
                <option value='ready' <?php echo e(request('status') == 'ready' ? 'selected' : ''); ?>>Ready</option>
                <option value='completed' <?php echo e(request('status') == 'completed' ? 'selected' : ''); ?>>Completed</option>
                <option value='rejected' <?php echo e(request('status') == 'rejected' ? 'selected' : ''); ?>>Rejected</option>
            </select>
            <button type='submit' class='inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150'>
                Filter
            </button>
        </form>
    </div>

    <?php if($letterRequests->count() > 0): ?>
    <div class='overflow-x-auto'>
        <table class='min-w-full divide-y divide-gray-200'>
            <thead class='bg-gray-50'>
                <tr>
                    <th scope='col' class='px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider'>Tracking No.</th>
                    <th scope='col' class='px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider'>Jenis Surat</th>
                    <th scope='col' class='px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider'>Nama Pemohon</th>
                    <th scope='col' class='px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider'>Status</th>
                    <th scope='col' class='px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider'>Tanggal Pengajuan</th>
                    <th scope='col' class='px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider'>Aksi</th>
                </tr>
            </thead>
            <tbody class='bg-white divide-y divide-gray-200'>
                <?php $__currentLoopData = $letterRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class='px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900'><?php echo e($request->request_number); ?></td>
                    <td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'><?php echo e(ucfirst($request->letter_type)); ?></td>
                    <td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'><?php echo e($request->applicant_name); ?></td>
                    <td class='px-6 py-4 whitespace-nowrap text-sm'>
                        <span class='px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                            <?php if($request->status == 'pending'): ?> bg-yellow-100 text-yellow-800
                            <?php elseif($request->status == 'processing'): ?> bg-blue-100 text-blue-800
                            <?php elseif($request->status == 'ready'): ?> bg-purple-100 text-purple-800
                            <?php elseif($request->status == 'completed'): ?> bg-green-100 text-green-800
                            <?php elseif($request->status == 'rejected'): ?> bg-red-100 text-red-800
                            <?php endif; ?>'>
                            <?php echo e(ucfirst($request->status)); ?>

                        </span>
                    </td>
                    <td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'><?php echo e($request->created_at->format('d M Y H:i')); ?></td>
                    <td class='px-6 py-4 whitespace-nowrap text-sm font-medium'>
                        <a href='<?php echo e(route('admin.letter-requests.show', $request->id)); ?>' class='text-indigo-600 hover:text-indigo-900 mr-3'>Detail</a>
                        
                        <?php if($request->status == 'completed'): ?>
                        <a href='<?php echo e(route('admin.letter-requests.download-pdf', $request->id)); ?>' class='text-green-600 hover:text-green-900 mr-3'>PDF</a>
                        <?php endif; ?>
                        
                        <form action='<?php echo e(route('admin.letter-requests.destroy', $request->id)); ?>' method='POST' class='inline-block' onsubmit='return confirm("Apakah Anda yakin ingin menghapus permohonan ini?");'>
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type='submit' class='text-red-600 hover:text-red-900'>Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    <div class='mt-4'>
        <?php echo e($letterRequests->links()); ?>

    </div>
    <?php else: ?>
    <div class='bg-yellow-50 border border-yellow-200 rounded-lg p-4'>
        <p class='text-yellow-800'>Belum ada permohonan surat.</p>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\PROJEK JOKI\website-desa\resources\views/admin/letter-requests/index.blade.php ENDPATH**/ ?>