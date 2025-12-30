<?php $__env->startSection('title', 'Statistik Desa'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white">
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Statistik Desa</h1>
                <p class="text-xl">Data demografi dan informasi penting lainnya</p>
            </div>
        </div>
    </section>

    <!-- Statistics Content -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <?php if($statistics->count() > 0): ?>
            <!-- Bar Chart -->
            <div class="mb-8">
                <h2 class="text-2xl font-semibold text-gray-900 mb-4">Visualisasi Statistik</h2>
                <div class="w-full h-80">
                    <canvas id="barChart"></canvas>
                </div>
            </div>

            <!-- Statistics List -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php $__currentLoopData = $statistics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $statistic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white rounded-lg shadow-md p-6 border-t-4 border-blue-500">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4"><?php echo e($statistic->label); ?></h3>
                    <p class="text-gray-600 mb-4"><?php echo e($statistic->description); ?></p>
                    
                    <div class="text-sm text-gray-700">
                        <p class="mb-1"><span class="font-medium">Jumlah:</span> <?php echo e(number_format($statistic->value, 0, ',', '.')); ?></p>
                        <?php if($statistic->unit): ?>
                        <p class="mb-1"><span class="font-medium">Satuan:</span> <?php echo e($statistic->unit); ?></p>
                        <?php endif; ?>
                        <p class="text-xs text-gray-500">Terakhir diperbarui: <?php echo e($statistic->updated_at->format('d M Y')); ?></p>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php else: ?>
            <!-- No Statistics Data -->
            <div class="text-center py-16">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum Ada Data Statistik</h3>
                <p class="text-gray-600">Data statistik desa belum tersedia. Silakan hubungi administrator.</p>
            </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Canvas panel initialization
    const ctx = document.getElementById('barChart').getContext('2d');
    const barChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo e(Js::from($categories)); ?>,
            datasets: [{
                label: 'Jumlah',
                data: <?php echo e(Js::from($values)); ?>,
                backgroundColor: 'rgba(59, 130, 246, 0.6)',
                borderColor: 'rgba(59, 130, 246, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Jumlah'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Kategori'
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            }
        }
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\PROJEK JOKI\website-desa\resources\views/village-statistics/index.blade.php ENDPATH**/ ?>