@extends('landing_page.welcome')

@section('title')
Event
@endsection

@section('content')
<main>
        <div class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-50 bg-[url({{asset('/')}}images/unand7.png)] object-cover bg-cover bg-center">
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-semibold flex items-center justify-center text-hijau-unand">Event</h1>
        </div>
@if($event[0] ?? false)
 <div class="bg-green-700 text-white">
            <div
                class="max-w-screen-xl mx-auto py-10 flex flex-col-reverse md:flex-row items-center md:items-start gap-10 px-5">
                <div class="flex-1 text-center md:text-left">
                    <h2 class="text-3xl font-semibold">Upcoming Event</h2>
                    <div class="pt-2">
                        <div id="countdown" class="text-6xl font-bold">00:00:00:00</div>
                        <div class="text-white/50 font-semibold">
                            {{ \Carbon\Carbon::parse($event[0]->date)->format('h:i:s @ M d, Y') }}
                        </div>
                        <script>
                            // Set the date we're counting down to
                            var countDownDate = new Date("{{ $event[0]->date }}").getTime();

                            // Update the count down every 1 second
                            var x = setInterval(function() {

                                // Get today's date and time
                                var now = new Date().getTime();

                                // Find the distance between now and the count down date
                                var distance = countDownDate - now;

                                // Time calculations for days, hours, minutes and seconds
                                var days = Math.floor(distance / (1000 * 60 * 60 * 24)).toString();
                                var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)).toString();
                                var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60)).toString();
                                var seconds = Math.floor((distance % (1000 * 60)) / 1000).toString();

                                // Output the result in an element with id="countdown"
                                document.getElementById("countdown").innerHTML = days.padStart(2, '0') + ":" + hours.padStart(2,
                                        '0') +
                                    ":" +
                                    minutes.padStart(2, '0') + ":" + seconds.padStart(2, '0') + "";

                                // If the count down is over, write some text 
                                if (distance < 0) {
                                    clearInterval(x);
                                    document.getElementById("countdown").innerHTML = "EXPIRED";
                                }
                            }, 1000);
                        </script>
                    </div>
                    <div class="pt-10">
                        <h2 class="text-3xl font-semibold text-yellow-600 font-serif max-h-[35px] overflow-clip">
                            {{ $event[0]->title }}</h2>
                       
                        <p class="my-5 max-h-[50px] overflow-clip">{{ strip_tags(html_entity_decode($event[0]->content)) }}</p>
                        <a href="{{route('detailevent',$event[0]->event_id)}}"
                            class="inline-block cursor-pointer shadow-xl hover:opacity-90 p-2 px-7 text-sm font-semibold bg-white text-green-700 rounded">View
                            Event <i class="fa fa-arrow-right pl-1" aria-hidden="true"></i></a>
                    </div>
                </div>
                <div class="bg-cover bg-center w-80 h-96 shadow-xl"
                    style="background-image: url('{{asset('/')}}gambar/event/{{$event[0]->thumbnail}}')">
                </div>
            </div>
        </div>
                        @endif
        <div class="rounded-3xl mx-4 xl:mx-auto p-4 lg:p-10 my-10 xl:container bg-white shadow-md">
            <div class="flex flex-col md:flex-row justify-between gap-4 md:gap-8">
                <div class="flex flex-col gap-8 w-full md:w-3/5">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none">
                            <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round"/>
                        </svg>
                       <h2 class="uppercase py-4 text-yellow text-3xl font-semibold">Event</h2>
                    </div>

                    <div>
                        <div data-carousel="slide" class="relative w-full">
                            <div class="relative h-[900px] my-4 overflow-hidden">
                                @for($i = 0; $i < ceil(count($event) / 4); $i++)
                                @if(count($event)>4)
                                    <div class="hidden duration-300 ease-in-out" data-carousel-item>
                                @endif
                                        <div class="grid grid-cols-2 grid-rows-2 gap-4 sm:gap-8">
                                            @foreach($event as $n => $isi_event)
                                            {{--@continue(!(($i * 4) < $n && ($i * 4 + 4) >= $n))--}}
											@continue(($n < ($i * 4) || $n >= ($i * 4 + 4)))

                                            <div>
                                                <a href="{{route('detailevent',$isi_event->event_id)}}"> 
                                                <img src="{{asset('/')}}gambar/event/{{$isi_event->thumbnail}}" alt="" class="pb-2">
                                                <div class="h-20 overflow-hidden">
                                                    <h5 class="font-medium text-base md:text-lg pb-1 overflow-hidden line-clamp-2 overflow-ellipsis">{{$isi_event->title}} </h5>
                                                    <p class="text-xs md:text-sm" style="color: #008b4b; font-weight: bold;" >{{TglJam($isi_event->date)}}</p>
                                                </div>
                                               <p class="text-sm">{{ Str::limit(strip_tags(html_entity_decode($isi_event->content)), 100) }}</p>
                                                </a>
                                            </div>
                                            @endforeach
                                        </div>
                                    @if(count($event)>4)
                                    </div>
                                    @endif
                                @endfor
                              
                            </div>
                            <div class="absolute z-30 flex space-x-3 -translate-x-1/2 bottom-5 left-1/2">
                                @foreach($event as $n => $isi_event)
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
                            <a href="{{route('detailevent',$isi_news->news_id)}}"> 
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
