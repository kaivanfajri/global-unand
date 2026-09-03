@extends('landing_page.welcome')
@section('title')
    Kerja Sama
@endsection

@section('content')
    <div
        class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-80 bg-[url({{ asset('/') }}images/unand7.png)]  object-cover bg-cover bg-center">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-semibold flex items-center justify-center text-hijau-unand">
            Kerja Sama</h1>
    </div>
    <section class="container mx-auto my-16 px-4">
        <div class="grid grid-cols-1 md:flex justify-between gap-8">
            <img src="{{ asset('/') }}images/unand2.png" class="w-full md:w-1/2 rounded-xl">
            <div class="w-full md:w-1/2 flex flex-col gap-4">
                <div class="flex flex-col gap-2 w-full mb-2">
                    <h1 class="text-2xl lg:text-3xl font-semibold text-hijau-unand">Kerja Sama Dalam Negeri
                    </h1>
                    <hr class="w-96 h-2 text-yellow bg-yellow rounded-full" />
                </div>
                <p class="text-lg md:text-xl">{{ $data->deskripsi }}
                </p>
            </div>
        </div>
    </section>
    <section class="container mx-auto my-16 grid grid-cols-1 md:flex justify-center gap-8 px-4">
        <div class="flex flex-col items-center gap-4 text-center rounded-xl shadow-md p-4">
            <div class="flex flex-col items-center gap-2 w-full mb-2">
                <h1 class="text-xl lg:text-2xl font-semibold text-hijau-unand">Mekanisme Pengajuan Kerja Sama</h1>
                <hr class="w-96 h-2 text-yellow bg-yellow rounded-full" />
            </div>
            <p class="text-base text-center">Para calon mitra dapat mengajukan usulan draft MoU maupun MoA melalui kami
                dengan
                mekanisme
                yang dibuat oleh BKMP.
            </p>
            <a href="{{ route('mekanisme') }}" class="px-4 py-3 bg-hijau-unand text-white rounded-lg w-fit">Selengkapnya</a>
        </div>
        <div class="flex flex-col items-center gap-4 text-center rounded-xl shadow-md p-4">
            <div class="flex flex-col items-center gap-2 w-full mb-2">
                <h1 class="text-xl lg:text-2xl font-semibold text-hijau-unand">Template Pengajuan Kerja Sama</h1>
                <hr class="w-96 h-2 text-yellow bg-yellow rounded-full" />
            </div>
            <p class="text-base text-center">Mitra dapat mendownload template-template dokumen dalam pengajuan kerja sama
                yang telah disediakan BKMP.
            </p>
            <a href="{{ route('template') }}" class="px-4 py-3 bg-hijau-unand text-white rounded-lg w-fit">Selengkapnya</a>
        </div>
    </section>
@endsection
