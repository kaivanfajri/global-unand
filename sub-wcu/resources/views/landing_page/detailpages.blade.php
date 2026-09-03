@extends('landing_page.welcome')

@section('title')
Detail
@endsection

@section('content')
<main>
    <div class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-50 bg-[url({{asset('/')}}images/unand7.png)] object-cover bg-cover bg-center">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-semibold flex items-center justify-center text-hijau-unand">Detail</h1>
    </div>
    <div class="rounded-3xl mx-4 xl:mx-auto p-4 lg:p-10 my-10 xl:container bg-white shadow-md">
        <div class="flex flex-col md:flex-row justify-between gap-8">
            <div class="flex flex-col gap-8 w-full md:w-3/5">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none">
                        <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round"/>
                    </svg>
                    <h2 class="uppercase py-4 text-yellow text-3xl font-semibold">Detail</h2>
                </div>
                <div>
                    <img src="{{asset('/')}}gambar/pages/{{$pages->thumbnail}}" alt="" width="100%" class="pb-2">
                    <h4 class="font-medium text-lg ">{{$pages->title}}</h4>
                    <p class="font-normal text-sm">{{TglJam($pages->date)}} || Author : {{$pages->nama_lengkap}}</p>
                    <br>
                    <p class="font-normal text-sm">{!!($pages->content)!!}</p>


              </div>
          </div>
          <div class="flex flex-col gap-8 w-full md:w-2/5">
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none">
                    <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round"/>
                </svg>
                <h2 class="uppercase py-4 text-yellow text-3xl font-semibold">Berita Populer</h2>
            </div>
            <div class="flex flex-col gap-4">
                @foreach($news_populer as $n => $isi_news)

                <div class="flex flex-row gap-4">
                    <img src="{{asset('/')}}gambar/news/{{$isi_news->thumbnail}}" class="rounded w-40 h-24 object-cover bg-cover bg-center">
                    <a href="{{route('detailberita',$isi_news->news_id)}}"> 
                    <div class="flex flex-col gap-2">
                        <h5 class="font-medium text-lg">{{$isi_news->title}}</h5>
                        <p class="font-normal text-sm">{{TglJam($isi_news->date)}}</p>
                    </div>
                    </a>
                </div>
                @endforeach

            </div>
        </div>
    </div>
</div>
</main>
@endsection
