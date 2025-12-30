@extends('layouts.admin')

@section('title', 'Manajemen Permohonan Surat')

@section('content')
<div class='container mx-auto p-6 bg-white rounded-lg shadow-md'>
    <h1 class='text-2xl font-bold text-gray-800 mb-6'>Manajemen Permohonan Surat</h1>

    @if(session('success'))
    <div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4' role='alert'>
        <span class='block sm:inline'>{{ session('success') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4' role='alert'>
        <span class='block sm:inline'>{{ session('error') }}</span>
    </div>
    @endif

    <div class='mb-4 flex justify-end'>
        <form action='{{ route('admin.letter-requests.index') }}' method='GET' class='flex items-center space-x-2'>
            <input type='text' name='search' placeholder='Cari berdasarkan nama/NIK/tracking...' value='{{ request('search') }}' class='px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent'>
            <select name='status' onchange='this.form.submit()' class='px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent'>
                <option value=''>Semua Status</option>
                <option value='pending' {{ request('status') == 'pending' ? 'selected' : ''}}>Pending</option>
                <option value='processing' {{ request('status') == 'processing' ? 'selected' : ''}}>Processing</option>
                <option value='ready' {{ request('status') == 'ready' ? 'selected' : ''}}>Ready</option>
                <option value='completed' {{ request('status') == 'completed' ? 'selected' : ''}}>Completed</option>
                <option value='rejected' {{ request('status') == 'rejected' ? 'selected' : ''}}>Rejected</option>
            </select>
            <button type='submit' class='inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150'>
                Filter
            </button>
        </form>
    </div>

    @if($letterRequests->count() > 0)
    <div class='overflow-x-auto'>
        <table class='min-w-full divide-y divide-gray-200'>
            <thead class='bg-gray-50'>
                <tr>
                    <th scope='col' class='px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider'>Tracking No.</th>
                    <th scope='col' class='px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider'>Jenis Surat</th>
                    <th scope='col' class='px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider'>Nama Pemohon</th>
                    <th scope='col' class='px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider'>Status</th>
                    <th scope='col' class='px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider'>Tanggal Pengajuan</th>
                    <th scope='col' class='px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider'>Aksi</th>
                </tr>
            </thead>
            <tbody class='bg-white divide-y divide-gray-200'>
                @foreach($letterRequests as $request)
                <tr>
                    <td class='px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900'>{{ $request->request_number }}</td>
                    <td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'>{{ ucfirst($request->letter_type) }}</td>
                    <td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'>{{ $request->applicant_name }}</td>
                    <td class='px-6 py-4 whitespace-nowrap text-sm'>
                        <span class='px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                            @if($request->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($request->status == 'processing') bg-blue-100 text-blue-800
                            @elseif($request->status == 'ready') bg-purple-100 text-purple-800
                            @elseif($request->status == 'completed') bg-green-100 text-green-800
                            @elseif($request->status == 'rejected') bg-red-100 text-red-800
                            @endif'>
                            {{ ucfirst($request->status) }}
                        </span>
                    </td>
                    <td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'>{{ $request->created_at->format('d M Y H:i') }}</td>
                    <td class='px-6 py-4 whitespace-nowrap text-sm font-medium'>
                        <a href='{{ route('admin.letter-requests.show', $request->id) }}' class='text-indigo-600 hover:text-indigo-900 mr-3'>Detail</a>
                        
                        @if($request->status == 'completed')
                        <a href='{{ route('admin.letter-requests.download-pdf', $request->id) }}' class='text-green-600 hover:text-green-900 mr-3'>PDF</a>
                        @endif
                        
                        <form action='{{ route('admin.letter-requests.destroy', $request->id) }}' method='POST' class='inline-block' onsubmit='return confirm("Apakah Anda yakin ingin menghapus permohonan ini?");'>
                            @csrf
                            @method('DELETE')
                            <button type='submit' class='text-red-600 hover:text-red-900'>Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class='mt-4'>
        {{ $letterRequests->links() }}
    </div>
    @else
    <div class='bg-yellow-50 border border-yellow-200 rounded-lg p-4'>
        <p class='text-yellow-800'>Belum ada permohonan surat.</p>
    </div>
    @endif
</div>
@endsection