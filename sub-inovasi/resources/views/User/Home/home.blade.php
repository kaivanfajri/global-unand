@extends('User.Layout.index')
@section('title', 'Home')
@section('content')

    <main>
        <div class="bg-[url({{ asset('/images/bg-home.png') }})] h-[768px] object-cover bg-cover bg-center flex">
            <div class="flex items-start justify-center container flex-col gap-4 md:gap-8 px-4">
                <div class="flex items-start">
                    <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none">
                        <path d="M3 3H83H163" stroke="#D4A72C" stroke-width="6" stroke-linecap="round" />
                    </svg>
                </div>
                <h1 class="font-medium text-4xl md:text-5xl lg:text-5xl text-white">Kami mendorong terjadinya <br> <span
                        class="font-bold">Inovasi</span></h1>
                <button
                    class="ring-2 ring-yellow rounded-full px-4 py-2 md:px-8 md:py-4 text-yellow font-medium text-base md:text-xl my-2 md:my-4">
                    Hubungi Kami
                </button>
            </div>
        </div>
        <div class="container my-16 flex flex-col gap-3 md:gap-6 px-4 md:px-0">
            <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none">
                <path d="M3 3H83H163" stroke="#06A192" stroke-width="6" stroke-linecap="round" />
            </svg>
            <h1 class="text-orange uppercase text-3xl font-semibold">Tugas dan Fungsi</h1>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-6 pt-4 md:pt-8">
                @foreach ($masadepans as $data)
                    <div class="flex flex-col text-white bg-orange rounded-2xl gap-8 group relative overflow-hidden p-8">
                        <img src="{{ asset('') }}/assets/foto/{{ $data->image }}"
                            class="scale-150 h-full rounded-full absolute z-0 inset-0 transform transition-transform translate-x-3/4 group-hover:translate-x-0 group-hover:duration-300">
                        <div class="z-10">
                            <div class="flex flex-col gap-4 pb-12">
                                {{-- <h3 class="font-semibold text-xl">{{ $data->title }}</h3> --}}
                                <p class="font-normal text-[15px] mt-[50px]">{{ $data->konten }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="bg-[url({{ asset('/images/unand3.png') }})] bg-white object-cover bg-cover bg-center py-8">
            <div class="container flex flex-col gap-4 md:gap-6 px-4 md:px-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none">
                    <path d="M3 3H83H163" stroke="#06A192" stroke-width="6" stroke-linecap="round" />
                </svg>
                <h1 class="text-yellow uppercase text-3xl font-semibold">Keahlian Mendalam</h1>
                <div
                    class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-6 xl:gap-0 place-content-center place-items-center">

                    @foreach ($keahlians as $data)
                        <div
                            class="flex flex-col shadow-md rounded-lg p-4 gap-1 items-center justify-between bg-almost-white w-64 h-auto">
                            <img src="{{ asset('assets/foto') . "/" . $data->foto_keahlian }}" class="w-40 h-40">
                            <h1 class="text-orange text-7xl font-bold">{{ $data->number_keahlian }}</h1>
                            <p class="text-almost-black font-semibold text-xl text-center">{{ $data->nama_keahlian }}</p>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>


        <div>{{-- <div> for bg later --}}
            <div class="container my-32 flex flex-col gap-4 px-4 md:px-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none">
                    <path d="M3 3H83H163" stroke="#06A192" stroke-width="6" stroke-linecap="round" />
                </svg>
                <h1 class="text-yellow uppercase text-3xl font-semibold">Produk</h1>
                <div
                    class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-10 place-content-center place-items-center pt-9">
                    @foreach ($produks as $data)
                        <div class="rounded-xl p-4 bg-white flex flex-col gap-5 shadow-md h-full justify-between">
                            <img src="{{ asset('assets/foto/') . "/" . $data->image }}"
                                class="rounded-lg w-[350px] h-[300px] ">
                            <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6"
                                fill="none">
                                <path d="M3 3H83H163" stroke="#D4A72C" stroke-width="6" stroke-linecap="round" />
                            </svg>
                            <h5 class="font-bold text-xl text-almost-black">{{ $data->nama_produk }}</h5>
                            <div class="mb-[10px]"><br>
                                <a href="{{ route('detailproduks', $data->slug) }}"
                                    class="ring-2 ring-darkgreen rounded-full px-2 py-3 text-darkgreen font-medium text-xl">
                                    Selengkapnya
                                </a>
                            </div>
                        </div>
                    @endforeach

                </div>
                <div class="flex items-end justify-end">
                    <a href="{{ route('produks') }}"
                        class="bg-[#F8C910] rounded-full px-5 py-5 text-white font-medium text-xl my-4">
                        Lihat Semua Produk
                    </a>
                </div>
            </div>
        </div>
        <div class="rounded-3xl mx-4 xl:mx-auto p-4 lg:p-10 my-10 xl:container bg-white">
            <div class="flex flex-col xl:flex-row justify-between gap-8">
                <div class="flex flex-col gap-8 xl:w-3/5">
                    <div class="flex flex-col gap-2">
                        <h2 class="uppercase text-yellow text-3xl font-semibold">Berita Terkini</h2>
                        <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6"
                            fill="none">
                            <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round" />
                        </svg>
                    </div>
                    <div class="w-full">
                        <div class="grid grid-cols-2 grid-rows-2 gap-8">
                            @foreach ($beritapaginate as $data)
                                <div>
                                    <img src="{{ "/thumbnail/" . $data->thumbnail }}" alt=""
                                        class="pb-2 aspect-video object-cover bg-cover bg-center">
                                    <div class="h-20 overflow-hidden mb-2">
                                        <a href="{{ "/berita/" .$data->slug }}">
                                            <h5 class="font-semibold text-lg pb-1">
                                                {{ ucwords(strtolower($data->title)) }}</h5>
                                        </a>
                                        <p class="text-xs md:text-sm text-[#008b4b] font-bold">
                                            {{ date('d F Y', strtotime($data->tanggal)) }}</p>
                                    </div>
                                    <p class="text-sm">
                                        {{ $data->kontent }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="w-full text-base h-10">
                        {{-- {{ $beritapaginate->links() }} --}}
                    </div>
                </div>
                <div class="flex flex-col gap-8 xl:w-2/5">
                    <div class="flex flex-col gap-2">
                        <h2 class="uppercase text-yellow text-3xl font-semibold">Berita Populer</h2>
                        <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6"
                            fill="none">
                            <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round" />
                        </svg>
                    </div>
                    <div class="flex flex-col gap-4">
                        @foreach ($beritaviews as $data)
                            <div class="flex flex-row gap-4">
                                <img src="{{ "/thumbnail/" . $data->thumbnail }}"
                                    class="aspect-video rounded w-full md:w-40 h-24 object-cover bg-cover bg-center">
                                <div class="flex flex-col gap-1">
                                    <a href="{{ "/berita/" .$data->slug }}">
                                        <h5 class="font-semibold text-base">{{ ucwords(strtolower($data->title)) }}</h5>
                                    </a>
                                    <p class="text-xs">{{ date('d F Y', strtotime($data->tanggal)) }}</p>
                                    {{-- <p class="font-normal text-xs">{!! substr($data->konten,0,160) !!}...</p> --}}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-[url({{ asset('') }}images/bg-unand4.png)] bg-white object-cover bg-cover bg-center py-24">
            <div class="container flex-col flex gap-3 md:gap-6 px-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6"
                    fill="none">
                    <path d="M3 3H83H163" stroke="#06A192" stroke-width="6" stroke-linecap="round" />
                </svg>
                <h1 class="text-yellow uppercase text-3xl md:text-3xl font-semibold">{{ $client_content->title }}
                </h1>
                <p class="text-almost-black font-normal text-[18px]">{{ $client_content->deskripsi }}</p>
                <div class="flex flex-col md:flex-row items-center justify-between pt-6 md:pt-12 w-full gap-5">
                    @foreach ($clients as $data)
                        <a href="{{ $data->url }}" target="_blank"><img
                                src="{{ asset('assets/foto/') . "/" . $data->logo }}" class="w-auto h-[80px]"></a>
                    @endforeach
                </div>
            </div>
        </div>
    </main>

@endsection
