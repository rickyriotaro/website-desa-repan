<?php $__env->startSection('title', 'Galeri'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white">
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-indigo-600 to-indigo-800 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Galeri</h1>
                <p class="text-xl">Dokumentasi kegiatan dan momen penting di desa</p>
            </div>
        </div>
    </section>

    <!-- Filter -->
    <section class="py-8 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
                    <!-- Type Filter -->
                    <div class="flex space-x-2">
                        <a href="<?php echo e(route('gallery.index')); ?>" class="px-4 py-2 rounded-lg <?php echo e(!request('type') ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'); ?> transition-colors">
                            Semua
                        </a>
                        <a href="<?php echo e(route('gallery.index', ['type' => 'image'])); ?>" class="px-4 py-2 rounded-lg <?php echo e(request('type') == 'image' ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'); ?> transition-colors">
                            Foto
                        </a>
                        <a href="<?php echo e(route('gallery.index', ['type' => 'video'])); ?>" class="px-4 py-2 rounded-lg <?php echo e(request('type') == 'video' ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'); ?> transition-colors">
                            Video
                        </a>
                    </div>

                    <!-- Album Filter -->
                    <?php if($albums->count() > 0): ?>
                    <div class="flex items-center space-x-2">
                        <label for="album" class="text-sm font-medium text-gray-700">Album:</label>
                        <select id="album" onchange="filterByAlbum(this.value)" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            <option value="">Semua Album</option>
                            <?php $__currentLoopData = $albums; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $album): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($album); ?>" <?php echo e(request('album') == $album ? 'selected' : ''); ?>><?php echo e($album); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Grid -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <?php if($galleries->count() > 0): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <?php $__currentLoopData = $galleries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gallery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="group relative bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow cursor-pointer" onclick="openModal('<?php echo e($gallery->id); ?>')">
                    <?php if($gallery->type === 'image'): ?>
                    <img src="<?php echo e(asset('storage/' . $gallery->file_path)); ?>" alt="<?php echo e($gallery->title); ?>" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                    <?php else: ?>
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center relative">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                        <div class="absolute inset-0 bg-black bg-opacity-30 flex items-center justify-center">
                            <svg class="w-16 h-16 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-900 mb-1 line-clamp-2"><?php echo e($gallery->title); ?></h3>
                        <?php if($gallery->description): ?>
                        <p class="text-sm text-gray-600 line-clamp-2 mb-2"><?php echo e($gallery->description); ?></p>
                        <?php endif; ?>
                        <div class="flex items-center justify-between text-xs text-gray-500">
                            <?php if($gallery->album): ?>
                            <span class="bg-indigo-100 text-indigo-800 px-2 py-1 rounded"><?php echo e($gallery->album); ?></span>
                            <?php endif; ?>
                            <span><?php echo e($gallery->created_at->format('d M Y')); ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                <?php echo e($galleries->links()); ?>

            </div>
            <?php else: ?>
            <!-- No Gallery -->
            <div class="text-center py-16">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum Ada Galeri</h3>
                <p class="text-gray-600">
                    <?php if(request('type') || request('album')): ?>
                    Tidak ada galeri yang sesuai dengan filter yang dipilih.
                    <?php else: ?>
                    Belum ada foto atau video yang dipublikasikan.
                    <?php endif; ?>
                </p>
                <?php if(request('type') || request('album')): ?>
                <a href="<?php echo e(route('gallery.index')); ?>" class="inline-block mt-4 bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
                    Lihat Semua Galeri
                </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<!-- Modal for Gallery View -->
<div id="galleryModal" class="fixed inset-0 bg-black bg-opacity-75 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-lg max-w-4xl max-h-full overflow-auto">
        <div class="p-4 border-b border-gray-200 flex items-center justify-between">
            <h3 id="modalTitle" class="text-lg font-semibold text-gray-900"></h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div class="p-4">
            <div id="modalContent"></div>
            <div id="modalDescription" class="mt-4 text-gray-600"></div>
            <div id="modalMeta" class="mt-2 text-sm text-gray-500"></div>
        </div>
    </div>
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
const galleries = <?php echo json_encode($galleries->items(), 15, 512) ?>;

function openModal(galleryId) {
    const gallery = galleries.find(g => g.id == galleryId);
    if (!gallery) return;

    document.getElementById('modalTitle').textContent = gallery.title;
    document.getElementById('modalDescription').textContent = gallery.description || '';
    document.getElementById('modalMeta').innerHTML = `
        ${gallery.album ? `<span class="bg-indigo-100 text-indigo-800 px-2 py-1 rounded text-xs mr-2">${gallery.album}</span>` : ''}
        <span>${new Date(gallery.created_at).toLocaleDateString('id-ID')}</span>
    `;

    const modalContent = document.getElementById('modalContent');
    if (gallery.type === 'image') {
        modalContent.innerHTML = `<img src="/storage/${gallery.file_path}" alt="${gallery.title}" class="w-full h-auto rounded-lg">`;
    } else {
        modalContent.innerHTML = `<video controls class="w-full h-auto rounded-lg">
            <source src="/storage/${gallery.file_path}" type="video/mp4">
            Your browser does not support the video tag.
        </video>`;
    }

    document.getElementById('galleryModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('galleryModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

function filterByAlbum(album) {
    const url = new URL(window.location);
    if (album) {
        url.searchParams.set('album', album);
    } else {
        url.searchParams.delete('album');
    }
    window.location = url;
}

// Close modal when clicking outside
document.getElementById('galleryModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeModal();
    }
});
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\website-desa\resources\views/gallery/index.blade.php ENDPATH**/ ?>