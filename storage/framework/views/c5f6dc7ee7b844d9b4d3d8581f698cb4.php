<?php $__env->startSection('title', 'Dashboard Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-6">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
        <p class="text-gray-600 mt-2">Selamat datang di panel admin Website Desa</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Berita -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Berita</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo e($stats['total_news']); ?></p>
                </div>
            </div>
        </div>

        <!-- Total Galeri -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Galeri</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo e($stats['total_galleries']); ?></p>
                </div>
            </div>
        </div>

        <!-- Pengajuan Surat -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Pengajuan Surat</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo e($stats['total_letter_requests']); ?></p>
                    <p class="text-sm text-yellow-600"><?php echo e($stats['pending_letters']); ?> pending</p>
                </div>
            </div>
        </div>

        <!-- Pesan Kontak -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Pesan Kontak</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo e($stats['total_contacts']); ?></p>
                    <p class="text-sm text-purple-600"><?php echo e($stats['unread_contacts']); ?> belum dibaca</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Letter Requests -->
        <div class="bg-white rounded-lg shadow-md">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Pengajuan Surat Terbaru</h2>
            </div>
            <div class="p-6">
                <?php if($recent_letters->count() > 0): ?>
                <div class="space-y-4">
                    <?php $__currentLoopData = $recent_letters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $letter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <p class="font-medium text-gray-900"><?php echo e($letter->applicant_name); ?></p>
                            <p class="text-sm text-gray-600">Surat <?php echo e(ucfirst($letter->letter_type)); ?></p>
                            <p class="text-xs text-gray-500"><?php echo e($letter->created_at->diffForHumans()); ?></p>
                        </div>
                        <span class="px-2 py-1 text-xs font-medium rounded-full
                            <?php if($letter->status == 'pending'): ?> bg-yellow-100 text-yellow-800
                            <?php elseif($letter->status == 'processing'): ?> bg-blue-100 text-blue-800
                            <?php elseif($letter->status == 'ready'): ?> bg-green-100 text-green-800
                            <?php elseif($letter->status == 'completed'): ?> bg-gray-100 text-gray-800
                            <?php else: ?> bg-red-100 text-red-800
                            <?php endif; ?>">
                            <?php echo e(ucfirst($letter->status)); ?>

                        </span>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div class="mt-4">
                    <a href="<?php echo e(route('admin.letter-requests.index')); ?>" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        Lihat Semua →
                    </a>
                </div>
                <?php else: ?>
                <p class="text-gray-500 text-center py-4">Belum ada pengajuan surat</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Recent Contacts -->
        <div class="bg-white rounded-lg shadow-md">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Pesan Kontak Terbaru</h2>
            </div>
            <div class="p-6">
                <?php if($recent_contacts->count() > 0): ?>
                <div class="space-y-4">
                    <?php $__currentLoopData = $recent_contacts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contact): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-start justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex-1">
                            <p class="font-medium text-gray-900"><?php echo e($contact->name); ?></p>
                            <p class="text-sm text-gray-600 line-clamp-2"><?php echo e($contact->subject); ?></p>
                            <p class="text-xs text-gray-500"><?php echo e($contact->created_at->diffForHumans()); ?></p>
                        </div>
                        <span class="px-2 py-1 text-xs font-medium rounded-full ml-2
                            <?php if($contact->status == 'unread'): ?> bg-red-100 text-red-800
                            <?php elseif($contact->status == 'read'): ?> bg-yellow-100 text-yellow-800
                            <?php else: ?> bg-green-100 text-green-800
                            <?php endif; ?>">
                            <?php echo e(ucfirst($contact->status)); ?>

                        </span>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div class="mt-4">
                    <a href="<?php echo e(route('admin.contacts.index')); ?>" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        Lihat Semua →
                    </a>
                </div>
                <?php else: ?>
                <p class="text-gray-500 text-center py-4">Belum ada pesan kontak</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Upcoming Agendas -->
    <?php if($upcoming_agendas->count() > 0): ?>
    <div class="mt-8">
        <div class="bg-white rounded-lg shadow-md">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Agenda Mendatang</h2>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <?php $__currentLoopData = $upcoming_agendas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agenda): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <p class="font-medium text-gray-900"><?php echo e($agenda->title); ?></p>
                            <p class="text-sm text-gray-600"><?php echo e($agenda->start_date->format('d M Y, H:i')); ?></p>
                            <?php if($agenda->location): ?>
                            <p class="text-xs text-gray-500"><?php echo e($agenda->location); ?></p>
                            <?php endif; ?>
                        </div>
                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
                            <?php echo e(ucfirst($agenda->status)); ?>

                        </span>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div class="mt-4">
                    <a href="<?php echo e(route('admin.agendas.index')); ?>" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        Lihat Semua →
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\PROJEK JOKI\website-desa\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>