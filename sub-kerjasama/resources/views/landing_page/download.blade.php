@extends('landing_page.welcome')

@section('title')
    Downloads
@endsection

@section('content')
    <main>
        <div
            class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-50 bg-[url({{ asset('/') }}images/unand7.png)] object-cover bg-cover bg-center">
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-semibold flex items-center justify-center text-hijau-unand">
                Downloads</h1>
        </div>
        <div>
            <div class="rounded-3xl mx-4 xl:mx-auto p-4 lg:p-10 my-10 xl:container bg-white shadow-md">
                <ul class="flex flex-col gap-4 text-base xl:text-xl">
                    @foreach ($download as $d => $isi_download)
                        <li><a href="{{ $isi_download->url }}">{{ $isi_download->title }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </main>
@endsection
