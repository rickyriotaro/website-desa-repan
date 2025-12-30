@extends('layouts.admin')

@section('title', 'Edit Agenda Kegiatan')

@section('content')
<div class='container mx-auto p-6 bg-white rounded-lg shadow-md'>
    <h1 class='text-2xl font-bold text-gray-800 mb-6'>Edit Agenda Kegiatan</h1>

    @if(session('success'))
    <div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4' role='alert'>
        <span class='block sm:inline'>{{ session('success') }}</span>
    </div>
    @endif

    @if($errors->any())
    <div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4' role='alert'>
        <ul class='list-disc list-inside'>
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action='{{ route('admin.agendas.update', $agenda->id) }}' method='POST'>
        @csrf
        @method('PUT')

        <div class='grid grid-cols-1 md:grid-cols-2 gap-6'>
            <!-- Title -->
            <div>
                <label for='title' class='block text-sm font-medium text-gray-700'>Judul Agenda</label>
                <input type='text' name='title' id='title' value='{{ old('title', $agenda->title) }}' required class='mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50'>
            </div>

            <!-- Date -->
            <div>
                <label for='start_date' class='block text-sm font-medium text-gray-700'>Tanggal</label>
                <input type='date' name='start_date' id='start_date' value='{{ old('start_date', $agenda->start_date->format('Y-m-d')) }}' required class='mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50'>
            </div>

            <!-- Location -->
            <div>
                <label for='location' class='block text-sm font-medium text-gray-700'>Lokasi</label>
                <input type='text' name='location' id='location' value='{{ old('location', $agenda->location) }}' required class='mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50'>
            </div>

            <!-- Description -->
            <div class='md:col-span-2'>
                <label for='description' class='block text-sm font-medium text-gray-700'>Deskripsi (Opsional)</label>
                <textarea name='description' id='description' rows='5' class='mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50'>{{ old('description', $agenda->description) }}</textarea>
            </div>
        </div>

        <div class='mt-6'>
            <button type='submit' class='inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500'>
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection

