<?php $__env->startSection('title', 'Edit Profil Desa'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto p-6 bg-white rounded-lg shadow-md">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Profil Desa</h1>

    <?php if(session('success')): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
        <span class="block sm:inline"><?php echo e(session('success')); ?></span>
    </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
        <ul class="list-disc list-inside">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
    <?php endif; ?>

    <form action="<?php echo e(route('admin.village-profile.update')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Village Name -->
            <div>
                <label for="village_name" class="block text-sm font-medium text-gray-700">Nama Desa</label>
                <input type="text" name="village_name" id="village_name" value="<?php echo e(old('village_name', $profile->village_name)); ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
            </div>

            <!-- Head of Village -->
            <div>
                <label for="head_of_village" class="block text-sm font-medium text-gray-700">Kepala Desa</label>
                <input type="text" name="head_of_village" id="head_of_village" value="<?php echo e(old('head_of_village', $profile->head_of_village)); ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
            </div>

            <!-- Address -->
            <div class="md:col-span-2">
                <label for="address" class="block text-sm font-medium text-gray-700">Alamat</label>
                <textarea name="address" id="address" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"><?php echo e(old('address', $profile->address)); ?></textarea>
            </div>

            <!-- Phone -->
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700">Telepon</label>
                <input type="text" name="phone" id="phone" value="<?php echo e(old('phone', $profile->phone)); ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" id="email" value="<?php echo e(old('email', $profile->email)); ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
            </div>

            <!-- History -->
            <div class="md:col-span-2">
                <label for="history" class="block text-sm font-medium text-gray-700">Sejarah</label>
                <textarea name="history" id="history" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"><?php echo e(old('history', $profile->history)); ?></textarea>
            </div>

            <!-- Vision -->
            <div class="md:col-span-2">
                <label for="vision" class="block text-sm font-medium text-gray-700">Visi</label>
                <textarea name="vision" id="vision" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"><?php echo e(old('vision', $profile->vision)); ?></textarea>
            </div>

            <!-- Mission -->
            <div class="md:col-span-2">
                <label for="mission" class="block text-sm font-medium text-gray-700">Misi</label>
                <textarea name="mission" id="mission" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"><?php echo e(old('mission', $profile->mission)); ?></textarea>
            </div>

            <!-- Di dalam form di edit.blade.php, ganti bagian ini -->
            <div class="md:col-span-2">
                <label for="logo" class="block text-sm font-medium text-gray-700">Foto Kepala Desa</label>
                <input type="file" name="logo" id="logo" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                <?php if($profile->logo): ?>
                <p class="mt-2 text-sm text-gray-500">Current: <a href="<?php echo e(asset('storage/' . $profile->logo)); ?>" target="_blank" class="text-indigo-600 hover:text-indigo-900">View Image</a></p>
                <?php endif; ?>
            </div>

            <!-- Map Embed URL -->
            <div class="md:col-span-2">
                <label for="map_embed_url" class="block text-sm font-medium text-gray-700">URL Embed Google Maps</label>
                <textarea name="map_embed_url" id="map_embed_url" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"><?php echo e(old('map_embed_url', $profile->map_embed_url)); ?></textarea>
                <p class="mt-2 text-sm text-gray-500">Dapatkan kode embed dari Google Maps (misal: iframe src)</p>
            </div>

            <div class="md:col-span-2 mt-6">
                <label class="block text-sm font-medium text-gray-700">Anggota Organisasi</label>
                <div id="organization-members">
                    <?php if($profile->organization_members): ?>
                        <?php $__currentLoopData = $profile->organization_members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="border p-4 mb-4 rounded-md" data-index="<?php echo e($index); ?>">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Nama</label>
                                        <input type="text" name="organization_members[<?php echo e($index); ?>][name]" value="<?php echo e($member['name'] ?? ''); ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Jabatan</label>
                                        <input type="text" name="organization_members[<?php echo e($index); ?>][position]" value="<?php echo e($member['position'] ?? ''); ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Foto</label>
                                        <input type="file" name="organization_members[<?php echo e($index); ?>][photo]" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                        <?php if($member['photo']): ?>
                                            <p class="mt-2 text-sm text-gray-500">Current: <a href="<?php echo e(asset('storage/' . $member['photo'])); ?>" target="_blank" class="text-indigo-600 hover:text-indigo-900">View Photo</a></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <button type="button" class="mt-2 text-red-600 hover:text-red-800 remove-member">Hapus Anggota</button>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                </div>
                <button type="button" id="add-member" class="mt-4 inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700">Tambah Anggota</button>
            </div>
        </div>

        <div class="mt-6">
            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let memberIndex = <?php echo e($profile->organization_members ? count($profile->organization_members) : 0); ?>;

        document.getElementById('add-member').addEventListener('click', function() {
            const container = document.getElementById('organization-members');
            const newMember = document.createElement('div');
            newMember.className = 'border p-4 mb-4 rounded-md';
            newMember.dataset.index = memberIndex;
            newMember.innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama</label>
                        <input type="text" name="organization_members[${memberIndex}][name]" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Jabatan</label>
                        <input type="text" name="organization_members[${memberIndex}][position]" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Foto</label>
                        <input type="file" name="organization_members[${memberIndex}][photo]" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>
                </div>
                <button type="button" class="mt-2 text-red-600 hover:text-red-800 remove-member">Hapus Anggota</button>
            `;
            container.appendChild(newMember);
            memberIndex++;
        });

        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-member')) {
                e.target.parentElement.remove();
            }
        });
    });
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\website-desa\resources\views/admin/village-profile/edit.blade.php ENDPATH**/ ?>