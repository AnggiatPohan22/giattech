@extends('layouts.app')
@section('title', 'Beranda — ' . config('app.name'))

@section('content')

<!-- ── HERO ──────────────────────────────────── -->
<section class="bg-gradient-to-br from-blue-600 to-blue-800 text-white py-24">
    <div class="max-w-6xl mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
            Bangun Website <br>
            <span class="text-blue-200">Profesional Bisnis Anda</span>
        </h1>
        <p class="text-blue-100 text-xl mb-10 max-w-2xl mx-auto">
            Kami membantu bisnis Anda hadir di dunia digital dengan website
            modern, cepat, dan SEO-friendly.
        </p>
        <div class="flex gap-4 justify-center flex-wrap">
            <a href="{{ route('services') }}"
               class="bg-white text-blue-700 font-semibold px-8 py-3 rounded-lg hover:bg-blue-50 transition">
               Lihat Paket
            </a>
            <a href="{{ route('contact') }}"
               class="border-2 border-white text-white px-8 py-3 rounded-lg hover:bg-white hover:text-blue-700 transition">
               Konsultasi Gratis
            </a>
        </div>
    </div>
</section>

<!-- ── SERVICES HIGHLIGHT ────────────────────── -->
<section class="py-20 bg-gray-50">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-center text-gray-900 mb-4">Paket Layanan Kami</h2>
        <p class="text-gray-500 text-center mb-12">Pilih paket sesuai kebutuhan bisnis Anda</p>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach ($services as $service)
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-6">
                    <span class="text-blue-600 text-xl">🌐</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $service->name }}</h3>
                <p class="text-gray-500 text-sm mb-4">{{ $service->description }}</p>
                <p class="text-2xl font-bold text-blue-600">{{ $service->price }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ── LATEST POSTS ───────────────────────────── -->
@if ($latestPosts->isNotEmpty())
<section class="py-20">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-gray-900 mb-10">Artikel Terbaru</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach ($latestPosts as $post)
            <article class="border border-gray-100 rounded-xl overflow-hidden hover:shadow-md transition">
                @if ($post->thumbnail)
                <img src="{{ Storage::url($post->thumbnail) }}"
                     class="w-full h-48 object-cover"
                     alt="{{ $post->title }}">
                @endif
                <div class="p-6">
                    <p class="text-xs text-gray-400 mb-2">
                        {{ $post->published_at->format('d M Y') }}
                    </p>
                    <h3 class="font-bold text-gray-900 mb-2">{{ $post->title }}</h3>
                    <p class="text-sm text-gray-500 mb-4">{{ Str::limit($post->excerpt, 100) }}</p>
                    <a href="{{ route('blog.show', $post->slug) }}"
                       class="text-blue-600 text-sm font-medium hover:underline">Baca Selengkapnya →</a>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
BLADE
resources/views/blog/show.blade.php
@extends('layouts.app')
@section('title', $post->title . ' — ' . config('app.name'))
@section('description', $post->excerpt)

@section('content')
<article class="py-20">
    <div class="max-w-3xl mx-auto px-4">

        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-400 mb-8">
            <a href="{{ route('home') }}">Home</a> /
            <a href="{{ route('blog.index') }}">Blog</a> /
            <span class="text-gray-600">{{ Str::limit($post->title, 40) }}</span>
        </nav>

        <h1 class="text-4xl font-bold text-gray-900 mb-4 leading-tight">
            {{ $post->title }}
        </h1>

        <div class="flex items-center gap-4 text-sm text-gray-400 mb-8">
            <span>{{ $post->author->name ?? 'Admin' }}</span>
            <span>·</span>
            <span>{{ $post->published_at->isoFormat('D MMMM Y') }}</span>
            <span>·</span>
            <span>{{ $post->views }} views</span>
        </div>

        @if ($post->thumbnail)
        <img src="{{ Storage::url($post->thumbnail) }}"
             class="w-full rounded-2xl mb-10 aspect-video object-cover"
             alt="{{ $post->title }}">
        @endif

        <!-- Konten artikel -->
        <div class="prose prose-lg max-w-none">
            {!! $post->content !!}
        </div>

        <!-- Related Posts -->
        @if ($related->isNotEmpty())
        <hr class="my-16 border-gray-100">
        <h2 class="text-2xl font-bold text-gray-900 mb-8">Artikel Lainnya</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($related as $r)
            <a href="{{ route('blog.show', $r->slug) }}"
               class="border border-gray-100 rounded-xl p-5 hover:border-blue-200 hover:bg-blue-50 transition">
                <p class="font-semibold text-gray-800 text-sm">{{ $r->title }}</p>
                <p class="text-xs text-gray-400 mt-1">{{ $r->published_at->isoFormat('D MMM Y') }}</p>
            </a>
            @endforeach
        </div>
        @endif

    </div>
</article>
@endsection