@extends('landing_page.welcome')
@section('title')
    Template Kerjasama
@endsection

@section('content')
    <div
        class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-80 bg-[url({{ asset('/') }}images/unand7.png)]  object-cover bg-cover bg-center">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-semibold flex items-center justify-center text-hijau-unand">
            Template Dokumen Kerja Sama</h1>
    </div>
    <section class="container mx-auto my-8 space-y-8 px-4">
        <div class="flex flex-col gap-2 w-fit mx-auto mb-2">
            <h1 class="text-2xl lg:text-3xl font-semibold text-hijau-unand text-center">Template Dokumen Kerjasama
            </h1>
            <hr class="w-full h-2 text-yellow bg-yellow rounded-full" />
        </div>
        <div class="grid grid-cols-1 place-items-center md:flex items-center gap-6 flex-wrap">
            @foreach ($data as $d)
                <div class="flex flex-col items-center gap-4 w-72">
                    <img src="{{ $d->thumbnail }}" alt="{{ $d->title }}" class="w-full h-96 shadow-md rounded-lg">
                    <a href="{{ $d->url }}"
                        class="px-4 py-3 rounded-lg bg-hijau-unand text-white w-fit mx-auto">Download</a>
                    <span class="text-base text-center">{{ $d->title }}</span>
                </div>
            @endforeach
            {{-- <div class="flex flex-col gap-4 w-72">
                <img src="{{ asset('/') }}/gambar/kerjasama/template/template.jpg" alt="MOU"
                    class="shadow-md rounded-lg">
                <a href="#" class="px-4 py-3 rounded-lg bg-hijau-unand text-white w-fit mx-auto">Download</a>
                <span class="text-base text-center">Draft Nota Kesepahaman (non-disclosure clause)</span>
            </div>
            <div class="flex flex-col gap-4 w-72">
                <img src="{{ asset('/') }}/gambar/kerjasama/template/template.jpg" alt="MOU"
                    class="shadow-md rounded-lg">
                <a href="#" class="px-4 py-3 rounded-lg bg-hijau-unand text-white w-fit mx-auto">Download</a>
                <span class="text-base text-center">Draft Perjanjian Kerjasama (PKS) / (MoA)</span>
            </div>
            <div class="flex flex-col gap-4 w-72">
                <img src="{{ asset('/') }}/gambar/kerjasama/template/template.jpg" alt="MOU"
                    class="shadow-md rounded-lg">
                <a href="#" class="px-4 py-3 rounded-lg bg-hijau-unand text-white w-fit mx-auto">Download</a>
                <span class="text-base text-center">Draft Perjanjian Kerjasama Pemagangan</span>
            </div>
            <div class="flex flex-col gap-4 w-72">
                <img src="{{ asset('/') }}/gambar/kerjasama/template/template.jpg" alt="MOU"
                    class="shadow-md rounded-lg">
                <a href="#" class="px-4 py-3 rounded-lg bg-hijau-unand text-white w-fit mx-auto">Download</a>
                <span class="text-base text-center">Draft Implementation Agreement (IA)</span>
            </div>
            <div class="flex flex-col gap-4 w-72">
                <img src="{{ asset('/') }}/gambar/kerjasama/template/template.jpg" alt="MOU"
                    class="shadow-md rounded-lg">
                <a href="#" class="px-4 py-3 rounded-lg bg-hijau-unand text-white w-fit mx-auto">Download</a>
                <span class="text-base text-center">Draft Surat-Surat Kajian</span>
            </div> --}}
        </div>
    </section>
@endsection
