@extends('layouts.admin')

@section('title', 'Pesan Kontak & Pengaduan')

@section('content')
<div class='container mx-auto p-6 bg-white rounded-lg shadow-md'>
    <h1 class='text-2xl font-bold text-gray-800 mb-6'>Pesan Kontak & Pengaduan</h1>

    @if(session('success'))
    <div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4' role='alert'>
        <span class='block sm:inline'>{{ session('success') }}</span>
    </div>
    @endif

    @if($contacts->count() > 0)
    <div class='overflow-x-auto'>
        <table class='min-w-full divide-y divide-gray-200'>
            <thead class='bg-gray-50'>
                <tr>
                    <th scope='col' class='px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider'>Nama</th>
                    <th scope='col' class='px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider'>Email</th>
                    <th scope='col' class='px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider'>Subjek</th>
                    <th scope='col' class='px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider'>Pesan</th>
                    <th scope='col' class='px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider'>Tanggal</th>
                    <th scope='col' class='px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider'>Aksi</th>
                </tr>
            </thead>
            <tbody class='bg-white divide-y divide-gray-200'>
                @foreach($contacts as $contact)
                <tr>
                    <td class='px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900'>{{ $contact->name }}</td>
                    <td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'>{{ $contact->email }}</td>
                    <td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'>{{ $contact->subject }}</td>
                    <td class='px-6 py-4 text-sm text-gray-500'>{{ Str::limit($contact->message, 50) }}</td>
                    <td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'>{{ $contact->created_at->format('d M Y H:i') }}</td>
                    <td class='px-6 py-4 whitespace-nowrap text-sm font-medium'>
                        <form action='{{ route('admin.contacts.destroy', $contact->id) }}' method='POST' class='inline-block' onsubmit='return confirm('Apakah Anda yakin ingin menghapus pesan ini?');'>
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
        {{ $contacts->links() }}
    </div>
    @else
    <div class='bg-yellow-50 border border-yellow-200 rounded-lg p-4'>
        <p class='text-yellow-800'>Belum ada pesan kontak atau pengaduan.</p>
    </div>
    @endif
</div>
@endsection

