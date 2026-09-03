@extends('user.layout.index')
@section('title','Detail Berita')
@section('content')
<main>
    <div class="container my-28 flex flex-col md:flex-row justify-between gap-8 px-4">
        <div class="flex flex-col rounded-3xl shadow-lg w-full md:w-full">
            <div class="flex items-start justify-center flex-col gap-4 p-4">
                <div class="flex items-start py-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none" class="">
                        <path d="M3 3H83H163" stroke="#D4A72C" stroke-width="6" stroke-linecap="round"/>
                    </svg>
                </div>
                <h1 class="font-medium text-4xl text-almost-black">{{ $news->title }}</h1>
                <h5 class="font-normal text-base text-gray-500">Padang, {{ date('d F Y ', strtotime($news->tanggal)) }}</h5>
            </div>
            <div class="flex flex-col gap-8 p-4 w-full">
        <img src="{{url('thumbnail/',$news->thumbnail) }}" class="w-full">
                <p class="font-medium text-lg text-almost-black">{!! $news->kontent !!}</p>
                <iframe class="-mt-10" width="100%" height="350" src="{{ $news->link }}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
            </div>
        </div>
        
    </div>
</main>
@endsection
