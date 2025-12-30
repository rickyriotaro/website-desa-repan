@extends('layouts.app')

@section('title', $news->title)

@section('content')
<div class="bg-white">
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">{{ $news->title }}</h1>
                <p class="text-xl">Berita dan Pengumuman Desa</p>
            </div>
        </div>
    </section>

    <!-- News Detail Content -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <div class="bg-white shadow-lg rounded-lg p-8">
                        @if($news->featured_image)
                        <img src="{{ asset('storage/' . $news->featured_image) }}" alt="{{ $news->title }}" class="w-full h-auto rounded-lg mb-6">
                        @endif

                        <div class="flex items-center text-sm text-gray-500 mb-4">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <span>{{ $news->published_at->format('d M Y') }}</span>
                            @if($news->category)
                            <span class="mx-2">•</span>
                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">{{ $news->category->name }}</span>
                            @endif
                        </div>

                        <h2 class="text-3xl font-bold text-gray-900 mb-6">{{ $news->title }}</h2>
                        
                        <div class="prose prose-lg max-w-none text-gray-700">
                            {!! $news->content !!}
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <!-- Latest News -->
                    <div class="bg-white shadow-lg rounded-lg p-6 mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Berita Terbaru</h3>
                        <ul class="space-y-4">
                            @foreach($latestNews as $latest)
                            <li>
                                <a href="{{ route('news.show', $latest->slug) }}" class="block hover:text-red-600 transition-colors">
                                    <h4 class="text-md font-medium text-gray-800">{{ $latest->title }}</h4>
                                    <p class="text-sm text-gray-500">{{ $latest->published_at->format('d M Y') }}</p>
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- News Categories -->
                    @if($categories->count() > 0)
                    <div class="bg-white shadow-lg rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Kategori Berita</h3>
                        <ul class="space-y-2">
                            @foreach($categories as $category)
                            <li>
                                <a href="{{ route('news.index', ['category_id' => $category->id]) }}" class="flex items-center justify-between text-gray-700 hover:text-red-600 transition-colors">
                                    <span>{{ $category->name }}</span>
                                    <span class="text-sm text-gray-500">({{ $category->news_count }})</span>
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

