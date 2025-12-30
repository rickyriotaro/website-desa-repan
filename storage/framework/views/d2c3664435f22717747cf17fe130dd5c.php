<?php $__env->startSection('title', 'Potensi Desa'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white">
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Potensi Desa</h1>
                <p class="text-xl">Berbagai potensi yang dimiliki desa</p>
            </div>
        </div>
    </section>

    <!-- Filter -->
    <section class="py-8 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
                    <!-- Category Filter -->
                    <?php if($categories->count() > 0): ?>
                    <div class="flex items-center space-x-2">
                        <label for="category" class="text-sm font-medium text-gray-700">Kategori:</label>
                        <select id="category" onchange="filterByCategory(this.value)" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                            <option value="">Semua Kategori</option>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($category->id); ?>" <?php echo e(request('potential_category_id') == $category->id ? 'selected' : ''); ?>>
                                <?php echo e($category->name); ?>

                            </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Potentials Grid -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <?php if($potentials->count() > 0): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <?php $__currentLoopData = $potentials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $potential): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                    <a href="<?php echo e(route('village-potentials.show', $potential->slug)); ?>">
                        <?php if($potential->image): ?>
                        <img src="<?php echo e(asset('storage/' . $potential->image)); ?>" alt="<?php echo e($potential->title); ?>" class="w-full h-48 object-cover">
                        <?php else: ?>
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-400">
                            Tidak Ada Gambar
                        </div>
                        <?php endif; ?>
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-900 mb-1 line-clamp-2"><?php echo e($potential->title); ?></h3>
                            <?php if($potential->category): ?>
                            <span class="bg-teal-100 text-teal-800 px-2 py-1 rounded text-xs mb-2 inline-block"><?php echo e($potential->category->name); ?></span>
                            <?php endif; ?>
                            <p class="text-sm text-gray-600 line-clamp-3"><?php echo e($potential->description); ?></p>
                        </div>
                    </a>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                <?php echo e($potentials->links()); ?>

            </div>
            <?php else: ?>
            <!-- No Potentials -->
            <div class="text-center py-16">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum Ada Potensi Desa</h3>
                <p class="text-gray-600">
                    <?php if(request('potential_category_id')): ?>
                    Tidak ada potensi desa yang sesuai dengan filter yang dipilih.
                    <?php else: ?>
                    Belum ada data potensi desa yang dipublikasikan.
                    <?php endif; ?>
                </p>
                <?php if(request('potential_category_id')): ?>
                <a href="<?php echo e(route('village-potentials.index')); ?>" class="inline-block mt-4 bg-teal-600 text-white px-6 py-2 rounded-lg hover:bg-teal-700 transition-colors">
                    Lihat Semua Potensi
                </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

<script>
function filterByCategory(categoryId) {
    const url = new URL(window.location);
    if (categoryId) {
        url.searchParams.set('potential_category_id', categoryId);
    } else {
        url.searchParams.delete('potential_category_id');
    }
    window.location = url;
}
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\website-desa\resources\views/village-potentials/index.blade.php ENDPATH**/ ?>