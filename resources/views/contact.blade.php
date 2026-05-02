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
resources/views/pages/contact.blade.php
@extends('layouts.app')
@section('title', 'Hubungi Kami — ' . config('app.name'))

@section('content')
<section class="py-20">
    <div class="max-w-2xl mx-auto px-4">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Hubungi Kami</h1>
        <p class="text-gray-500 mb-10">Ada pertanyaan? Isi form di bawah ini.</p>

        <form action="{{ route('contact.store') }}" method="POST"
              class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama *</label>
                    <input type="text" name="name"
                           value="{{ old('name') }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('name') border-red-400 @enderror">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                    <input type="email" name="email"
                           value="{{ old('email') }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition @error('email') border-red-400 @enderror">
                    @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Pesan *</label>
                <textarea name="message" rows="5"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition @error('message') border-red-400 @enderror">{{ old('message') }}</textarea>
                @error('message')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                Kirim Pesan
            </button>
        </form>
    </div>
</section>
@endsection