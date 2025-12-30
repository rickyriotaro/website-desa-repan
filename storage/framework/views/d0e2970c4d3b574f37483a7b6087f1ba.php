<?php $__env->startSection('title', 'Edit Potensi Desa'); ?>

<?php $__env->startSection('content'); ?>
<div class='container mx-auto p-6 bg-white rounded-lg shadow-md'>
    <h1 class='text-2xl font-bold text-gray-800 mb-6'>Edit Potensi Desa</h1>

    <?php if(session('success')): ?>
    <div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4' role='alert'>
        <span class='block sm:inline'><?php echo e(session('success')); ?></span>
    </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
    <div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4' role='alert'>
        <ul class='list-disc list-inside'>
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
    <?php endif; ?>

    <form action='<?php echo e(route('admin.village-potentials.update', $potential->id)); ?>' method='POST' enctype='multipart/form-data'>
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class='grid grid-cols-1 md:grid-cols-2 gap-6'>
            <!-- Title -->
            <div>
                <label for='title' class='block text-sm font-medium text-gray-700'>Judul Potensi</label>
                <input type='text' name='title' id='title' value='<?php echo e(old('title', $potential->title)); ?>' required class='mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50'>
            </div>

            <!-- Category -->
            <div>
                <label for='potential_category_id' class='block text-sm font-medium text-gray-700'>Kategori</label>
                <select name='potential_category_id' id='potential_category_id' class='mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50'>
                    <option value=''>Pilih Kategori</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value='<?php echo e($category->id); ?>' <?php echo e(old('potential_category_id', $potential->potential_category_id) == $category->id ? 'selected' : ''); ?>><?php echo e($category->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <!-- Image -->
            <div>
                <label for='image' class='block text-sm font-medium text-gray-700'>Gambar (Biarkan kosong jika tidak ingin mengubah)</label>
                <input type='file' name='image' id='image' class='mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100'>
                <?php if($potential->image_url): ?>
                <p class='mt-2 text-sm text-gray-500'>Current: <a href='<?php echo e(asset('storage/'.$potential->image_url)); ?>' target='_blank' class='text-indigo-600 hover:text-indigo-900'>View Image</a></p>
                <?php endif; ?>
            </div>

            <!-- Status -->
            <div>
                <label for='status' class='block text-sm font-medium text-gray-700'>Status</label>
                <select name='status' id='status' required class='mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50'>
                    <option value='draft' <?php echo e(old('status', $potential->status) == 'draft' ? 'selected' : ''); ?>>Draft</option>
                    <option value='published' <?php echo e(old('status', $potential->status) == 'published' ? 'selected' : ''); ?>>Published</option>
                </select>
            </div>

            <!-- Description -->
            <div class='md:col-span-2'>
                <label for='description' class='block text-sm font-medium text-gray-700'>Deskripsi</label>
                <textarea name='description' id='description' rows='10' required class='mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50'><?php echo e(old('description', $potential->description)); ?></textarea>
            </div>
        </div>

        <div class='mt-6'>
            <button type='submit' class='inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500'>
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\website-desa\resources\views/admin/village-potentials/edit.blade.php ENDPATH**/ ?>