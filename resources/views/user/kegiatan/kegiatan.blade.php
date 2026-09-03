@extends('user.layout.index')
@section('title', 'Kegiatan')
@section('content')

<main>
    <div class="bg-[url({{'/images/unand2.png'}})] sm:bg-white object-cover bg-cover bg-center">
        <div class="py-8 sm:py-12 flex flex-col gap-8 md:gap-16">
            <div class="container flex flex-col gap-8 md:gap-16">
                <h1 class="font-semibold text-2xl sm:text-4xl xl:text-5xl text-hijau-unand flex items-center justify-center gap-2 my-36">Kegiatan</h1>
            </div>
        </div>
    </div>
	@foreach ($kegiatanupcoming as $data)
	@if ($data->tanggal > now())
	<div class="bg-green-950">
        <div class="sm:flex sm:grid-cols-2 gap-5 py-8 px-4 sm:px-14">
          <div class="w-full sm:w-3/4 p-4 text-white text-xs">
         
            <h1 class="mb-4 text-xl font-bold text-white">Upcoming Event</h1>
            <h1 class="text-5xl mb-2 font-bold text-white" id="countdownPlaceholder">{{ $data->tanggal }}</h1>
            <p class="text-xs font-semibold text-slate-300 mb-8">{{ date('d F Y', strtotime($data->tanggal)) }}</p>
            <h1 class="text-xl font-semibold text-yellow">{{ $data->judul }}</h1>
            <p class="mt-2 mb-4 text-xs text-white"> {!! \Illuminate\Support\Str::limit($data->konten, 150, '...') !!}</p>
            <div class="mt-8"><a class="mt-4 rounded bg-white px-4 py-2 text-xs font-bold text-green-950 hover:bg-slate-100" href="{{ route('detailkegiatan',$data->id) }}">View Event</a></div>
          </div>
          <div class="w-full sm:w-1/3 p-4">
            <img src="{{ url('thumbnail/'.$data->thumbnail) }}" alt="" class="pb-2 w-full">
        </div>
        </div>
    </div>
	@else 
    @endif
    @endforeach

    <div class="rounded-3xl mx-4 xl:mx-auto p-4 lg:p-10 my-10 xl:container bg-white shadow-md">
        <div class="flex flex-col md:flex-row justify-between gap-8">
            <div class="flex flex-col gap-8 w-full md:w-3/5">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none">
                        <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round"/>
                    </svg>
                   <h2 class="uppercase py-4 text-yellow text-3xl font-semibold">Kegiatan Terkini</h2>
                </div>
                <div>
                    <div data-carousel="slide" class="relative w-full">
                        <div class="relative h-[900px] my-4 overflow-hidden">
                            <div class="hidden duration-300 ease-in-out" data-carousel-item>
                                <div class="grid grid-cols-2 grid-rows-2 gap-8">
                                    @foreach ($kegiatan1 as $data )
                                    <div>
                                        <img src="{{ url('thumbnail/'.$data->thumbnail) }}" alt="" class="pb-2 w-[441.2px] h-[253.467px]">
                                       <a href="{{ route('detailkegiatan',$data->id) }}"> <h5 class="text-lg pb-1 font-semibold ">{{ $data->judul }}</h5></a>
                                       <p class="text-sm">{{ date('d F Y', strtotime($data->tanggal)) }}</p>
                                       <p class="text-xs">
                                            {!! \Illuminate\Support\Str::limit($data->konten, 150, '...') !!}
                                        </p>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="hidden duration-300 ease-in-out" data-carousel-item>
                                <div class="grid grid-cols-2 grid-rows-2 gap-8">
                                    @foreach ($kegiatan2 as $data )
                                    <div>
                                        <img src="{{ url('thumbnail/'.$data->thumbnail) }}" alt="" class="pb-2 w-[441.2px] h-[253.467px]">
                                        <a href="{{ route('detailkegiatan',$data->id) }}"> <h5 class="text-lg pb-1 font-semibold ">{{ $data->judul }}</h5></a>
                                       <p class="text-sm">{{ date('d F Y', strtotime($data->tanggal)) }}</p>
                                        <p class="text-sm">{!! \Illuminate\Support\Str::limit($data->konten, 150, ' ...') !!}
                                        </p>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="absolute z-30 flex space-x-3 -translate-x-1/2 bottom-5 left-1/2">
                            <button type="button" class="w-3 h-3 rounded-full" aria-current="true" aria-label="Slide 1" data-carousel-slide-to="0"></button>
                            <button type="button" class="w-3 h-3 rounded-full" aria-current="false" aria-label="Slide 2" data-carousel-slide-to="1"></button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex flex-col gap-8 w-full md:w-2/5">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none">
                        <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round"/>
                    </svg>
                   <h2 class="uppercase py-4 text-yellow text-3xl font-semibold">Kegiatan Populer</h2>
                </div>
                <div class="flex flex-col gap-4">
                    @foreach ($kegiatanpopuler as $data )
                    <div class="flex flex-col md:flex-row gap-4">
                        <img src="{{ url('thumbnail/'.$data->thumbnail)}}" class="rounded object-cover bg-cover bg-center w-[160px] h-[110px]">
                        <div class="flex flex-col">
                            <a href="{{ route('detailkegiatan',$data->id) }}"> <h6 class="font-medium text-lg pb-1">{{ $data->judul }}</h6></a>
                            <p class="text-sm">{{ date('d F Y', strtotime($data->tanggal)) }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</main>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
 $(document).ready(function() {
    var dateString = $("#countdownPlaceholder").text();
    var targetDate = new Date(dateString).getTime();

    var x = setInterval(function() {
        var now = new Date().getTime();
        var distance = targetDate - now;

        var days = Math.floor(distance / (1000 * 60 * 60 * 24));
        var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        var seconds = Math.floor((distance % (1000 * 60)) / 1000);

        var countdownText =
            ('0' + days).slice(-2) + ":" +
            ('0' + hours).slice(-2) + ":" +
            ('0' + minutes).slice(-2) + ":" +
            ('0' + seconds).slice(-2);

        $("#countdownPlaceholder").text(countdownText);

        if (distance < 0) {
            clearInterval(x);
            $("#countdownPlaceholder").text("Event Sedang Berlangsung!");
        }
    }, 1000); // Perbarui setiap 1 detik
});

</script>
@endsection
