@extends('landing_page.welcome')

@section('title')
Research & Result
@endsection

@section('content')
<main>
    <div class="pb-24">
        <div class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-50 bg-[url({{asset('/')}}images/unand7.png)] object-cover bg-cover bg-center">
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-semibold flex items-center justify-center text-hijau-unand">Current Research Topic</h1>
        </div>

        <div class="my-5 px-8 sm:my-12 xl:my-16 container ">
            <div>
                <h2 class="uppercase text-yellow text-2xl md:text-3xl font-semibold">Our Research Theme</h2>
                <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none">
                    <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round"/>
                </svg>
            </div>
        </div>

        {{-- card --}}
        <div class="container grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7 my-8 px-4 pb-2">
            @foreach($research as $res => $data )
                <a href="{{ route('researches', $data->nama_kategori) }}">
                    <div class="relative max-w-xl mx-auto group overflow-hidden rounded-md">
                        <img class="h-64 w-full object-cover rounded-md transform transition duration-300 ease-in-out group-hover:scale-105" src="{{ asset('/') }}gambar/research/{{$data->gambar}}" alt="Random image">
                        <div class="absolute inset-0 bg-gray-700 opacity-60 rounded-md"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <h2 class="text-white text-center text-3xl font-bold transition-opacity duration-300 group-hover:opacity-0">{{$data->nama_kategori}}</h2>
                            <p class="absolute inset-0 flex items-center justify-center text-white text-center text-xl font-medium opacity-0 transition-opacity duration-300 group-hover:opacity-100">{{$data->deskripsi}}</p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="w-full  mt-40 px-12">
          {{$research->links()}}
        </div>
    </div>
</main>

@endsection
