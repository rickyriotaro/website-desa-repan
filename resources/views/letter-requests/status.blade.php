@extends('layouts.app')

@section('title', 'Status Permohonan Surat')

@section('content')
<div class="bg-white">
    <section class="py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Status Permohonan Surat #{{ $letterRequest->request_number }}</h2>
            <div class="bg-gray-100 p-6 rounded-lg">
                <p><strong>Jenis Surat:</strong> {{ ucfirst($letterRequest->letter_type) }}</p>
                <p><strong>Nama Pemohon:</strong> {{ $letterRequest->applicant_name }}</p>
                <p><strong>NIK:</strong> {{ $letterRequest->applicant_nik }}</p>
                <p><strong>Tanggal Pengajuan:</strong> {{ $letterRequest->created_at->format('d M Y H:i') }}</p>
                <p><strong>Status:</strong> 
                    <span class="px-3 py-1 rounded-full text-sm font-semibold 
                        @if($letterRequest->status == 'pending') bg-yellow-100 text-yellow-800
                        @elseif($letterRequest->status == 'processing') bg-blue-100 text-blue-800
                        @elseif($letterRequest->status == 'completed') bg-green-100 text-green-800
                        @elseif($letterRequest->status == 'rejected') bg-red-100 text-red-800
                        @endif">
                        {{ ucfirst($letterRequest->status) }}
                    </span>
                </p>
                @if($letterRequest->admin_notes)
                <p><strong>Catatan Admin:</strong> {{ $letterRequest->admin_notes }}</p>
                @endif
            </div>
            <div class="mt-6">
                <a href="{{ route('letter-requests.index') }}" class="text-purple-600 hover:text-purple-800">Kembali ke Layanan Surat</a>
            </div>
        </div>
    </section>
</div>
@endsection