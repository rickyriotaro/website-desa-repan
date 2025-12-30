<?php $__env->startSection('title', $potential->title); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white">
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4"><?php echo e($potential->title); ?></h1>
                <p class="text-xl">Potensi Desa</p>
            </div>
        </div>
    </section>

    <!-- Potential Detail Content -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <div class="bg-white shadow-lg rounded-lg p-8">
                        <?php if($potential->image): ?>
                        <img src="<?php echo e(asset('storage/' . $potential->image)); ?>" alt="<?php echo e($potential->title); ?>" class="w-full h-auto rounded-lg mb-6">
                        <?php endif; ?>

                        <div class="flex items-center text-sm text-gray-500 mb-4">
                            <?php if($potential->category): ?>
                            <span class="bg-teal-100 text-teal-800 px-2 py-1 rounded-full text-xs"><?php echo e($potential->category->name); ?></span>
                            <?php endif; ?>
                            <span class="mx-2">•</span>
                            <span>Dipublikasikan: <?php echo e($potential->created_at->format('d M Y')); ?></span>
                        </div>

                        <h2 class="text-3xl font-bold text-gray-900 mb-6"><?php echo e($potential->title); ?></h2>
                        
                        <div class="prose prose-lg max-w-none text-gray-700">
                            <?php echo nl2br(e($potential->description)); ?>

                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <!-- Related Potentials -->
                    <?php if($relatedPotentials->count() > 0): ?>
                    <div class="bg-white shadow-lg rounded-lg p-6 mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Potensi Lainnya</h3>
                        <ul class="space-y-4">
                            <?php $__currentLoopData = $relatedPotentials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li>
                                <a href="<?php echo e(route('village-potentials.show', $related->slug)); ?>" class="block hover:text-teal-600 transition-colors">
                                    <h4 class="text-md font-medium text-gray-800"><?php echo e($related->title); ?></h4>
                                    <?php if($related->category): ?>
                                    <p class="text-sm text-gray-500"><?php echo e($related->category->name); ?></p>
                                    <?php endif; ?>
                                </a>
                            </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                    <?php endif; ?>

                    <!-- Potential Categories -->
                    <?php if($categories->count() > 0): ?>
                    <div class="bg-white shadow-lg rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Kategori Potensi</h3>
                        <ul class="space-y-2">
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li>
                                
                                <a href="<?php echo e(route('village-potentials.index', ['potential_category_id' => $category->id])); ?>" class="flex items-center justify-between text-gray-700 hover:text-teal-600 transition-colors">
                                    <span><?php echo e($category->name); ?></span>
                                    <span class="text-sm text-gray-500">(<?php echo e($category->potentials_count ?? 0); ?>)</span>
                                </a>
                            </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\website-desa\resources\views/village-potentials/show.blade.php ENDPATH**/ ?>