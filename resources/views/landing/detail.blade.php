@extends('layouts.layouts-landing')

@section('title', 'Product Details')

@section('content')
    <div class="bg-gray-50 py-12 md:py-24 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Back Button -->
            <div class="mb-8">
                <a href="{{ url('products') }}" class="inline-flex items-center gap-2 text-gray-500 hover:text-emerald-600 font-medium transition-colors group">
                    <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Products
                </a>
            </div>

            <!-- Product Card Section -->
            <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 overflow-hidden border border-gray-100 p-6 sm:p-10 lg:p-12">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10 lg:gap-16 items-center">

                    <!-- Image Section -->
                    <div class="relative group w-full">
                        <div class="absolute -inset-2 bg-emerald-500/20 rounded-3xl blur-xl opacity-0 group-hover:opacity-100 transition duration-500"></div>
                        <img src="{{ $product->getPrimaryImage() }}" alt="{{ $product->name }}"
                             class="relative w-full h-auto object-cover rounded-2xl shadow-sm border border-gray-100 aspect-square object-center bg-gray-100">
                    </div>

                    <!-- Text & Details Section -->
                    <div class="flex flex-col h-full justify-center">
                        <div class="mb-8">
                            <!-- Stock Badge -->
                            <div class="inline-flex items-center px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-sm font-semibold mb-6 border border-emerald-100">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                                Stock Left: {{ $product->stock }}
                            </div>

                            <!-- Product Name -->
                            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 mb-4 tracking-tight">
                                {{ $product->name }}
                            </h1>

                            <!-- Price -->
                            <div class="text-2xl sm:text-3xl font-black text-emerald-600 mb-6">
                                {{ $product->formatted_price }}
                            </div>

                            <!-- Description -->
                            <p class="text-gray-600 text-base sm:text-lg leading-relaxed whitespace-pre-line">
                                {{ $product->description }}
                            </p>
                        </div>

                        <!-- Action Area -->
                        <div class="mt-auto pt-8 border-t border-gray-100">
                            <button class="add-to-cart w-full sm:w-auto inline-flex items-center justify-center gap-3 px-8 py-4 bg-gray-900 text-white text-lg font-semibold rounded-xl hover:bg-emerald-500 hover:shadow-lg hover:shadow-emerald-200 hover:-translate-y-1 transition-all duration-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
