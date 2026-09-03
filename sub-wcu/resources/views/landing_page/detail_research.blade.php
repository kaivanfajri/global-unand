@extends('landing_page.welcome')

@section('title')
Research & Result
@endsection

@section('content')
<main>
    <div class="mb-7">
        <div class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-50 bg-[url({{asset('/')}}images/unand7.png)] object-cover bg-cover bg-center">
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-semibold flex items-center justify-center text-hijau-unand">Current Research Topic</h1>
        </div>
    </div>


    <div class="rounded-3xl mx-4 xl:mx-auto p-4 lg:p-10 my-10 xl:container bg-white shadow-md">
        <div class="relative my-7">
            <h1 class="font-semibold text-3xl md:text-3xl text-yellow relative z-10">{{{$research->title}}} </h1>
            <div class="absolute w-20 xl:w-24 h-4 bg-lightgreen bottom-2 left-10 -ml-4 -mb-2 transform z-0"></div>

        </div>
        <div class="flex flex-col md:flex-row justify-between gap-8">
            <div class="flex flex-col gap-8 w-full md:w-3/5">
                {{-- <div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none">
                        <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round"/>
                    </svg>
                    <h2 class="uppercase py-4 text-yellow text-3xl font-semibold">Detail</h2>
                </div> --}}

                <div class="mb-10">

                    <img class="rounded-lg" src="{{asset('/')}}gambar/research/{{$research->gambar}}" alt="" width="100%" class="pb-2">
                    {{-- <h4 class="font-medium text-lg">Lorem ipsum dolor sit amet</h4> --}}
                    {{-- <p class="font-normal text-sm">{{TglJam($news->date)}} || Author : {{$news->nama_lengkap}}</p> --}}
                    <br>
                    <div class="mb-1 text-sm text-hijau-unand">
                        <p>
                            <i class="fa-solid fa-user mr-1"></i> <span class="font-bold">{{$research->author}}</span>, {{ date('d F Y |  H:m', strtotime($research->tanggal)) }}
                        </p>
                    </div>
                    <p class="font-normal text-sm">{!!$research->content!!} </p>


              </div>

          </div>
          <div class="flex flex-col gap-8 w-full md:w-2/5 ">
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none">
                    <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round"/>
                </svg>
                <h2 class="uppercase py-4 text-yellow text-2xl font-semibold">Research & Result Terbaru</h2>
            </div>
            <div class="flex flex-col gap-4">
                @foreach($semua_research as $data)

                    <a href="{{ route('research_detail', $data->slug)}}">
                    <div class="flex flex-col md:flex-row gap-4 mb-5">
                        <img src="{{asset('/')}}gambar/research/{{$data->gambar}}" class="rounded w-full md:w-40 h-24 object-cover bg-cover bg-center hover:opacity-90">
                        <div class="flex flex-col gap-1 sm:gap-2">
                            <h5 class="text-md pb-1 font-semibold hover:text-slate-600">{{$data->title}}</h5>
                            <p class="text-sm text-hijau-unand"><i class="fa fa-regular fa-clock"></i> {{ date('d F Y |  H:m', strtotime($data->tanggal)) }}</p>
                            <p class="text-sm text-justify mt-1">{{ Str::limit(strip_tags(html_entity_decode($data->content)), 100) }}</p>

                        </div>
                      </div>
                    </a>
                    @endforeach

            </div>
        </div>
    </div>







</main>

@endsection
