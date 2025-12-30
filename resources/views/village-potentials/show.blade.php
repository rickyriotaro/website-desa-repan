@extends('layouts.app')

@section('title', $potential->title)

@section('content')
<div class="bg-white">
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">{{ $potential->title }}</h1>
                <p class="text-xl">Potensi Desa</p>
            </div>
        </div>
    </section>

    <!-- Potential Detail Content -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <div class="bg-white shadow-lg rounded-lg p-8">
                        @if($potential->image)
                        <img src="{{ asset('storage/' . $potential->image) }}" alt="{{ $potential->title }}" class="w-full h-auto rounded-lg mb-6">
                        @endif

                        <div class="flex items-center text-sm text-gray-500 mb-4">
                            @if($potential->category)
                            <span class="bg-teal-100 text-teal-800 px-2 py-1 rounded-full text-xs">{{ $potential->category->name }}</span>
                            @endif
                            <span class="mx-2">•</span>
                            <span>Dipublikasikan: {{ $potential->created_at->format('d M Y') }}</span>
                        </div>

                        <h2 class="text-3xl font-bold text-gray-900 mb-6">{{ $potential->title }}</h2>
                        
                        <div class="prose prose-lg max-w-none text-gray-700">
                            {!! nl2br(e($potential->description)) !!}
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <!-- Related Potentials -->
                    @if($relatedPotentials->count() > 0)
                    <div class="bg-white shadow-lg rounded-lg p-6 mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Potensi Lainnya</h3>
                        <ul class="space-y-4">
                            @foreach($relatedPotentials as $related)
                            <li>
                                <a href="{{ route('village-potentials.show', $related->slug) }}" class="block hover:text-teal-600 transition-colors">
                                    <h4 class="text-md font-medium text-gray-800">{{ $related->title }}</h4>
                                    @if($related->category)
                                    <p class="text-sm text-gray-500">{{ $related->category->name }}</p>
                                    @endif
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <!-- Potential Categories -->
                    @if($categories->count() > 0)
                    <div class="bg-white shadow-lg rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Kategori Potensi</h3>
                        <ul class="space-y-2">
                            @foreach($categories as $category)
                            <li>
                                {{-- Perbaikan: Gunakan parameter yang benar --}}
                                <a href="{{ route('village-potentials.index', ['potential_category_id' => $category->id]) }}" class="flex items-center justify-between text-gray-700 hover:text-teal-600 transition-colors">
                                    <span>{{ $category->name }}</span>
                                    <span class="text-sm text-gray-500">({{ $category->potentials_count ?? 0 }})</span>
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>
@endsection