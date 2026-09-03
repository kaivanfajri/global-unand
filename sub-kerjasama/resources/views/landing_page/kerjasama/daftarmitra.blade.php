@extends('landing_page.welcome')

@section('title')
    Daftar Mitra
@endsection


@section('content')
    <div
        class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-80 bg-[url({{ asset('/') }}images/unand7.png)]  object-cover bg-cover bg-center">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-semibold flex items-center justify-center text-hijau-unand">
            Daftar Mitra</h1>
    </div>
{{-- @dd($mitra_dn) --}}
    <div class="bg-hijau-unand text-end w-full py-5 px-8">

        <form method="GET" action="{{ route('searchMitra') }}" class="">
            <input type="text" name="query" placeholder="Cari Mitra..."
            class="px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-500"
            value="{{ request('query') }}">
            <button type="submit" class="  p-2 bg-hijau-unand text-white rounded-lg border">Cari</button>
        </form>
    </div>

    @if(request('query'))
        {{-- Tampilan Setelah Pencarian --}}
        @if($data->isEmpty())
            <div class="text-center text-red-500 text-xl font-semibold py-64">
                Data mitra tidak ada.
            </div>
        @else
        <div class="container mx-auto my-8 space-y-8 md:space-y-12 px-4">
            <div class="flex flex-col gap-4">
                <div class="flex flex-col items-center gap-2">
                    <h2 class="text-yellow text-3xl font-semibold text-center ">Hasil Pencarian </h2>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-full" height="6" viewBox="0 0 166 6" fill="none">
                        <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round" />
                    </svg>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 mt-11 gap-6">
                    @foreach ($data as $mitra)
                    <div class="flex flex-col items-center justify-center gap-4">
                        <img src="{{ asset('/') }}gambar/mitra/logo/{{ $mitra->logo }}" class="drop-shadow-md w-36">
                        <p class="text-center text-hijau-unand text-lg font-semibold">{{ $mitra->nama }}</p>
                    </div>

                    @endforeach
                </div>
            </div>
        </div>
        @endif
    @else
        {{-- Tampilan Sebelum Pencarian --}}
        <div class="container mx-auto my-8 mt-24 space-y-8 md:space-y-12 px-4">
            <div class="flex flex-col gap-4">
                <div class="flex flex-col items-center gap-2">
                    <h2 class="text-yellow text-3xl font-semibold text-center">Mitra Berdasarkan Klasifikasi Luar Negeri</h2>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-full" height="6" viewBox="0 0 166 6" fill="none">
                        <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round" />
                    </svg>
                </div>
                <div class="flex flex-wrap justify-center items-center gap-6">
                    @foreach ($mitra_ln as $mitra)
                        <div class="flex flex-col gap-4">
                            <img src="{{ asset('/') }}gambar/mitra/logo/{{ $mitra->logo }}" class="drop-shadow-md w-36">
                            <p class="hidden">{{ $mitra->nama }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex flex-col gap-4">
                <div class="flex flex-col items-center gap-2">
                    <h2 class="text-yellow text-3xl font-semibold text-center">Mitra Berdasarkan Klasifikasi Dalam Negeri</h2>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-full" height="6" viewBox="0 0 166 6" fill="none">
                        <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round" />
                    </svg>
                </div>
                <div class="flex flex-wrap justify-center items-center gap-6">
                    @foreach ($mitra_dn as $mitra)
                        <div class="flex flex-col gap-4">
                            <img src="{{ asset('/') }}gambar/mitra/logo/{{ $mitra->logo }}" class="drop-shadow-md w-36">
                            <p class="hidden">{{ $mitra->nama }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            @foreach ($data as $kriteria => $mitras)
                <div class="flex flex-col gap-4">
                    <div class="flex flex-col items-center gap-2">
                        <h2 class="text-yellow text-3xl font-semibold text-center">Mitra Berdasarkan Klasifikasi
                            {{ $kriteria }}</h2>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-full" height="6" viewBox="0 0 166 6" fill="none">
                            <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round" />
                        </svg>
                    </div>
                    <div class="flex flex-wrap justify-center items-center gap-6">
                        @foreach ($mitras as $mitra)
                            <div class="flex flex-col gap-4">
                                <img src="{{ asset('/') }}gambar/mitra/logo/{{ $mitra->logo }}" class="drop-shadow-md w-36">
                                <p class="hidden">{{ $mitra->nama }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif


    {{-- <div class="flex flex-col gap-4">
        <div class="flex flex-col items-center gap-2">
            <h2 class="text-yellow text-3xl font-semibold">Mitra Berdasarkan Klasifikasi B</h2>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-full" height="6" viewBox="0 0 166 6" fill="none">
                <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round" />
            </svg>
        </div>
        <div class="flex flex-wrap justify-center items-center gap-6">
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/0.png" class="drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/1.png" class=" drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/2.png" class=" drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/3.png" class=" drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/4.png" class=" drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/5.png" class=" drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/6.png" class=" drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/7.png" class=" drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/1.png" class=" drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/2.png" class=" drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/3.png" class=" drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/4.png" class=" drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/5.png" class=" drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/6.png" class=" drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/7.png" class=" drop-shadow-md w-36">
            </div>
        </div>
    </div>
    <div class="flex flex-col gap-4">
        <div class="flex flex-col items-center gap-2">
            <h2 class="text-yellow text-3xl font-semibold">Mitra Berdasarkan Klasifikasi C</h2>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-full" height="6" viewBox="0 0 166 6" fill="none">
                <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round" />
            </svg>
        </div>
        <div class="flex flex-wrap justify-center items-center gap-6">
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/0.png" class="drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/1.png" class=" drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/2.png" class=" drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/3.png" class=" drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/4.png" class=" drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/5.png" class=" drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/6.png" class=" drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/7.png" class=" drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/1.png" class=" drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/2.png" class=" drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/3.png" class=" drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/4.png" class=" drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/5.png" class=" drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/6.png" class=" drop-shadow-md w-36">
            </div>
            <div class="flex flex-col gap-4">
                <img src="public/assets/img/logo/7.png" class=" drop-shadow-md w-36">
            </div>
        </div>
    </div> --}}
    </div>
@endsection
