@extends('layouts.admin')

@section('title', 'Manajemen Profil Desa')

@section('content')
<div class="container mx-auto p-6 bg-white rounded-lg shadow-md">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Manajemen Profil Desa</h1>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
    @endif

    @if($profile)
    <div class="mb-6 p-4 border rounded-md bg-gray-50">
        <h2 class="text-xl font-semibold text-gray-700 mb-3">Profil Desa Saat Ini</h2>
        <p class="text-gray-600 mb-2"><span class="font-medium">Nama Desa:</span> {{ $profile->village_name }}</p>
        <p class="text-gray-600 mb-2"><span class="font-medium">Kepala Desa:</span> {{ $profile->head_of_village }}</p>
        <p class="text-gray-600 mb-2"><span class="font-medium">Alamat:</span> {{ $profile->address }}</p>
        <p class="text-gray-600 mb-2"><span class="font-medium">Telepon:</span> {{ $profile->phone }}</p>
        <p class="text-gray-600 mb-2"><span class="font-medium">Email:</span> {{ $profile->email }}</p>
        <p class="text-gray-600 mb-2"><span class="font-medium">Sejarah:</span> {{ Str::limit($profile->history, 100) }}</p>
        <p class="text-gray-600 mb-2"><span class="font-medium">Visi:</span> {{ Str::limit($profile->vision, 100) }}</p>
        <p class="text-gray-600 mb-2"><span class="font-medium">Misi:</span> {{ Str::limit($profile->mission, 100) }}</p>
        <p class="text-gray-600 mb-2"><span class="font-medium">Deskripsi Organisasi:</span> {{ Str::limit($profile->organization_description, 100) }}</p>
        @if($profile->organization_chart_url)
        <p class="text-gray-600 mb-2"><span class="font-medium">Bagan Organisasi:</span> <a href="{{ asset('storage/' . $profile->organization_chart_url) }}" target="_blank" class="text-indigo-600 hover:text-indigo-900">Lihat Bagan</a></p>
        @endif
        <p class="text-gray-600 mb-2"><span class="font-medium">Google Maps Embed:</span> {{ Str::limit($profile->map_embed_url, 100) }}</p>

        <div class="mt-4 flex space-x-2">
            <a href="{{ route('admin.village-profile.edit') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Edit Profil
            </a>
            <form action="{{ route('admin.village-profile.destroy') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus profil desa? Ini akan menghapus semua data profil.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Hapus Profil
                </button>
            </form>
        </div>
    </div>
    @else
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <p class="text-yellow-800">Belum ada profil desa. Silakan tambahkan yang baru.</p>
        <div class="mt-4">
            <a href="{{ route('admin.village-profile.create') }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Tambah Profil Desa
            </a>
        </div>
    </div>
    @endif
</div>
@endsection
