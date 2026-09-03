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

    <section class="container ">
      <div class="rounded-3xl mx-4 xl:mx-auto p-4 lg:p-10 my-10 xl:container bg-white">
          <div class="flex flex-col xl:flex-row justify-between gap-8">
              <div class="flex flex-col gap-8 xl:w-3/5  ">
                  <div class="">
                      <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none" class="">
                          <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round"></path>
                      </svg>
                    @if ($research->isEmpty())

                     <h2 class="uppercase py-4 text-yellow text-3xl font-semibold">Data Research Belum Ada </h2>
                    @else

                     <h2 class="uppercase py-4 text-yellow text-3xl font-semibold">Theme : {{$kategori->nama_kategori}}  </h2>
                  </div>
                  <div>

                      <div  class="relative w-full">
                          <div class="relative h-[900px] mb-4 overflow-hidden">
                              <div class="" >
                                  <div class="grid grid-cols-2 grid-rows-2 gap-8 mb-7">
                                      @foreach ($research as $data)
                                       <div>
                                        <a href="{{ route('research_detail', $data->slug)}}">
                                          <img src="{{asset('/')}}gambar/research/{{$data->gambar_content}}" alt="" class="pb-2 h-[200px] w-full object-cover hover:opacity-90">
                                          <h5 class="text-lg pb-1 font-semibold hover:text-slate-600">{{$data->title }}</h5></h5>
                                          <p class="text-sm text-hijau-unand"><i class="fa fa-regular fa-clock"></i> {{ date('d F Y |  H:m', strtotime($data->tanggal)) }}</p>
                                          <p class="text-sm text-justify mt-1">{{ Str::limit(strip_tags(html_entity_decode($data->content)), 100) }}</p>
                                        </a>
                                      </div>
                                      @endforeach
                                  </div>

                                  {{$research->links()}}
                              </div>
                          </div>
                      </div>
                    @endif
                  </div>
              </div>
              <div class="flex flex-col gap-8 xl:w-2/5">
                  <div>
                      <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none" class="">
                          <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round"></path>
                      </svg>
                     <h2 class="uppercase py-4 text-yellow text-3xl font-semibold">Research & Result Terbaru</h2>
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
      </div>
    </section>

</main>


@endsection
