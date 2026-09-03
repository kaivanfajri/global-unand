@extends('landing_page.welcome')

@section('title')
Meet Our Expert
@endsection

@section('content')

<main>

    {{-- <div class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-50 bg-[url({{asset('/')}}images/unand7.png)] object-cover bg-cover bg-center">
        <h1 class="uppercase font-semibold text-3xl sm:text-4xl xl:text-5xl text-darkgreen flex items-center justify-center gap-2">Meet <span class="text-gray">Our</span> <span class="text-hijau-unand">Expert</span></h1>

    </div> --}}

    <div class="container flex flex-col md:flex-row justify-between my-12 md:mt-16 md:mb-24 gap-10 px-4">
        <div class="flex flex-col w-full md:w-1/4 h-auto gap-8">
            <a href="{{ route('login_dosen') }}" class="bg-hijau-unand p-3 shadow-md rounded-xl font-semibold  text-white hover:bg-green-800">Login as Expert</a>
            <div class="flex flex-col rounded-2xl shadow-md">
                <div class="bg-hijau-unand p-5 flex items-center justify-start rounded-tl-2xl rounded-tr-2xl">
                    <h5 class="font-semibold text-2xl text-white">Expert Categories</h5>
                </div>
                <div>
                    @foreach ($fakultas as $fakultasGroup)
                        <div class="w-full divide-y divide-slate-300 overflow-hidden  border border-slate-300  text-most-black">
                            <div x-data="{ isExpanded: false }" class="divide-y divide-slate-300 ">
                                <button id="controlsAccordionItemOne" type="button" class="flex w-full items-center justify-between gap-4  p-4 text-left underline-offset-2  focus-visible:bg-slate-100/75 focus-visible:underline focus-visible:outline-none text-md text-almost-black font-semibold hover:text-hijau-unand " aria-controls="accordionItemOne" @click="isExpanded = ! isExpanded" :class="isExpanded ? 'text-onSurfaceStrong  font-bold'  : 'text-onSurface  font-medium'" :aria-expanded="isExpanded ? 'true' : 'false'">
                                <a href="{{ route('expert_faculty', $fakultasGroup->first()->nama_fakultas) }}">  {{ $fakultasGroup->first()->nama_fakultas }}</a>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke="currentColor" class="size-5 shrink-0 transition" aria-hidden="true" :class="isExpanded  ?  'rotate-180'  :  ''">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                                    </svg>
                                </button>
                                <div x-cloak x-show="isExpanded" id="accordionItemOne" role="region" aria-labelledby="controlsAccordionItemOne" x-collapse>
                                    <div class="p-4">
                                        <ol class="ml-5 text-gray-500">
                                            @foreach ($fakultasGroup as $item)
                                                <a href="{{ route('expert_major', $item->nama_jurusan) }}">
                                                    <li class="flex justify-between items-center mb-5 hover:text-yellow">
                                                        <span class="text-left">{{ $item->nama_jurusan }}</span>
                                                        <span class="text-right">({{ $item->dosen_count ?? 0 }})</span>
                                                    </li>
                                                </a>
                                            @endforeach
                                        </ol>

                                    </div>
                                </div>
                            </div>
                        </div>
                     @endforeach
                </div>
            </div>

        </div>
        <div class="flex flex-col w-full md:w-3/4 rounded-2xl shadow-md">
            <div class="bg-hijau-unand px-5 flex items-center justify-between rounded-2xl ">
                {{-- @foreach ($kategorinamas1 as $data) --}}
                <h5 class="font-semibold text-2xl text-white sm:w-1/3 xl:w-4/5 ">Faculty : {{ $nama_fakultas }}</h5>
                {{-- @endforeach --}}
                <div class="md:w-[70%]   flex justify-end">
                    <form action="{{ route('searchDosen') }}" method="GET" class="p-5">
                    <input type="text" name="search" placeholder="Search" class="w-[70%] ] mr-3 -h-5 rounded-lg  border-gray-300" value="{{ request('search') }}">
                    <button type="submit" class="  p-2 bg-hijau-unand text-white rounded-lg border">Cari</button>
                </form>
                </div>
            </div>

            @if ($dosen->isEmpty())
            <div class=" flex justify-center items-center mt-16 mx-auto">
                <p class="text-red-400 font-semibold text-lg w-full">Data Dosen Tidak Ditemukan</p>
            </div>
            @else
            <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-3 place-content-center place-items-center pt-4 md:pt-9 grid-auto-rows-auto">
                @foreach ($dosen as $data)
                <a href="{{ route('detailexpert', $data->nama) }}">
                    <div class="mt-10 mb-3 flex flex-col items-center rounded-lg p-4 gap-2 justify-between bg-white shadow-md w-[12rem] sm:w-[15rem] md:w-[13rem] lg:w-[12rem] xl:w-[16rem] card">
                            <div class="rounded-full shadow-md overflow-hidden flex items-center justify-center h-40 w-40 mx-auto">
                                <img class="group-hover:scale-[1.2] transition-all duration-700 w-full h-full object-cover" src="{{ asset('/') }}gambar/dosen/{{$data->foto}}" alt="foto tidak tersedia">
                            </div>
                            <p class="uppercase font-bold text-lg text-center hover:text-slate-500 mt-5 text-almost-black">{{ $data->nama }}</p>
                            <hr class="w-10/12 border-t-2 border-gray-300 my-2 mx-auto">
                            <p class="text-center font-semibold text-hijau-unand">{{ $data->nama_fakultas }}</p>
                            <hr class="w-10/12 border-t-2 border-gray-300 my-2 mx-auto">
                            <p class="text-center font-semibold text-yellow">{{ $data->nama_jurusan }}</p>
                        </div>
                    </a>
                @endforeach
                @endif
            </div>
            <div class="mx-10 mt-16 mb-5">

                {{$dosen->links()}}
            </div>

        </div>
    </div>
</main>



{{-- mengatur panjang card menyesuaikan card yang paling panjang --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Ambil semua elemen dengan kelas 'card'
        const cards = document.querySelectorAll('.card');

        // Temukan tinggi maksimal dari card
        let maxHeight = 0;
        cards.forEach(card => {
            const cardHeight = card.offsetHeight;
            if (cardHeight > maxHeight) {
                maxHeight = cardHeight;
            }
        });

        // Setel semua card agar memiliki tinggi maksimal yang ditemukan
        cards.forEach(card => {
            card.style.height = `${maxHeight}px`;
        });
    });
</script>


@endsection
