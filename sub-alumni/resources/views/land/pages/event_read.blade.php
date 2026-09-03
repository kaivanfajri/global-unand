@extends('land.layout')
@section('content')
    {{-- Simple Header --}}
    <section class="pt-32 pb-8 bg-white">
        <div class="container mx-auto px-4 max-w-4xl">
            {{-- Breadcrumb --}}
            <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
                <a href="{{ route('land.home') }}" class="hover:text-primary">Home</a>
                <i class="fa fa-chevron-right text-xs"></i>
                <a href="{{ route('land.event') }}" class="hover:text-primary">Event</a>
                <i class="fa fa-chevron-right text-xs"></i>
                <span class="text-primary">Detail</span>
            </div>

            {{-- Title --}}
            <h1 class="text-3xl md:text-4xl font-bold text-primary mb-4 leading-tight">
                {{ $event->judul }}
            </h1>

            {{-- Meta Info --}}
            <div class="flex flex-wrap items-center gap-4 text-gray-500 text-sm mb-6">
                <span class="flex items-center gap-2">
                    <i class="fa fa-user-circle"></i> {{ $event->pelaksana }}
                </span>
                <span class="flex items-center gap-2">
                    <i class="fa fa-calendar"></i> {{ \Carbon\Carbon::parse($event->tanggal_dilaksanakan)->format('d M Y, H:i') }}
                </span>
                <span class="flex items-center gap-2">
                    <i class="fa fa-eye"></i> {{ $event->dilihat }} views
                </span>
            </div>

            {{-- Countdown Box --}}
            @php
                $isPast = \Carbon\Carbon::parse($event->tanggal_dilaksanakan)->isPast();
            @endphp
            <div class="inline-flex items-center gap-3 px-4 py-2 bg-gray-100 rounded-lg">
                <i class="fa fa-clock-o text-teal"></i>
                @if($isPast)
                    <span class="text-gray-600 font-medium">Event telah selesai</span>
                @else
                    <span class="text-gray-600">Countdown:</span>
                    <span id="countdown" class="font-bold text-primary font-mono">00:00:00:00</span>
                @endif
            </div>
        </div>
    </section>

    {{-- Featured Image --}}
    <section class="pb-8 bg-white">
        <div class="container mx-auto px-4 max-w-4xl">
            <div class="rounded-2xl overflow-hidden shadow-lg">
                <img src="{{ asset('upload/' . $event->thumbnail) }}" 
                     alt="{{ $event->judul }}"
                     class="w-full h-auto max-h-[500px] object-cover">
            </div>
        </div>
    </section>

    {{-- Content --}}
    <section class="py-8 bg-white">
        <div class="container mx-auto px-4 max-w-4xl">
            <div class="prose prose-lg max-w-none">
                <div class="normal text-gray-700 leading-relaxed">
                    {!! $event->konten !!}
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
                        <a class="a2a_button_telegram"></a>
                        <a class="a2a_button_copy_link"></a>
                    </div>
                </div>
                
                {{-- Back Button --}}
                <a href="{{ route('land.event') }}" class="inline-flex items-center gap-2 px-5 py-2 border border-primary text-primary rounded-lg hover:bg-primary hover:text-white transition-colors text-sm font-medium">
                    <i class="fa fa-arrow-left"></i> Kembali ke Daftar Event
                </a>
            </div>
        </div>
    </section>

    <script async src="https://static.addtoany.com/menu/page.js"></script>
    
    @if(!$isPast)
    <script>
        var countDownDate = new Date("{{ $event->tanggal_dilaksanakan }}").getTime();
        var x = setInterval(function() {
            var now = new Date().getTime();
            var distance = countDownDate - now;

            if (distance < 0) {
                clearInterval(x);
                document.getElementById("countdown").innerHTML = "SELESAI";
                return;
            }

            var days = Math.floor(distance / (1000 * 60 * 60 * 24)).toString().padStart(2, '0');
            var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)).toString().padStart(2, '0');
            var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60)).toString().padStart(2, '0');
            var seconds = Math.floor((distance % (1000 * 60)) / 1000).toString().padStart(2, '0');

            document.getElementById("countdown").innerHTML = days + ":" + hours + ":" + minutes + ":" + seconds;
        }, 1000);
    </script>
    @endif
@endsection
