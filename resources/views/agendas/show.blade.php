@extends('layouts.app')

@section('title', 'Detail Agenda')

@section('content')
<div class="bg-white">
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-orange-600 to-orange-800 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Detail Agenda</h1>
                <p class="text-xl">Informasi lengkap tentang acara ini</p>
            </div>
        </div>
    </section>

    <!-- Agenda Detail -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center mb-6">
                    <span class="px-3 py-1 text-xs font-medium rounded-full
                        @if($agenda->status == 'scheduled') bg-blue-100 text-blue-800
                        @elseif($agenda->status == 'ongoing') bg-green-100 text-green-800
                        @elseif($agenda->status == 'completed') bg-gray-100 text-gray-800
                        @else bg-red-100 text-red-800
                        @endif">
                        {{ ucfirst($agenda->status) }}
                    </span>
                    @if($agenda->organizer)
                    <span class="ml-2 text-sm text-gray-500">oleh {{ $agenda->organizer }}</span>
                    @endif
                </div>

                <h2 class="text-2xl font-semibold text-gray-900 mb-4">{{ $agenda->title }}</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <p class="text-sm text-gray-600"><strong>Tanggal & Waktu:</strong></p>
                        <p class="text-gray-900">{{ $agenda->start_date ? $agenda->start_date->format('d M Y, H:i') : 'Tanggal belum ditentukan' }}</p>
                        @if($agenda->end_date)
                        <p class="text-gray-900">s/d {{ $agenda->end_date->format('d M Y, H:i') }}</p>
                        @endif
                    </div>
                    <div>
                        <p class="text-sm text-gray-600"><strong>Lokasi:</strong></p>
                        <p class="text-gray-900">{{ $agenda->location ?: 'Belum ditentukan' }}</p>
                    </div>
                </div>

                @if($agenda->description)
                <div class="mb-6">
                    <p class="text-sm text-gray-600"><strong>Deskripsi:</strong></p>
                    <p class="text-gray-900">{{ $agenda->description }}</p>
                </div>
                @endif

                <div class="mt-6">
                    <a href="{{ route('agendas.index') }}" class="inline-block bg-orange-600 text-white px-6 py-2 rounded-lg hover:bg-orange-700 transition-colors">
                        Kembali ke Daftar Agenda
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection