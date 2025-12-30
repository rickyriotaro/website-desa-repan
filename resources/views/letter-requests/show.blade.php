@extends('layouts.app')

@section('title', 'Detail Permohonan Surat')

@section('content')
<div class="bg-white">
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-purple-600 to-purple-800 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Detail Permohonan Surat</h1>
                <p class="text-xl">Lacak status permohonan surat Anda</p>
            </div>
        </div>
    </section>

    <!-- Content -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-lg p-8">
                @if($letterRequest)
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Permohonan Surat #{{ $letterRequest->request_number }}</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <p class="text-gray-600 mb-2"><span class="font-medium">Jenis Surat:</span> {{ ucfirst($letterRequest->letter_type) }}</p>
                        <p class="text-gray-600 mb-2"><span class="font-medium">Nama Pemohon:</span> {{ $letterRequest->applicant_name }}</p>
                        <p class="text-gray-600 mb-2"><span class="font-medium">NIK:</span> {{ $letterRequest->applicant_nik }}</p>
                        <p class="text-gray-600 mb-2"><span class="font-medium">Tanggal Pengajuan:</span> {{ $letterRequest->created_at->format('d M Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 mb-2"><span class="font-medium">Status:</span> 
                            <span class="px-3 py-1 rounded-full text-sm font-semibold
                                @if($letterRequest->status == 'pending') bg-yellow-100 text-yellow-800
                                @elseif($letterRequest->status == 'processed') bg-blue-100 text-blue-800
                                @elseif($letterRequest->status == 'completed') bg-green-100 text-green-800
                                @elseif($letterRequest->status == 'rejected') bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($letterRequest->status) }}
                            </span>
                        </p>
                        @if($letterRequest->admin_notes)
                        <p class="text-gray-600 mb-2"><span class="font-medium">Catatan Admin:</span> {{ $letterRequest->admin_notes }}</p>
                        @endif
                        @if($letterRequest->completed_at)
                        <p class="text-gray-600 mb-2"><span class="font-medium">Tanggal Selesai:</span> {{ $letterRequest->completed_at->format('d M Y H:i') }}</p>
                        @endif
                    </div>
                </div>

                @if($letterRequest->status == 'completed')
                <div class="bg-green-50 border border-green-200 rounded-lg p-6 text-center mb-8">
                    <p class="text-green-800 text-lg font-semibold mb-4">Surat Anda telah selesai diproses dan siap dicetak!</p>
                    <a href="{{ route('letter-requests.download-pdf', $letterRequest->tracking_number) }}" class="inline-flex items-center bg-green-600 text-white px-6 py-3 rounded-md hover:bg-green-700 transition-colors font-medium">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Unduh Surat (PDF)
                    </a>
                </div>
                @endif

                <div class="text-center">
                    <a href="{{ route('letter-requests.index') }}" class="inline-flex items-center text-purple-600 hover:text-purple-800 font-medium">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Kembali ke Layanan Surat
                    </a>
                </div>

                @else
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">Nomor tracking tidak ditemukan atau tidak valid.</span>
                </div>
                <div class="text-center">
                    <a href="{{ route('letter-requests.index') }}" class="inline-flex items-center text-purple-600 hover:text-purple-800 font-medium">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Kembali ke Layanan Surat
                    </a>
                </div>
                @endif
            </div>
        </div>
    </section>
</div>
@endsection

