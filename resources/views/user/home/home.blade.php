@extends('user.layout.index')
@section('title', 'Home')
@section('content')


    <main>
        @foreach ($newsterbaru as $data)
            <div
                class="bg-[url({{ url('thumbnail/' . $data->thumbnail) }})] h-[500px] md:h-[768px] object-cover bg-cover bg-center flex">
                <div class="container flex justify-start items-end py-10 px-4 text-white">
                    <div class="flex flex-col gap-4 bg-black bg-opacity-40 w-full md:w-1/2 p-8">
                        <h5 class="text-yellow font-normal text-sm md:text-lg">Berita Terbaru</h5>
                        <a href="/berita/{{ $data->slug }}">
                            <h1 class="text-white hover:opacity-70 font-bold text-base md:text-xl">{{ $data->title }}</h1>
                        </a>
                        <div class="font-light text-xs md:text-base text-white">

                        </div>
                    </div>
                </div>
        @endforeach
        </div>
        <div class="bg-[url({{ 'images/unand1.png' }})] bg-no-repeat bg-right-top bg-700">
            <div class="py-1">
                <div class="my-10 container">
                    <div class="flex items-center justify-center text-center gap-4 flex-col px-4">
                        @if(!empty($content->content))
                            <p>{!! $content->content !!}</p>
                        @endif
                    </div>
                </div>
                <div class="my-16 container">
                    <div class="flex flex-wrap justify-center gap-7 w-full">
                        <div class="w-full max-w-xs bg-almost-white rounded-xl shadow-md overflow-hidden">
                            <div class="relative h-56">
                                <div class="absolute inset-0 bg-gradient-to-b from-transparent via-green-500/30 to-yellow-300/50"></div>
                                <div class="absolute bottom-0 left-0 right-0 h-1/3 bg-gradient-to-t from-almost-white backdrop-blur-sm"></div>
                                <img class="w-full h-full object-contain relative z-10" src="/images/card4.svg" alt="Card image">
                            </div>
                            <div class="p-4 -mt-2 relative z-20">
                                <a href="/sub-kerjasama">
                                    <h2 class="text-lg text-center font-semibold text-yellow mb-2">Kerjasama</h2>
                                </a>
                                <hr class="bg-slate-500 mb-2">
                                <p class="text-slate-500 font-bold text-sm text-center">Total Kerjasama Domestik: <span id="txtKerjasamaDomestik">...</span></p>
                                <p class="text-slate-500 font-bold text-sm text-center">Total Kerjasama International: <span id="txtKerjasamaInternational">...</span></p>
                            </div>
                        </div>
                        <div class="w-full max-w-xs bg-almost-white rounded-xl shadow-md overflow-hidden">
                            <div class="relative h-56">
                                <div class="absolute inset-0 bg-gradient-to-b from-transparent via-green-500/30 to-yellow-300/50"></div>
                                <div class="absolute bottom-0 left-0 right-0 h-1/3 bg-gradient-to-t from-almost-white backdrop-blur-sm"></div>
                                <img class="w-full h-full object-contain relative z-10" src="/images/card1.svg" alt="Card image">
                            </div>
                            <div class="p-4 -mt-2 relative z-20">
                                <a href="/sub-inovasi">
                                    <h2 class="text-lg text-center font-semibold text-yellow mb-2">Hilirisasi Riset</h2>
                                </a>
                                <hr class="bg-slate-500 mb-2">
                                <p class="text-slate-500 font-bold text-sm text-center">Total Produk: <span id="txtInovasiProduk">...</span></p>
                            </div>
                        </div>
                        <div class="w-full max-w-xs bg-almost-white rounded-xl shadow-md overflow-hidden">
                            <div class="relative h-56">
                                <div class="absolute inset-0 bg-gradient-to-b from-transparent via-green-500/30 to-yellow-300/50"></div>
                                <div class="absolute bottom-0 left-0 right-0 h-1/3 bg-gradient-to-t from-almost-white backdrop-blur-sm"></div>
                                <img class="w-full h-full object-contain relative z-10" src="/images/card2.svg" alt="Card image">
                            </div>
                            <div class="p-4 -mt-2 relative z-20">
                                <a href="/sub-alumni">
                                    <h2 class="text-lg text-center font-semibold text-yellow mb-2">Alumni Universitas Andalas</h2>
                                </a>
                                <hr class="bg-slate-500 mb-2">
                                <p class="text-slate-500 font-bold text-sm text-center">Total Alumni: <span id="txtAlumniTotal">...</span></p>
                            </div>
                        </div>
                        <div class="w-full max-w-xs bg-almost-white rounded-xl shadow-md overflow-hidden">
                            <div class="relative h-56">
                                <div class="absolute inset-0 bg-gradient-to-b from-transparent via-green-500/30 to-yellow-300/50"></div>
                                <div class="absolute bottom-0 left-0 right-0 h-1/3 bg-gradient-to-t from-almost-white backdrop-blur-sm"></div>
                                <img class="w-full h-full object-contain relative z-10" src="/images/card3.svg" alt="Card image">
                            </div>
                            <div class="p-4 -mt-2 relative z-20">
                                <a href="/sub-wcu">
                                    <h2 class="text-lg text-center font-semibold text-yellow mb-2">World Class University Program</h2>
                                </a>
                                <hr class="bg-slate-500 mb-2">
                                <p class="text-slate-500 font-bold text-sm text-center">Total International Students: <span id="txtWcuInternationalStudent">...</span></p>
                                <p class="text-slate-500 font-bold text-sm text-center">Total International Faculty: <span id="txtWcuVisitingProfessors">...</span></p>
                            </div>
                        </div>
                        <div class="w-full max-w-xs bg-almost-white rounded-xl shadow-md overflow-hidden">
                            <div class="relative h-56">
                                <div class="absolute inset-0 bg-gradient-to-b from-transparent via-green-500/30 to-yellow-300/50"></div>
                                <div class="absolute bottom-0 left-0 right-0 h-1/3 bg-gradient-to-t from-almost-white backdrop-blur-sm"></div>
                                <img class="w-full h-full object-contain relative z-10" src="{{ asset('images/icon_sdgs.png') }}" alt="Card image">
                            </div>
                            <div class="p-4 -mt-2 relative z-20">
                                <a href="/sub-sdgs">
                                    <h2 class="text-lg text-center font-semibold text-yellow mb-2">Sustainable Development Goals (SDGs)</h2>
                                </a>
                                <hr class="bg-slate-500 mb-2">
                                <p class="text-slate-500 font-bold text-sm text-center">Total Research: <span id="txtSdgsResearch">...</span></p>
                            </div>
                        </div>
                        <script>
                            async function fetchData() {
                                const res = await fetch('/api/odata.php').then(res => res.json())

                                document.getElementById('txtKerjasamaDomestik').innerHTML = res.data.kerjasama.domestik
                                document.getElementById('txtKerjasamaInternational').innerHTML = res.data.kerjasama.international
                                document.getElementById('txtInovasiProduk').innerHTML = res.data.inovasi.total_produk
                                document.getElementById('txtAlumniTotal').innerHTML = res.data.alumni.total_alumni
                                document.getElementById('txtWcuInternationalStudent').innerHTML = res.data.wcu.international_student
                                document.getElementById('txtWcuVisitingProfessors').innerHTML = res.data.wcu.visiting_professor
                                document.getElementById('txtSdgsResearch').innerHTML = res.data.sdgs.research
                            }
                            fetchData()
                        </script>
                    </div>
                </div>
            </div>
            <div class="rounded-3xl mx-4 xl:mx-auto p-4 lg:p-10 my-10 xl:container bg-white">
                <div class="flex flex-col xl:flex-row justify-between gap-8">
                    <div class="flex flex-col gap-8 xl:w-3/5">
                        <div class="">
                            <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6"
                                fill="none" class="">
                                <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round" />
                            </svg>
                            <h2 class="uppercase py-4 text-yellow text-3xl font-semibold">Berita Terkini</h2>
                        </div>
                        <div class="w-full">
                            <div class="grid grid-cols-2 grid-rows-2 gap-8">
                                @foreach ($newspaginate as $data)
                                    <div>
                                        <img src="{{ url('thumbnail', $data->thumbnail) }}" alt=""
                                            class="pb-2 aspect-video object-cover bg-cover bg-center">
                                        <div class="mb-2">
                                            <a href="{{ route('detailberita', $data->slug) }}"
                                                class="font-semibold text-lg pb-1 text-black">{{ $data->title }}
                                            </a>
                                            <p class="text-xs md:text-sm text-[#008b4b] font-bold">
                                                {{ date('d F Y', strtotime($data->tanggal)) }}
                                            </p>
                                        </div>
                                        <p class="text-sm text-black">
                                            {{ Str::limit(strip_tags(html_entity_decode($data->kontent)), 150) }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="w-full text-base h-10">
                            {{ $newspaginate->links() }}
                        </div>
                    </div>
                    <div class="flex flex-col gap-8 xl:w-2/5">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6"
                                fill="none" class="">
                                <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round" />
                            </svg>
                            <h2 class="uppercase py-4 text-yellow text-3xl font-semibold">Berita Populer</h2>
                        </div>
                        <div class="flex flex-col gap-4">
                            @foreach ($newspopuler as $data)
                                <div class="flex flex-col md:flex-row gap-4">
                                    <img src="{{ url('thumbnail/' . $data->thumbnail) }}"
                                        class="aspect-video rounded object-cover bg-cover bg-center w-[160px] h-[110px]">
                                    <div class="flex flex-1 flex-col">
                                        <a href="{{ route('detailberita', $data->slug) }}">
                                            <h6 class="font-medium text-lg text-black line-clamp-2 text-ellipsis">
                                                {{ $data->title }}</h6>
                                        </a>
                                        <p class="text-sm">{{ date('d F Y', strtotime($data->tanggal)) }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
    </main>

@endsection
