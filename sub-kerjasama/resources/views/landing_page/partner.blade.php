@extends('landing_page.welcome')

@section('title')
Our Partner
@endsection

@section('content')
 <main>
        <div class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-50 bg-[url({{asset('/')}}images/unand7.png)] object-cover bg-cover bg-center">
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-semibold flex items-center justify-center text-hijau-unand">Our Partner</h1>
        </div>
       

<div class="my-8 sm:my-12 xl:my-24 container flex flex-col gap-8 md:gap-16">
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 sm:gap-6 xl:gap-8 place-content-center place-items-center">
                @foreach($partner as $d => $isi_partner)
                    <div class="flex flex-col shadow-md rounded-lg p-4 gap-4 sm:gap-6 xl:gap-8 items-center justify-between mx-8 md:mx-auto bg-white w-80 h-full">
                        <img src="{{asset('/')}}gambar/partners/{{$isi_partner->thumbnail}}" class="w-52 h-52 sm:w-60 sm:h-60 2xl:w-80 2xl:h-80">
                        <p class="text-darkgreen font-semibold text-xl text-center">{{$isi_partner->title}}</p>
                    </div>
                @endforeach

            </div>
        </div>
    </main>
@endsection
    