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
                    <i class="fa fa-briefcase mr-2"></i> Career Opportunities
                </span>
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-serif font-bold text-primary mb-6">
                    Careers
                </h1>
                <div class="gradient-divider mx-auto mb-8"></div>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Temukan peluang karir terbaik dari perusahaan-perusahaan terkemuka
                </p>
            </div>
        </div>
    </section>

    {{-- Companies Grid --}}
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-7xl">
            {{-- Section Header --}}
            <div class="mb-12" data-aos="fade-up">
                <div class="flex items-center gap-3 mb-3">
                    <i class="fa fa-building text-3xl text-teal"></i>
                    <h2 class="text-4xl font-bold text-primary">
                        Partner Companies
                    </h2>
                </div>
                <p class="text-gray-600">Jelajahi peluang karir dari perusahaan partner</p>
            </div>

            {{-- Companies Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($career as $i => $item)
                    <a href="{{ route('land.career.read', $item->id) }}" class="block">
                        <div class="company-card group" data-aos="fade-up" data-aos-delay="{{ $i * 50 }}">
                            {{-- Company Image --}}
                            <div class="relative aspect-square overflow-hidden bg-gradient-to-br from-gray-100 to-gray-200 rounded-t-2xl">
                                <img src="{{ asset('upload/' . $item->image) }}" 
                                     alt="{{ $item->perusahaan }}"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                                
                                {{-- Badge --}}
                                @if($i < 3)
                                    <div class="absolute top-4 left-4">
                                        <span class="px-3 py-1.5 bg-secondary text-primary rounded-full text-xs font-bold flex items-center gap-1">
                                            <i class="fa fa-star"></i> Featured
                                        </span>
                                    </div>
                                @endif
                            </div>

                            {{-- Company Info --}}
                            <div class="p-6 bg-white rounded-b-2xl border border-t-0 border-gray-200 group-hover:border-teal/30">
                                <h3 class="text-xl font-bold text-primary mb-3 group-hover:text-teal transition-colors">
                                    {{ $item->perusahaan }}
                                </h3>
                                
                                <div class="space-y-2 mb-4">
                                    <div class="flex items-center gap-2 text-sm text-gray-600">
                                        <i class="fa fa-building text-teal"></i>
                                        <span>Company</span>
                                    </div>
                                </div>

                                <span class="flex items-center gap-2 text-teal font-semibold text-sm group-hover:gap-3 transition-all">
                                    View Details
                                    <i class="fa fa-arrow-right"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="py-20 bg-gradient-to-r from-primary to-teal text-white">
        <div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-4xl text-center">
            <div data-aos="fade-up">
                <h2 class="text-4xl md:text-5xl font-bold mb-6">
                    Ingin Menambahkan Lowongan dari Perusahaan Anda?
                </h2>
                <p class="text-xl text-gray-200 mb-8">
                    Hubungi kami untuk mendaftarkan perusahaan Anda sebagai partner recruitment
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="mailto:alumni@unand.ac.id" class="px-8 py-4 bg-secondary text-primary font-bold rounded-full hover:shadow-xl transition-all inline-block">
                        <i class="fa fa-envelope mr-2"></i> Contact Us
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
