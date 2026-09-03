@extends('landing_page.welcome')

@section('title')
    Tentang Kami
@endsection

@section('content')
    <div
        class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-80 bg-[url({{ asset('/') }}images/unand7.png)]  object-cover bg-cover bg-center">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-semibold flex items-center justify-center text-hijau-unand">
            Tentang Kami</h1>
    </div>
    <section class="container mx-auto my-8 px-4">
        <div class="grid grid-cols-1 md:flex justify-between gap-8">
            <img src="{{ asset('/') }}images/unand2.png" class="w-full md:w-1/2 rounded-xl">
            <div class="w-full md:w-1/2 flex flex-col gap-4">
                <div class="flex flex-col gap-2 w-full mb-2">
                    <h1 class="text-2xl lg:text-3xl font-semibold text-hijau-unand">
						Subdirektorat Kerja Sama Universitas Andalas
                    </h1>
                    <hr class="w-96 h-1 md:h-2 text-yellow bg-yellow rounded-full" />
                </div>
                <p class="text-lg md:text-xl">{{ $data->bksdm }}</p>
            </div>
        </div>
    </section>
    <section class="container mx-auto my-8 space-y-8 px-4">
        <div class="flex flex-col gap-2 w-fit mx-auto mb-2">
            <h1 class="text-2xl lg:text-3xl font-semibold text-hijau-unand text-center">SK Rektor
            </h1>
            <hr class="w-full h-2 text-yellow bg-yellow rounded-full" />
        </div>
        <p class="text-lg md:text-xl">{{ $data->skrektor }}</p>
    </section>
    <section class="container mx-auto my-8 space-y-8 px-4">
        <div class="flex flex-col gap-2 w-fit mx-auto mb-2">
            <h1 class="text-2xl lg:text-3xl font-semibold text-hijau-unand text-center">Tujuan
            </h1>
            <hr class="w-full h-2 text-yellow bg-yellow rounded-full" />
        </div>
        <div class="text-lg md:text-xl">
            {!! $data->tujuan !!}
        </div>
    </section>
@endsection
