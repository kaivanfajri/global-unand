@extends('landing_page.welcome')

@section('title')
{{$ptitle->title}}
@endsection

@section('content')
<main>
        <div class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-50 bg-[url({{asset('/')}}images/unand7.png)] object-cover bg-cover bg-center">
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-semibold flex items-center justify-center text-hijau-unand">{{$ptitle->title}}</h1>
        </div>
        <div class="rounded-3xl mx-4 xl:mx-auto p-4 lg:p-10 my-10 xl:container bg-white shadow-md">
            <div class="flex flex-col md:flex-row justify-between gap-8">
                <div class="flex flex-col gap-8 w-full md:w-3/5">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none">
                            <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round"/>
                        </svg>
                       <h2 class="uppercase py-4 text-yellow text-3xl font-semibold">{{$ptitle->title}}</h2>
                    </div>
                    <div>
                           <div data-carousel="slide" class="relative w-full">
                             <div class="relative h-[900px] my-4 overflow-hidden">
                                @for($i = 0; $i < ceil(count($pages) / 4); $i++)
                                    @if(count($pages)>4)
                                    <div class="hidden duration-300 ease-in-out" data-carousel-item>
                                    @endif
                                        <div class="grid grid-cols-2 grid-rows-2 gap-8">
                                            @foreach($pages as $n => $isi_pages)
                                                @continue(($n < ($i * 4) || $n >= ($i * 4 + 4)))
                                            <div>
                                                <a href="{{route('detailpages',$isi_pages->pages_id)}}">  
                                                <img src="{{asset('/')}}gambar/pages/{{$isi_pages->thumbnail}}" alt="" class="pb-2">
                                                <div class="h-20 overflow-hidden">
                                                    <h5 class="font-medium text-base md:text-lg pb-1 overflow-hidden line-clamp-2 overflow-ellipsis">{{$isi_pages->menu_pages}}</h5>
                                                    <p class="text-xs md:text-sm" style="color: #008b4b; font-weight: bold;" >{{TglJam($isi_pages->date)}}</p>
                                                </div>
                                                <p class="text-sm">{!!Str::limit($isi_pages->content, 100)!!}</p>
                                                 </a> 
                                            </div>
                                            @endforeach
                                        </div>
                                     @if(count($pages)>4)
                                    </div>
                                    @endif

                                @endfor
                              
                            </div>
                            <div class="absolute z-30 flex space-x-3 -translate-x-1/2 bottom-5 left-1/2">
                                @foreach($pages as $n => $isi_pages)
                                <button type="button" class="w-3 h-3 rounded-full" aria-current="true" aria-label="Slide 1" data-carousel-slide-to="{{$n}}"></button>
                                @endforeach
                                
                            </div>
                        </div>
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

                        <div class="flex flex-col md:flex-row gap-4">
                            <img src="{{asset('/')}}gambar/news/{{$isi_news->thumbnail}}" class="rounded w-full md:w-40 h-24 object-cover bg-cover bg-center">
                            <a href="{{route('detailberita',$isi_news->news_id)}}"> 
                            <div class="flex flex-col gap-1 sm:gap-2">
                                <h5 class="font-medium text-base">{{$isi_news->title}}</h5>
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
