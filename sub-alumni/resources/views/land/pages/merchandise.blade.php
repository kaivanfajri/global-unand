@extends('land.layout')
@section('content')
    {{-- Hero Header --}}
    <section class="relative pt-32 pb-20 overflow-hidden bg-gradient-to-b from-gray-50 to-white">
        <div class="absolute inset-0">
            <div class="absolute top-0 right-0 w-96 h-96 bg-secondary/10 rounded-full filter blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-teal/10 rounded-full filter blur-3xl"></div>
        </div>

        <div class="relative container mx-auto px-4 md:px-6 lg:px-8 max-w-7xl">
            <div class="text-center" data-aos="fade-up">
                <span class="px-4 py-2 bg-primary/5 text-primary rounded-full text-sm font-semibold inline-block mb-6">
                    <i class="fa fa-shopping-bag mr-2"></i> Official Merchandise
                </span>
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-serif font-bold text-primary mb-6">
                    UNAND Store
                </h1>
                <div class="gradient-divider mx-auto mb-8"></div>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Koleksi merchandise resmi UNAND untuk alumni dan mahasiswa
                </p>
            </div>
        </div>
    </section>

    {{-- Most Viewed Products --}}
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-7xl">
            {{-- Section Header --}}
            <div class="mb-12" data-aos="fade-up">
                <div class="flex items-center gap-3 mb-3">
                    <i class="fa fa-line-chart text-3xl text-teal"></i>
                    <h2 class="text-4xl font-bold text-primary">
                        Most Viewed Products
                    </h2>
                </div>
                <p class="text-gray-600">Produk paling populer dan banyak dilihat</p>
            </div>

            {{-- Products Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($banyak_dilihat as $i => $item)
                    <div class="product-card group" data-aos="fade-up" data-aos-delay="{{ $i * 50 }}">
                        <a href="{{ route('land.merchandise.read', $item->slug) }}">
                            {{-- Product Image --}}
                            <div class="relative aspect-[4/3] overflow-hidden bg-gray-100 rounded-t-2xl">
                                <img src="{{ asset('upload/' . $item->image) }}" 
                                     alt="{{ $item->nama }}"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                
                                {{-- Badge --}}
                                @if($i === 0)
                                    <div class="absolute top-4 left-4">
                                        <span class="px-3 py-1.5 bg-secondary text-primary rounded-full text-xs font-bold flex items-center gap-1">
                                            <i class="fa fa-star"></i> Bestseller
                                        </span>
                                    </div>
                                @endif

                                {{-- Quick actions --}}
                                <div class="absolute top-4 right-4 flex flex-col gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button class="p-2.5 bg-white/90 backdrop-blur-sm rounded-full shadow-lg hover:bg-red-500 hover:text-white transition-colors">
                                        <i class="fa fa-heart text-gray-700"></i>
                                    </button>
                                    <button class="p-2.5 bg-white/90 backdrop-blur-sm rounded-full shadow-lg">
                                        <i class="fa fa-eye text-gray-700"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- Product Info --}}
                            <div class="p-5 bg-white rounded-b-2xl border border-t-0 border-gray-200 group-hover:border-teal/30">
                                {{-- Rating --}}
                                <div class="flex items-center gap-1 mb-3">
                                    @for($s = 0; $s < 5; $s++)
                                        <i class="fa fa-star {{ $s < 4 ? 'text-secondary' : 'text-gray-300' }} text-sm"></i>
                                    @endfor
                                    <span class="ml-2 text-sm text-gray-600 font-semibold">4.8</span>
                                </div>

                                {{-- Product name --}}
                                <h3 class="text-lg font-bold text-primary mb-2 line-clamp-2 group-hover:text-teal transition-colors">
                                    {{ $item->nama }}
                                </h3>

                                {{-- Description --}}
                                <p class="text-sm text-gray-600 mb-4 line-clamp-2">
                                    {{ Str::limit(strip_tags($item->deskripsi), 60) }}
                                </p>

                                {{-- Price and action --}}
                                <div class="flex items-center justify-between">
                                    <div class="text-2xl font-bold text-teal">
                                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                                    </div>
                                    <span class="p-3 bg-gradient-to-r from-primary to-teal text-white rounded-xl hover:shadow-lg transition-all">
                                        <i class="fa fa-shopping-cart"></i>
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Recently Added Products --}}
    <section class="py-16 bg-gradient-to-b from-gray-50 to-white">
        <div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-7xl">
            {{-- Section Header --}}
            <div class="mb-12" data-aos="fade-up">
                <div class="flex items-center gap-3 mb-3">
                    <i class="fa fa-magic text-3xl text-secondary"></i>
                    <h2 class="text-4xl font-bold text-primary">
                        Recently Added Products
                    </h2>
                </div>
                <p class="text-gray-600">Produk terbaru yang baru saja ditambahkan</p>
            </div>

            {{-- Products Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($terakhir_ditambahkan as $i => $item)
                    <div class="product-card group" data-aos="fade-up" data-aos-delay="{{ $i * 50 }}">
                        <a href="{{ route('land.merchandise.read', $item->slug) }}">
                            {{-- Product Image --}}
                            <div class="relative aspect-[4/3] overflow-hidden bg-gray-100 rounded-t-2xl">
                                <img src="{{ asset('upload/' . $item->image) }}" 
                                     alt="{{ $item->nama }}"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                
                                {{-- Badge --}}
                                <div class="absolute top-4 left-4">
                                    <span class="px-3 py-1.5 bg-teal text-white rounded-full text-xs font-bold flex items-center gap-1">
                                        <i class="fa fa-bolt"></i> New
                                    </span>
                                </div>

                                {{-- Quick actions --}}
                                <div class="absolute top-4 right-4 flex flex-col gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button class="p-2.5 bg-white/90 backdrop-blur-sm rounded-full shadow-lg hover:bg-red-500 hover:text-white transition-colors">
                                        <i class="fa fa-heart text-gray-700"></i>
                                    </button>
                                    <button class="p-2.5 bg-white/90 backdrop-blur-sm rounded-full shadow-lg">
                                        <i class="fa fa-eye text-gray-700"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- Product Info --}}
                            <div class="p-5 bg-white rounded-b-2xl border border-t-0 border-gray-200 group-hover:border-teal/30">
                                {{-- Rating --}}
                                <div class="flex items-center gap-1 mb-3">
                                    @for($s = 0; $s < 5; $s++)
                                        <i class="fa fa-star {{ $s < 4 ? 'text-secondary' : 'text-gray-300' }} text-sm"></i>
                                    @endfor
                                    <span class="ml-2 text-sm text-gray-600 font-semibold">4.9</span>
                                </div>

                                {{-- Product name --}}
                                <h3 class="text-lg font-bold text-primary mb-2 line-clamp-2 group-hover:text-teal transition-colors">
                                    {{ $item->nama }}
                                </h3>

                                {{-- Description --}}
                                <p class="text-sm text-gray-600 mb-4 line-clamp-2">
                                    {{ Str::limit(strip_tags($item->deskripsi), 60) }}
                                </p>

                                {{-- Price and action --}}
                                <div class="flex items-center justify-between">
                                    <div class="text-2xl font-bold text-teal">
                                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                                    </div>
                                    <span class="p-3 bg-gradient-to-r from-primary to-teal text-white rounded-xl hover:shadow-lg transition-all">
                                        <i class="fa fa-shopping-cart"></i>
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="py-20 bg-gradient-to-r from-primary to-teal text-white">
        <div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-4xl text-center">
            <div data-aos="fade-up">
                <h2 class="text-4xl md:text-5xl font-bold mb-6">
                    Tunjukkan Kebanggaan Anda sebagai Alumni UNAND
                </h2>
                <p class="text-xl text-gray-200 mb-8">
                    Dapatkan merchandise eksklusif dan dukung almamater tercinta
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('land.merchandise') }}" class="px-8 py-4 bg-secondary text-primary font-bold rounded-full hover:shadow-xl transition-all inline-block">
                        <i class="fa fa-shopping-bag mr-2"></i> Shop All Products
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
