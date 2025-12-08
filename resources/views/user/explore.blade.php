@extends('layouts.user')

@section('title', 'Explore - Kutip.in')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    {{-- 1. HERO SECTION (Logo Kutipin dan Slogan - Sesuai Gambar Model) --}}
    <div class="text-center mb-4 pt-4 pb-4">
        {{-- Menggunakan logo dari /storage/img/Kutip.in.png seperti yang kamu sebutkan --}}
        <img src="{{ asset('https://res.cloudinary.com/dq0kdch2r/image/upload/v1765085967/Asset_32x_1-removebg-preview_lwtx2m.png') }}" alt="Kutipin Logo" class="h-16 w-auto mx-auto mb-2">
        <h1 class="text-2xl  text-[#35302D]">The Mindful Collector of Verified Words</h1>
    </div>

    {{-- KUNCI PERUBAHAN: DIV PUTIH PEMBUNGKUS BESAR DENGAN SHADOW --}}
    <div class="bg-white rounded-xl shadow-lg p-6 md:p-12">
        
        {{-- 2. SOURCES TYPE SECTION (Ukuran Konsisten) --}}
        <div class="mb-14">
            <h2 class="text-2xl font-semibold text-gray-800 mb-6">Sources type</h2>
            
            {{-- Data Simulasi Warna/Gambar untuk Sources Type --}}
            @php
                // Menggunakan $sourceTypes yang ada, jika tidak, gunakan simulasi
                $sourceTypesToRender = $sourceTypes ?? collect([
                    ['value' => 'book', 'label' => 'Book', 'img_url' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a724?auto=format&fit=crop&w=400&q=80'],
                    ['value' => 'movie', 'label' => 'Movie', 'img_url' => 'https://images.unsplash.com/photo-1485846669831-41300973a0e9?auto=format&fit=crop&w=400&q=80'],
                    ['value' => 'series', 'label' => 'Series', 'img_url' => 'https://images.unsplash.com/photo-1574744044569-b59074094a9d?auto=format&fit=crop&w=400&q=80'],
                    ['value' => 'anime', 'label' => 'Anime', 'img_url' => 'https://images.unsplash.com/photo-1589825405052-16e00b2138a0?auto=format&fit=crop&w=400&q=80'],
                    ['value' => 'figure', 'label' => 'Figure', 'img_url' => 'https://images.unsplash.com/photo-1517430856034-72a39227572d?auto=format&fit=crop&w=400&q=80'],
                    ['value' => 'game', 'label' => 'Game', 'img_url' => 'https://images.unsplash.com/photo-1542751371-adc38148e658?auto=format&fit=crop&w=400&q=80'],
                ]);
            @endphp

            {{-- Grid Sumber: Konsisten 2 kolom di mobile, 4 kolom di desktop --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                
                @foreach($sourceTypesToRender as $type)
                <a href="{{ route('user.explore.type', $type['value']) ?? '#' }}" 
                   class="group relative overflow-hidden rounded-lg shadow-md transition-all duration-300 h-28 flex items-end">

                    {{-- Background Image --}}
                    <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-105" 
                         style="background-image: url('{{ $type['img_url'] ?? asset('/storage/type/' . $type['value'] . '.png') }}');">
                        {{-- Overlay gelap untuk kontras teks --}}
                        <div class="absolute inset-0 bg-black bg-opacity-40 group-hover:bg-opacity-30 transition-opacity"></div>
                    </div>
                    
                    {{-- Content (Di kiri bawah) --}}
                    <div class="relative w-full p-4">
                        <h3 class="font-bold text-white text-lg leading-none">{{ $type['label'] }}</h3>
                    </div>
                </a>
                @endforeach
            </div>
        </div>

        {{-- 3. BROWSE BY CATEGORY SECTION (Warna di-random) --}}
        <div class="mb-12">
            <h2 class="text-2xl font-semibold text-gray-800 mb-6">Browse by category</h2>
            
            {{-- Palet Warna Kustom untuk Random --}}
            @php
                $colorPalette = [
                    'bg-[#D67B6A]', // Merah bata
                    'bg-[#CFA146]',  // Kuning Mustard
                    'bg-[#A37B5C]',         // Cokelat Sedang
                    'bg-[#A389C9]',         // Ungu
                    'bg-[#E6A068]',   // Oranye Muda
                    'bg-[#A39977]', // Hijau Lumut
                    'bg-[#6F8FAF]',       // Biru Keabuan
                    'bg-[#D67584]',   // Merah Jambu Tua
                    'bg-indigo-500', // Indigo default
                    'bg-emerald-600', // Emerald default
                    'bg-red-500', // Merah default
                ];
                
                // Menggunakan $categories yang ada, jika tidak, gunakan simulasi
                $categoriesToRender = $categories->isNotEmpty() ? $categories : collect([
                    (object)['name' => 'Inspiration', 'slug' => 'inspiration'],
                    (object)['name' => 'Motivation', 'slug' => 'motivation'],
                    (object)['name' => 'Life', 'slug' => 'life'],
                    (object)['name' => 'Love', 'slug' => 'love'],
                    (object)['name' => 'Friendship', 'slug' => 'friendship'],
                    (object)['name' => 'Mental Health', 'slug' => 'mental-health'],
                    (object)['name' => 'Wisdom', 'slug' => 'wisdom'],
                    (object)['name' => 'Philosophy', 'slug' => 'philosophy'],
                    (object)['name' => 'Humor', 'slug' => 'humor'],
                ]);
                
                // Array untuk menyimpan warna yang sudah diacak
                $shuffledColors = $colorPalette;
                shuffle($shuffledColors);
            @endphp
            
            @if($categoriesToRender->count() > 0)
            {{-- Grid Kategori (3 kolom di mobile, 5 kolom di desktop) --}}
            <div class="grid grid-cols-3 lg:grid-cols-5 gap-4">
                @foreach($categoriesToRender as $index => $category)
                    @php
                        $categoryName = $category->name;
                        // Ambil warna secara bergantian dari array yang sudah diacak, ulangi jika item lebih banyak
                        $bgColor = $shuffledColors[$index % count($shuffledColors)];
                        $categorySlug = $category->slug;
                    @endphp
                    
                    <a href="{{ route('user.explore.category', $categorySlug) ?? '#' }}" 
                       class="{{ $bgColor }}  rounded-lg p-5 flex items-center justify-center text-center shadow-md 
                              hover:shadow-lg transition-all h-20 transform hover:scale-[1.02]">
                        <h3 class="font-semibold text-white text-base md:text-lg leading-tight">{{ $categoryName }}</h3>
                    </a>
                @endforeach
            </div>
            @else
            <div class="bg-gray-50 rounded-xl p-8 text-center border border-gray-200">
                <i class="fas fa-tags text-4xl text-gray-300 mb-4"></i>
                <p class="text-gray-600">No categories available yet.</p>
            </div>
            @endif
        </div>

    {{-- Penutup DIV PUTIH PEMBUNGKUS BESAR --}}
    </div> 
    
    {{-- 4. CTA (Hidden, di luar kartu putih) --}}
    <div class="mt-12 text-center hidden"> 
        <div class="bg-gradient-to-r from-indigo-50 to-purple-50 rounded-2xl p-8">
            <h3 class="text-xl font-semibold text-gray-800 mb-3">Want to see all quotes?</h3>
            <p class="text-gray-600 mb-6">Browse our complete collection with advanced search and filters.</p>
            <a href="{{ route('user.dashboard') }}" 
               class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors font-medium">
                <i class="fas fa-th-list mr-2"></i> Browse All Quotes
            </a>
        </div>
    </div>
    
</div>
@endsection

@push('scripts')
<style>
/* Gaya kustom untuk memastikan semua kartu kategori memiliki tinggi yang sama di grid */
.grid-cols-3 > a, .lg\:grid-cols-5 > a {
    min-height: 5rem; /* Menjaga tinggi minimal */
}
</style>
@endpush