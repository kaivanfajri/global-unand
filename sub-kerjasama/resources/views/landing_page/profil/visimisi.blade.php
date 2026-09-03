@extends('landing_page.welcome')

@section('title')
    Visi Misi
@endsection

@section('content')
    <div
        class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-80 bg-[url({{ asset('/') }}images/unand7.png)]  object-cover bg-cover bg-center">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-semibold flex items-center justify-center text-hijau-unand">
            Visi Misi</h1>
    </div>
    <section class="container mx-auto my-8 md:my-16 space-y-4 md:space-y-8 px-4">
        <div class="flex flex-col gap-4 items-start">
            <div class="flex flex-col gap-2">
                <h2 class="text-yellow text-3xl font-semibold">Visi</h2>
                <svg xmlns="http://www.w3.org/2000/svg" width="120" height="6" viewBox="0 0 166 6" fill="none">
                    <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round" />
                </svg>
            </div>
            <div class="text-medium font-base md:text-xl">
                {!! $data->visi !!}
            </div>
            {{-- <p class="text-medium font-base md:font-xl">Menjadi Badan yang mengelola Kerjasama dan Manajemen Pengembangan
                yang mandiri, inovatif, terkemuka di
                tingkat nasional maupun internasional, unggul dan dinamis dalam penerapan ilmu pengetahuan teknologi dan
                humaniora berdasarkan moral agama. </p> --}}
        </div>
        <div class="flex flex-col gap-4 items-start">
            <div class="flex flex-col gap-2">
                <h2 class="text-yellow text-3xl font-semibold">Misi</h2>
                <svg xmlns="http://www.w3.org/2000/svg" width="120" height="6" viewBox="0 0 166 6" fill="none">
                    <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round" />
                </svg>
            </div>
            <div class="text-medium font-base md:text-xl">
                {!! $data->misi !!}
            </div>
        </div>
    </section>
@endsection
