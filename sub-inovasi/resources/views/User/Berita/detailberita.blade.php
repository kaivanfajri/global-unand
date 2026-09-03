@extends('User.Layout.index')
@section('title', 'Detail Berita')
@section('content')
<style>
    ::-webkit-scrollbar {
        width: 10px;
        height: 4px;
        display: block;
    }

    ::-webkit-scrollbar:hover {
        display: block;
    }

    ::-webkit-scrollbar-track {
        background: transparent;
    }
    ::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 8px;
    }
    ::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
</style>
    
<main>
        <div class="container my-28 flex flex-col md:flex-row justify-between gap-8 px-4">
            <div class="flex flex-col rounded-3xl shadow-lg w-full md:w-3/4">
                <div class="flex items-start justify-center flex-col gap-4 p-4">
                    <div class="flex items-start py-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none" class="">
                            <path d="M3 3H83H163" stroke="#D4A72C" stroke-width="6" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h1 class="font-medium text-4xl text-almost-black">{{ ucwords(strtolower($beritas->title)) }}</h1>
                    <h5 class="font-normal text-base text-gray-500">{{ date('d F Y', strtotime( $beritas->tglberita )) }}</h5>
                </div>
                <div class="flex flex-col gap-8 p-4 w-full">
                    <img src="{{ asset('') }}assets/foto/{{ $beritas->thumbnail }}" class="w-full">
                    <p class="font-medium text-lg text-almost-black">{!! $beritas->konten !!}</p>
					@if ($beritas->video == NULL)
                    @else
                    <h5 class="font-bold text-base text-black-500">Video Berita</h5>
                    <iframe style="width: 100%; height:400px;" src="{{ $beritas->video }}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                    @endif
                </div>
            </div>
            <div class="flex flex-col rounded-3xl shadow-lg w-full md:w-1/4 gap-4 p-4 pt-8">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none">
                        <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round"/>
                    </svg>
                   <h2 class="uppercase py-4 text-yellow text-3xl font-semibold">Berita Lainnya</h2>
                </div>
                <div class="flex flex-col gap-4">
                    @foreach ($beritaviews as $data)
                    <div class="flex flex-col gap-2">
                        <img src="{{ asset('') }}assets/foto/{{ $data->thumbnail }}" class="rounded w-full h-36 object-cover bg-cover bg-center">
                        <div class="flex flex-col gap-1">
                            <a href="{{ route('detailberitas', $data->slug) }}"><h5 class="font-medium text-lg">{{ ucwords(strtolower($data->title)) }}</h5></a>
							<p class="text-sm">{{ date('d F Y', strtotime( $data->tglberita )) }}</p>                            
							<p class="font-normal text-sm">{!! substr($data->konten,0,160) !!}...</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </main>

@endsection
