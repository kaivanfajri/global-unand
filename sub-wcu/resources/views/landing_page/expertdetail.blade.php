@extends('landing_page.welcome')

@section('title')
Detail - Meet Our Expert
@endsection

@section('content')
<main>

    <div class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-50 bg-[url({{asset('/')}}images/unand7.png)] object-cover bg-cover bg-center">
        <h1 class="uppercase font-semibold text-3xl sm:text-4xl xl:text-5xl text-darkgreen flex items-center justify-center gap-2">Meet <span class="text-gray">Our</span> <span class="text-hijau-unand">Expert</span></h1>
    </div>

    {{-- content --}}
    <div class="container px-8 my-8 sm:my-12 xl:my-16 md:px-24 mb-5">
        <div class="relative mb-7 ml-5">
            <h1 class="font-semibold text-3xl sm:text-3xl md:text-4xl lg:text-5xl text-yellow relative z-10">{{ $dosen->nama }}</h1>
            <div class="absolute w-20 xl:w-24 h-4 bg-lightgreen bottom-2 left-10 -ml-4 -mb-2 transform z-0"></div>
        </div>
    <div class="p-4">
        <div class="flex flex-col md:flex-row gap-4">
            <!-- Image Section -->
            <div class="w-full md:w-1/4 flex-shrink-0 ml-2">
                <img class="rounded-md mb-4 w-48 h-48 object-cover object-center" src="{{asset('/')}}gambar/dosen/{{ $dosen->foto }}" alt="foto tidak tersedia">
            </div>

            <!-- Details Section -->
            <div class="flex-1 ml-2 text-md font-semibold text-black uppercase ">
                <table class=" mb-4 text-md font-semibold text-black">
                    {{-- <tr class="">
                        <td class=" w-32 text-md font-semibold text-black">Nama</td>
                        <td class="px-2 pr-6">:</td>
                        <td>muhammd hafiz alkhairi s.kom m.kom </td>
                    </tr> --}}
                    <tr>
                        <td class=" w-32 text-md font-semibold text-black">NIDN</td>
                        <td class="px-2 pr-7">:</td>
                        <td>{{ $dosen->nidn }}</td>
                    </tr>
                    <tr>
                        <td class="w-20 text-md font-semibold text-black ">Email</td>
                        <td class="px-2">:</td>
                        <td class="lowercase">{{ $dosen->email }}</td>
                    </tr>
                    <tr>
                        <td class="w-20 text-md font-semibold text-black">Fakultas</td>
                        <td class="px-2">:</td>
                        <td>{{ $dosen->nama_fakultas }}</td>
                    </tr>
                    <tr>
                        <td class="w-20 text-md font-semibold text-black">Jurusan</td>
                        <td class="px-2">:</td>
                        <td>{{ $dosen->nama_jurusan }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Paragraphs Section -->
        <div class="space-y-4 px-2 mt-3">
            <p class="text-base text-justify ">{!! $dosen->paragraf1 !!}</p>
            <p class="text-base text-justify">{!! $dosen->paragraf2 !!}</p>
            <p class="text-base text-justify ">{!! $dosen->paragraf3 !!}</p>
            <p class="text-base text-justify">{!! $dosen->paragraf4 !!}</p>

        </div>
    </div>
    </div>

</main>

@endsection
