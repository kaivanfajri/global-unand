@extends('landing_page.welcome')
@section('title')
    Pimpinan
@endsection
@section('content')
    <div
        class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-80 bg-[url({{ asset('/') }}images/unand7.png)]  object-cover bg-cover bg-center">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-semibold flex items-center justify-center text-hijau-unand">
            Pimpinan</h1>
    </div>
    <section class="container mx-auto my-12">
        <div class="flex flex-col items-center gap-8 w-full">
            @foreach ($dataPrio1 as $d)
                <div class="grid grid-cols-1 place-items-center md:flex gap-4">
                    <img src="{{ asset('/') }}/gambar/pimpinan/{{ $d->thumbnail }}" class="w-36 md:w-48">
                    <div class="flex flex-col gap-2 text-center">
                        <h1 class="text-2xl lg:text-5xl font-bold text-hijau-unand">{{ $d->nama }}
                        </h1>
                        <hr class="w-96 h-1 text-yellow bg-yellow rounded-full" />
                        <p class="text-lg md:text-2xl font-semibold">{{ $d->jabatan }}</p>
                        {{-- <div class="flex items-center gap-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="2rem" height="2rem" viewBox="0 0 24 24">
                            <path fill="currentColor" class="fill-hijau-unand"
                                d="M4 20q-.825 0-1.412-.587T2 18V6q0-.825.588-1.412T4 4h16q.825 0 1.413.588T22 6v12q0 .825-.587 1.413T20 20zm8-7L4 8v10h16V8zm0-2l8-5H4zM4 8V6v12z" />
                        </svg>
                        <span class="text-lg">admin@unand.ac.id</span>
                    </div> --}}
                    </div>
                </div>
            @endforeach
            {{-- <div class="flex gap-4">
                <img src="{{ asset('/') }}/gambar/profil/pimpinan/ek.png" class="w-48">
                <div class="flex flex-col gap-2">
                    <h1 class="text-3xl lg:text-5xl font-bold text-hijau-unand">Prof. Dr. H. Yuliandri, M.Sc.
                    </h1>
                    <hr class="w-96 h-1 text-yellow bg-yellow rounded-full" />
                    <p class="text-2xl font-semibold">Rektor Universitas Andalas</p>
                    <div class="flex items-center gap-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="2rem" height="2rem" viewBox="0 0 24 24">
                            <path fill="currentColor" class="fill-hijau-unand"
                                d="M4 20q-.825 0-1.412-.587T2 18V6q0-.825.588-1.412T4 4h16q.825 0 1.413.588T22 6v12q0 .825-.587 1.413T20 20zm8-7L4 8v10h16V8zm0-2l8-5H4zM4 8V6v12z" />
                        </svg>
                        <span class="text-lg">admin@unand.ac.id</span>
                    </div>
                </div>
            </div>
            <div class="flex gap-4">
                <img src="{{ asset('/') }}/gambar/profil/pimpinan/ek.png" class="w-48">
                <div class="flex flex-col gap-2">
                    <h1 class="text-3xl lg:text-5xl font-bold text-hijau-unand">Prof. Dr. H. Yuliandri, M.Sc.
                    </h1>
                    <hr class="w-96 h-1 text-yellow bg-yellow rounded-full" />
                    <p class="text-2xl font-semibold">Rektor Universitas Andalas</p>
                    <div class="flex items-center gap-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="2rem" height="2rem" viewBox="0 0 24 24">
                            <path fill="currentColor" class="fill-hijau-unand"
                                d="M4 20q-.825 0-1.412-.587T2 18V6q0-.825.588-1.412T4 4h16q.825 0 1.413.588T22 6v12q0 .825-.587 1.413T20 20zm8-7L4 8v10h16V8zm0-2l8-5H4zM4 8V6v12z" />
                        </svg>
                        <span class="text-lg">admin@unand.ac.id</span>
                    </div>
                </div>
            </div>
            <div class="flex gap-4">
                <img src="{{ asset('/') }}/gambar/profil/pimpinan/ek.png" class="w-48">
                <div class="flex flex-col gap-2">
                    <h1 class="text-3xl lg:text-5xl font-bold text-hijau-unand">Prof. Dr. H. Yuliandri, M.Sc.
                    </h1>
                    <hr class="w-96 h-1 text-yellow bg-yellow rounded-full" />
                    <p class="text-2xl font-semibold">Rektor Universitas Andalas</p>
                    <div class="flex items-center gap-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="2rem" height="2rem" viewBox="0 0 24 24">
                            <path fill="currentColor" class="fill-hijau-unand"
                                d="M4 20q-.825 0-1.412-.587T2 18V6q0-.825.588-1.412T4 4h16q.825 0 1.413.588T22 6v12q0 .825-.587 1.413T20 20zm8-7L4 8v10h16V8zm0-2l8-5H4zM4 8V6v12z" />
                        </svg>
                        <span class="text-lg">admin@unand.ac.id</span>
                    </div>
                </div>
            </div> --}}
        </div>
        <div class="flex justify-evenly gap-8">
            @foreach ($dataPrio2 as $d)
                <div class="flex flex-col items-center gap-4">
                    <img src="{{ asset('/') }}/gambar/pimpinan/{{ $d->thumbnail }}" class="w-48">
                    <div class="flex flex-col items-center gap-1">
                        <h1 class="text-lg lg:text-2xl font-bold text-hijau-unand">{{ $d->nama }}
                        </h1>
                        <hr class="w-48 h-1 text-yellow bg-yellow rounded-full" />
                        <p class="text-base">{{ $d->jabatan }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
