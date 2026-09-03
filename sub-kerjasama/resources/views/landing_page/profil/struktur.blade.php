@extends('landing_page.welcome')
@section('title')
    Struktur
@endsection

@section('content')
    <div
        class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-80 bg-[url({{ asset('/') }}images/unand7.png)]  object-cover bg-cover bg-center">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-semibold flex items-center justify-center text-hijau-unand">
            Struktur</h1>
    </div>
    <section class="container mx-auto my-8 text-justify">
        <img src="{{ asset('/') }}gambar/struktur/{{ $data->thumbnail }}" alt="Struktur" class="block mx-auto" width="45%">
    </section>

@endsection
