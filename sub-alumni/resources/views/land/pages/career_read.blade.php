@extends('land.layout')
@section('content')
    {{-- Simple Header --}}
    <section class="pt-32 pb-8 bg-white">
        <div class="container mx-auto px-4 max-w-4xl">
            {{-- Breadcrumb --}}
            <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
                <a href="{{ route('land.home') }}" class="hover:text-primary">Home</a>
                <i class="fa fa-chevron-right text-xs"></i>
                <a href="{{ route('land.career') }}" class="hover:text-primary">Karir</a>
                <i class="fa fa-chevron-right text-xs"></i>
                <span class="text-primary">Detail</span>
            </div>

            {{-- Company Name --}}
            <h1 class="text-3xl md:text-4xl font-bold text-primary mb-4 leading-tight">
                {{ $career->perusahaan }}
            </h1>

            {{-- Meta Info --}}
            <div class="flex flex-wrap items-center gap-4 text-gray-500 text-sm">
                <span class="flex items-center gap-2">
                    <i class="fa fa-building"></i> Lowongan Kerja
                </span>
                @if($career->created_at)
                <span class="flex items-center gap-2">
                    <i class="fa fa-calendar"></i> {{ \Carbon\Carbon::parse($career->created_at)->format('d M Y') }}
                </span>
                @endif
            </div>
        </div>
    </section>

    {{-- Company Logo --}}
    @if($career->image)
    <section class="pb-8 bg-white">
        <div class="container mx-auto px-4 max-w-4xl">
            <div class="rounded-2xl overflow-hidden shadow-lg border border-gray-100">
                <img src="{{ asset('upload/' . $career->image) }}" 
                     alt="{{ $career->perusahaan }}"
                     class="w-full h-auto max-h-[600px] object-contain bg-gray-50">
            </div>
        </div>
    </section>
    @endif

    {{-- Content --}}
    <section class="py-8 bg-white">
        <div class="container mx-auto px-4 max-w-4xl">
            <div class="prose prose-lg max-w-none">
                <div class="normal text-gray-700 leading-relaxed">
                    {!! $career->deskripsi !!}
                </div>
            </div>
        </div>
    </section>

    {{-- Footer Actions --}}
    <section class="py-8 bg-gray-50 border-t">
        <div class="container mx-auto px-4 max-w-4xl">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                {{-- Share --}}
                <div class="flex items-center gap-3">
                    <span class="text-gray-600 text-sm">Bagikan:</span>
                    <div class="a2a_kit a2a_kit_size_24 a2a_default_style flex gap-1">
                        <a class="a2a_button_facebook"></a>
                        <a class="a2a_button_whatsapp"></a>
                        <a class="a2a_button_linkedin"></a>
                        <a class="a2a_button_telegram"></a>
                        <a class="a2a_button_copy_link"></a>
                    </div>
                </div>
                
                {{-- Back Button --}}
                <a href="{{ route('land.career') }}" class="inline-flex items-center gap-2 px-5 py-2 border border-primary text-primary rounded-lg hover:bg-primary hover:text-white transition-colors text-sm font-medium">
                    <i class="fa fa-arrow-left"></i> Kembali ke Daftar Karir
                </a>
            </div>
        </div>
    </section>

    <script async src="https://static.addtoany.com/menu/page.js"></script>
@endsection
