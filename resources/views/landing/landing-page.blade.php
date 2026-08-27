@extends('layouts.layouts-landing')

@section('title', 'Home')

@section('content')
    <!-- Hero Section -->
    <header class="pt-8 pb-12 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div id="default-carousel" class="relative w-full group shadow-2xl rounded-2xl overflow-hidden" data-carousel="static">
                <!-- Carousel wrapper - Diperbesar ukurannya -->
                <div class="overflow-hidden relative h-72 sm:h-96 md:h-[400px] xl:h-[500px] 2xl:h-[600px]">
                    <!-- Item 1 -->
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <div class="absolute inset-0 bg-black/30 z-10"></div>

                        <img src="{{ asset('img/1.jpg') }}"
                            class="block absolute top-1/2 left-1/2 w-full min-h-full object-cover -translate-x-1/2 -translate-y-1/2"
                            alt="Gitstore Header 1">
                    </div>
                    <!-- Item 2 -->
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="{{ asset('img/2.jpg') }}"
                            class="block absolute top-1/2 left-1/2 w-full min-h-full object-cover -translate-x-1/2 -translate-y-1/2"
                            alt="Gitstore Header 2">
                    </div>
                    <!-- Item 3 -->
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="https://www.purina.co.id/sites/default/files/styles/hero_image_regular_desktop/public/2025-06/14%20Fakta%20Tentang%20Kucing%20yang%20Unik%20dan%20Menarik.webp?itok=aoIGBdGk"
                            class="block absolute top-1/2 left-1/2 w-full min-h-full object-cover -translate-x-1/2 -translate-y-1/2"
                            alt="Cat Fact">
                    </div>
                </div>

                <!-- Slider indicators -->
                <div class="flex absolute bottom-5 left-1/2 z-30 space-x-3 -translate-x-1/2">
                    <button type="button" class="w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-colors" aria-current="false" aria-label="Slide 1" data-carousel-slide-to="0"></button>
                    <button type="button" class="w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-colors" aria-current="false" aria-label="Slide 2" data-carousel-slide-to="1"></button>
                    <button type="button" class="w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-colors" aria-current="false" aria-label="Slide 3" data-carousel-slide-to="2"></button>
                </div>

                <!-- Slider controls (Lebih elegan & muncul saat hover) -->
                <button type="button" class="flex absolute top-0 left-0 z-30 justify-center items-center px-4 h-full cursor-pointer group focus:outline-none" data-carousel-prev>
                    <span class="inline-flex justify-center items-center w-10 h-10 rounded-full bg-black/20 group-hover:bg-black/50 backdrop-blur-sm transition-all group-focus:ring-4 group-focus:ring-white/50 group-focus:outline-none">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        <span class="hidden">Previous</span>
                    </span>
                </button>
                <button type="button" class="flex absolute top-0 right-0 z-30 justify-center items-center px-4 h-full cursor-pointer group focus:outline-none" data-carousel-next>
                    <span class="inline-flex justify-center items-center w-10 h-10 rounded-full bg-black/20 group-hover:bg-black/50 backdrop-blur-sm transition-all group-focus:ring-4 group-focus:ring-white/50 group-focus:outline-none">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        <span class="hidden">Next</span>
                    </span>
                </button>
            </div>
        </div>
    </header>

    <!-- About Us Section -->
    <section class="py-16 md:py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center gap-10 md:gap-16">
                <!-- Image Section -->
                <div class="w-full md:w-1/2">
                    <div class="relative group">
                        <div class="absolute -inset-2 bg-emerald-500 rounded-2xl blur opacity-20 group-hover:opacity-40 transition duration-500"></div>
                        <img src="{{ asset('img/2.jpg') }}" alt="About Gitstore" class="relative rounded-2xl shadow-xl w-full h-[500px] md:h-[400px] object-cover transition-transform duration-500 hover:scale-[1.02]" />
                    </div>
                </div>

                <!-- Text Section -->
                <div class="w-full md:w-1/2 flex flex-col justify-center">
                    <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-6 relative inline-block">
                        About Us
                        <span class="absolute bottom-0 left-0 w-1/3 h-1 bg-emerald-500 rounded-full -mb-2"></span>
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-8 text-lg">
                        <strong class="text-gray-900">Gitstore</strong> adalah toko yang bergerak di bidang penjualan kaos polos serta jasa sablon kaos custom. Berdiri
                        sejak tahun 2018 sebagai toko offline, Gitstore awalnya melayani pelanggan di sekitar lokasi fisiknya
                        dengan menyediakan kaos polos berkualitas dan layanan sablon satuan hingga partai besar, seperti untuk
                        komunitas, event, maupun kebutuhan bisnis.
                    </p>
                    <div>
                        <a href="{{ url('about') }}" class="inline-flex items-center bg-gray-900 text-white font-medium px-6 py-3 rounded-lg hover:bg-emerald-500 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">
                            <span>Read More</span>
                            <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <div id="featured-products" class="bg-white py-16 sm:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header & Filter -->
            <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <h2 class="text-3xl font-extrabold text-gray-900">Our Products</h2>
                    <p class="mt-2 text-sm text-gray-500">Find the best quality shirts and custom printing services.</p>
                </div>

                <!-- Search and Filter -->
                <form action="{{ route('home') }}" method="GET" class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                    <!-- Search Input -->
                    <div class="relative flex-grow max-w-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products..."
                            class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-emerald-500 focus:border-emerald-500 transition-colors">
                    </div>

                    <!-- Category Filter -->
                    <select name="category" class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-emerald-500 focus:border-emerald-500 bg-white">
                        <option value="">All Categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Sort Filter -->
                    <select name="sort" class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-emerald-500 focus:border-emerald-500 bg-white">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>

                    <!-- Apply Filter Button -->
                    <button type="submit" class="px-6 py-2.5 bg-emerald-600 text-white font-medium text-sm rounded-lg hover:bg-emerald-700 focus:ring-4 focus:ring-emerald-300 transition-colors">
                        Filter
                    </button>
                </form>
            </div>

            <!-- Products Grid -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @forelse ($products as $product)
                    <div class="product-card group bg-white rounded-xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300"
                        data-id="{{ $product->id }}" data-name="{{ $product->name }}"
                        data-price="{{ $product->price }}" data-image="{{ $product->getPrimaryImage() }}"
                        data-category="{{ $product->category->name ?? 'Uncategorized' }}">

                        <div class="relative aspect-w-1 aspect-h-1 overflow-hidden bg-gray-100">
                            <a href="{{ route('products.detail', $product->id) }}">
                                <img src="{{ $product->getPrimaryImage() }}" alt="{{ $product->name }}"
                                    class="w-full h-64 object-cover object-center group-hover:scale-105 transition-transform duration-500">
                            </a>
                            <!-- Badge Kategori -->
                            <span class="absolute top-3 left-3 px-3 py-1 text-xs font-semibold bg-white/90 backdrop-blur-sm text-gray-800 rounded-full shadow-sm">
                                {{ $product->category->name ?? 'Produk' }}
                            </span>
                        </div>

                        <div class="p-5">
                            <a href="{{ route('products.detail', $product->id) }}">
                                <h3 class="product-name text-lg font-bold text-gray-900 group-hover:text-emerald-600 transition-colors">
                                    {{ $product->name }}
                                </h3>
                            </a>
                            <p class="product-description mt-2 text-sm text-gray-500 line-clamp-2">
                                {{ Str::limit($product->description, 80) }}
                            </p>

                            <div class="mt-5 flex items-center justify-between">
                                <p class="text-lg font-extrabold text-emerald-600">
                                    {{ $product->formatted_price }}
                                </p>
                                <button class="add-to-cart p-2.5 text-sm bg-gray-900 text-white rounded-lg hover:bg-emerald-500 transition-colors flex items-center justify-center gap-2" title="Add to Cart">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full flex flex-col items-center justify-center py-16 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
                        <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                        <h3 class="text-xl font-medium text-gray-900">No products found</h3>
                        <p class="mt-2 text-gray-500">Try adjusting your search keywords or filters.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if ($products->hasPages())
                <div class="mt-10 border-t border-gray-200 pt-8">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/flowbite@1.4.0/dist/flowbite.js"></script>
    <script type="module" src="{{ asset('js/app.js') }}"></script>
@endpush
