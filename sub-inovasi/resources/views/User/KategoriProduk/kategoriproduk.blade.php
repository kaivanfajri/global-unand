@extends('User.Layout.index')
@section('title', 'Produk')
@section('content')
{{-- @dd($detailkategoris) --}}
 <main>
        <div class="container flex flex-col md:flex-row justify-between my-12 md:my-24 gap-10 px-4">
            <div class="flex flex-col w-full md:w-1/4 h-auto gap-8">
                <div class="flex flex-col rounded-2xl shadow-md">
                    <div class="bg-hijau-unand p-5 flex items-center justify-start rounded-tl-2xl rounded-tr-2xl">
                        <h5 class="font-semibold text-2xl text-white">Filter Kategori</h5>
                    </div>
                    <div>
                        @foreach ($kategoriss as $data)
                        <div class="bg-white p-5 flex items-center justify-start">
                            <a href="{{ route('detailkategoris', $data->nama_kategori) }}"><button class="font-medium text-lg text-almost-black">{{ $data->nama_kategori }} <span class="text-gray-500">({{ $data->jumlah_produk }})</span></button></a>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="flex flex-col rounded-2xl shadow-md">
                    <div class="bg-hijau-unand p-5 flex items-center justify-start rounded-tl-2xl rounded-tr-2xl">
                        <h5 class="font-semibold text-2xl text-white">Produk banyak dilihat</h5>
                    </div>
                    <div class="flex flex-col gap-4 p-4">

                        @foreach ($produks as $data)
                        <div class="rounded-xl p-4 bg-white flex flex-col gap-2 shadow-md">
                            <img src="{{ asset('') }}assets/foto/{{ $data->image }}" class="rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" width="88" height="8" viewBox="0 0 166 6" fill="none">
                                <path d="M3 3H83H163" stroke="#D4A72C" stroke-width="6" stroke-linecap="round"/>
                            </svg>
                            <h5 class="font-bold text-xl text-almost-black">{{ $data->nama_produk }}</h5>
                            <div style="margin-bottom: 10px;"><br>
                                <a href="{{ route('detailproduks', $data->slug) }}" class="ring-2 ring-darkgreen rounded-full px-2 py-3 text-darkgreen font-medium text-xl">
                                    Selengkapnya
                                </a>
                            </div>
                        </div>
                        @endforeach

                    </div>
                </div>
            </div>

            <div class="flex flex-col w-full md:w-3/4">
                <div class="bg-hijau-unand px-5 flex items-center justify-between rounded-2xl ">

                    <h5 class="font-semibold text-2xl text-white">{{ $detailnamakategoris->nama_kategori }}</h5>

                    <div class="md:w-[70%]  flex justify-end">
                        <form action="{{ route('searchProduk') }}" method="GET" class="p-5">
                        <input type="text" name="search" placeholder="Search" class="w-[70%] mr-3 -h-5 rounded-lg  border-gray-300" value="{{ request('search') }}">
                        <button type="submit" class="  p-2 bg-hijau-unand text-white rounded-lg border">Cari</button>
                    </form>
                    </div>
                </div>

                @if ($detailkategoris->total() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 md:gap-10 place-content-center place-items-center pt-4 md:pt-9">
                    @foreach ($detailkategoris as $data)
                    <div class="rounded-xl p-4 bg-white flex flex-col gap-5 shadow-md">
                        <img src="{{ asset('') }}assets/foto/{{ $data->image }}" class="rounded-lg w-[350px] h-[300px]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none">
                            <path d="M3 3H83H163" stroke="#D4A72C" stroke-width="6" stroke-linecap="round"/>
                        </svg>
                        <h5 class="font-bold text-xl text-almost-black">{{ $data->nama_produk }}</h5>
                        <div class="mb-[10px]"><br>
                            <a href="{{ route('detailproduks', $data->slug) }}" class="ring-2 ring-darkgreen rounded-full px-2 py-3 text-darkgreen font-medium text-xl">
                                Selengkapnya
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="mx-10 mt-16 mb-5">
                    {{$detailkategoris->links()}}
                </div>
                @else
                    <div class=" flex justify-center items-center mt-16 mx-auto">
                        <p class="text-red-400 font-semibold text-lg w-full">Data Produk Tidak Ditemukan</p>
                    </div>
                @endif
            </div>
            {{-- <div class="flex flex-col w-full md:w-3/4">
                <div class="bg-hijau-unand p-5 flex items-center justify-start rounded-2xl">
                     <h5 class="font-semibold text-2xl text-white">{{ $detailnamakategoris->nama_kategori }}</h5>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 md:gap-10 place-content-center place-items-center pt-4 md:pt-9">
                    @foreach ($detailkategoris as $data)
                    <div class="rounded-xl p-4 bg-white flex flex-col gap-5 shadow-md">
                        <img src="{{ asset('') }}assets/foto/{{ $data->image }}" class="rounded-lg w-[350px] h-[300px]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none">
                            <path d="M3 3H83H163" stroke="#D4A72C" stroke-width="6" stroke-linecap="round"/>
                        </svg>
                        <h5 class="font-bold text-xl text-almost-black">{{ $data->nama_produk }}</h5>
                        <div class="mb-[10px]"><br>
                            <a href="{{ route('detailproduks', $data->slug) }}" class="ring-2 ring-darkgreen rounded-full px-2 py-3 text-darkgreen font-medium text-xl">
                                Selengkapnya
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="mx-10 mt-16 mb-5">

                    {{$detailkategoris->links()}}
                </div>
            </div> --}}
        </div>
    </main>

@endsection
