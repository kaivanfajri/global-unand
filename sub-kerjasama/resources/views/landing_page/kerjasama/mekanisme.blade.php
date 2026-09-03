@extends('landing_page.welcome')
@section('title')
    Mekanisme Pengajuan Kerjasama
@endsection

@section('content')
    <div
        class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-80 bg-[url({{ asset('/') }}images/unand7.png)]  object-cover bg-cover bg-center">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-semibold flex items-center justify-center text-hijau-unand">
            Mekanisme Pengajuan Kerja Sama</h1>
    </div>
    <section class="container mx-auto my-8 space-y-8 px-4">
        <div class="flex flex-col gap-2 w-fit mx-auto mb-2">
            <h1 class="text-2xl lg:text-3xl font-semibold text-hijau-unand text-center">Mekanisme Pengajuan
            </h1>
            <hr class="w-full h-2 text-yellow bg-yellow rounded-full" />
        </div>
        <p class="text-lg md:text-xl">{{ $data->pengajuan }}</p>
    </section>
    <section class="container mx-auto my-8 space-y-8 text-xl px-8">
        <div class="flex flex-col gap-2 w-fit mx-auto mb-2">
            <h1 class="text-2xl lg:text-3xl font-semibold text-hijau-unand text-center">Memorandum of Understanding (MoU)/
                Nota Kesepahaman
            </h1>
            <hr class="w-full h-2 text-yellow bg-yellow rounded-full" />
        </div>
        <div class="text-lg md:text-xl">
            {!! $data->mou !!}
        </div>
    </section>
    <section class="container mx-auto my-8 space-y-8 text-xl px-8">
        <div class="flex flex-col gap-2 w-fit mx-auto mb-2">
            <h1 class="text-2xl lg:text-3xl font-semibold text-hijau-unand text-center">Memorandum of Agreement (MoA/
                Perjanjian Kerja Sama) dan IA
            </h1>
            <hr class="w-full h-2 text-yellow bg-yellow rounded-full" />
        </div>
        <div class="text-lg md:text-xl">
            {!! $data->moa !!}
        </div>
    </section>
@endsection
