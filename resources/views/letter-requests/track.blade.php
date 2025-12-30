@extends('layouts.app')

@section('title', 'Lacak Permohonan Surat')

@section('content')
<div class="bg-white">
    <section class="py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Lacak Status Permohonan</h2>
            @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                {{ session('error') }}
            </div>
            @endif
            <form action="{{ route('letter-requests.check-status') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label for="request_number" class="block text-sm font-medium text-gray-700 mb-2">
                        Nomor Tracking <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="request_number" id="request_number" required class="w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
                <div>
                    <label for="applicant_nik" class="block text-sm font-medium text-gray-700 mb-2">
                        NIK <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="applicant_nik" id="applicant_nik" required class="w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
                <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-md hover:bg-purple-700">
                    Lacak Status
                </button>
            </form>
        </div>
    </section>
</div>
@endsection