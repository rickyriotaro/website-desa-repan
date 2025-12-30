<?php $__env->startSection('title', 'Agenda Kegiatan'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white">
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-orange-600 to-orange-800 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Agenda Kegiatan</h1>
                <p class="text-xl">Jadwal kegiatan dan acara di desa</p>
            </div>
        </div>
    </section>

    <!-- Filter -->
    <section class="py-8 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
                    <!-- Status Filter -->
                    <div class="flex space-x-2">
                        <a href="<?php echo e(route('agendas.index')); ?>" class="px-4 py-2 rounded-lg <?php echo e(!request('status') ? 'bg-orange-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'); ?> transition-colors">
                            Semua
                        </a>
                        <a href="<?php echo e(route('agendas.index', ['status' => 'scheduled'])); ?>" class="px-4 py-2 rounded-lg <?php echo e(request('status') == 'scheduled' ? 'bg-orange-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'); ?> transition-colors">
                            Terjadwal
                        </a>
                        <a href="<?php echo e(route('agendas.index', ['status' => 'ongoing'])); ?>" class="px-4 py-2 rounded-lg <?php echo e(request('status') == 'ongoing' ? 'bg-orange-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'); ?> transition-colors">
                            Berlangsung
                        </a>
                        <a href="<?php echo e(route('agendas.index', ['status' => 'completed'])); ?>" class="px-4 py-2 rounded-lg <?php echo e(request('status') == 'completed' ? 'bg-orange-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'); ?> transition-colors">
                            Selesai
                        </a>
                    </div>

                    <!-- Month Filter -->
                    <div class="flex items-center space-x-2">
                        <label for="month" class="text-sm font-medium text-gray-700">Bulan:</label>
                        <select id="month" onchange="filterByMonth(this.value)" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                            <option value="">Semua Bulan</option>
                            <?php for($i = 1; $i <= 12; $i++): ?>
                            <option value="<?php echo e($i); ?>" <?php echo e(request('month') == $i ? 'selected' : ''); ?>>
                                <?php echo e(DateTime::createFromFormat('!m', $i)->format('F')); ?>

                            </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Agenda List -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <?php if($agendas->count() > 0): ?>
            <div class="space-y-6">
                <?php $__currentLoopData = $agendas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agenda): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                    <div class="p-6">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                            <div class="flex-1">
                                <div class="flex items-center mb-2">
                                    <span class="px-3 py-1 text-xs font-medium rounded-full
                                        <?php if($agenda->status == 'scheduled'): ?> bg-blue-100 text-blue-800
                                        <?php elseif($agenda->status == 'ongoing'): ?> bg-green-100 text-green-800
                                        <?php elseif($agenda->status == 'completed'): ?> bg-gray-100 text-gray-800
                                        <?php else: ?> bg-red-100 text-red-800
                                        <?php endif; ?>">
                                        <?php echo e(ucfirst($agenda->status)); ?>

                                    </span>
                                    <?php if($agenda->organizer): ?>
                                    <span class="ml-2 text-sm text-gray-500">oleh <?php echo e($agenda->organizer); ?></span>
                                    <?php endif; ?>
                                </div>
                                
                                <h3 class="text-xl font-semibold text-gray-900 mb-2"><?php echo e($agenda->title); ?></h3>
                                <p class="text-gray-600 line-clamp-2"><?php echo e($agenda->description); ?></p>
                            </div>
                            <div class="mt-4 lg:mt-0 lg:ml-6">
                                <p class="text-sm text-gray-500"><?php echo e($agenda->start_date ? $agenda->start_date->format('d M Y, H:i') : 'Tanggal belum ditentukan'); ?></p>
                                <?php if($agenda->location): ?>
                                <p class="text-sm text-gray-500 mt-1"><?php echo e($agenda->location); ?></p>
                                <?php endif; ?>
                                <a href="<?php echo e(route('agendas.show', $agenda->id)); ?>" class="mt-3 inline-block text-orange-600 hover:text-orange-800 font-medium">Lihat Detail →</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php echo e($agendas->links()); ?>

            <?php else: ?>
            <!-- No Agendas -->
            <div class="text-center py-16">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum Ada Agenda</h3>
                <p class="text-gray-600">
                    <?php if(request('status') || request('month')): ?>
                    Tidak ada agenda yang sesuai dengan filter yang dipilih.
                    <?php else: ?>
                    Belum ada agenda kegiatan yang dijadwalkan.
                    <?php endif; ?>
                </p>
                <?php if(request('status') || request('month')): ?>
                <a href="<?php echo e(route('agendas.index')); ?>" class="inline-block mt-4 bg-orange-600 text-white px-6 py-2 rounded-lg hover:bg-orange-700 transition-colors">
                    Lihat Semua Agenda
                </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Upcoming Events Highlight -->
    <?php if($agendas->where('start_date', '>', now())->count() > 0): ?>
    <section class="py-16 bg-orange-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Acara Mendatang</h2>
                <p class="text-gray-600">Jangan lewatkan acara-acara penting yang akan datang</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php $__currentLoopData = $agendas->where('start_date', '>', now()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-sm font-medium text-orange-600">
                            <?php echo e($event->start_date->diffForHumans()); ?>

                        </span>
                        <span class="px-2 py-1 text-xs font-medium bg-orange-100 text-orange-800 rounded">
                            <?php echo e(ucfirst($event->status)); ?>

                        </span>
                    </div>
                    
                    <h3 class="text-lg font-semibold text-gray-900 mb-2"><?php echo e($event->title); ?></h3>
                    
                    <div class="text-sm text-gray-600 space-y-1">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <?php echo e($event->start_date->format('d M Y, H:i')); ?>

                        </div>
                        
                        <?php if($event->location): ?>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <?php echo e($event->location); ?>

                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mt-4">
                        <a href="<?php echo e(route('agendas.show', $event->id)); ?>" class="text-orange-600 font-medium hover:text-orange-800 transition-colors">
                            Lihat Detail →
                        </a>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>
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

<script>
function filterByMonth(month) {
    const url = new URL(window.location);
    if (month) {
        url.searchParams.set('month', month);
    } else {
        url.searchParams.delete('month');
    }
    window.location = url;
}
</script>
<?php $__env->stopSection(); ?>
</DOCUMENT>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\website-desa\resources\views/agendas/index.blade.php ENDPATH**/ ?>