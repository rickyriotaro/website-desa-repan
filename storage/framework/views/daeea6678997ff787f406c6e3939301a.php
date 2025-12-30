<?php $__env->startSection('title', $news->title); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white">
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4"><?php echo e($news->title); ?></h1>
                <p class="text-xl">Berita dan Pengumuman Desa</p>
            </div>
        </div>
    </section>

    <!-- News Detail Content -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <div class="bg-white shadow-lg rounded-lg p-8">
                        <?php if($news->featured_image): ?>
                        <img src="<?php echo e(asset('storage/' . $news->featured_image)); ?>" alt="<?php echo e($news->title); ?>" class="w-full h-auto rounded-lg mb-6">
                        <?php endif; ?>

                        <div class="flex items-center text-sm text-gray-500 mb-4">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <span><?php echo e($news->published_at->format('d M Y')); ?></span>
                            <?php if($news->category): ?>
                            <span class="mx-2">•</span>
                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs"><?php echo e($news->category->name); ?></span>
                            <?php endif; ?>
                        </div>

                        <h2 class="text-3xl font-bold text-gray-900 mb-6"><?php echo e($news->title); ?></h2>
                        
                        <div class="prose prose-lg max-w-none text-gray-700">
                            <?php echo $news->content; ?>

                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <!-- Latest News -->
                    <div class="bg-white shadow-lg rounded-lg p-6 mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Berita Terbaru</h3>
                        <ul class="space-y-4">
                            <?php $__currentLoopData = $latestNews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $latest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li>
                                <a href="<?php echo e(route('news.show', $latest->slug)); ?>" class="block hover:text-red-600 transition-colors">
                                    <h4 class="text-md font-medium text-gray-800"><?php echo e($latest->title); ?></h4>
                                    <p class="text-sm text-gray-500"><?php echo e($latest->published_at->format('d M Y')); ?></p>
                                </a>
                            </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>

                    <!-- News Categories -->
                    <?php if($categories->count() > 0): ?>
                    <div class="bg-white shadow-lg rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Kategori Berita</h3>
                        <ul class="space-y-2">
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li>
                                <a href="<?php echo e(route('news.index', ['category_id' => $category->id])); ?>" class="flex items-center justify-between text-gray-700 hover:text-red-600 transition-colors">
                                    <span><?php echo e($category->name); ?></span>
                                    <span class="text-sm text-gray-500">(<?php echo e($category->news_count); ?>)</span>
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


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\website-desa\resources\views/news/show.blade.php ENDPATH**/ ?>