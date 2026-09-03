@extends('User.Layout.index')
@section('title', 'Tentang Kami')
@section('content')

@foreach ($abouts as $data)

<main>
        <div class="bg-[url({{ asset('')}}/images/bg-home.png)] h-96 md:h-[768px] object-cover bg-cover bg-center flex">
            <div class="flex items-start justify-center container flex-col gap-0 md:gap-4 mx-4">
                <h1 class="font-medium text-3xl md:text-4xl xl:text-6xl text-white">Kemitraan <span class="font-bold">Inovasi</span></h1>
                <h1 class="font-medium text-3xl md:text-4xl xl:text-6xl text-white">Global Anda</h1>
            </div>
        </div>
        <div class="container flex flex-col md:flex-row justify-between gap-4 md:gap-8 my-24 xl:my-48 px-4">
            <div class="w-full md:w-2/5">
                <img src="{{ asset('') }}/assets/foto/{{$data->image}}" alt="" class="object-cover bg-cover bg-center rounded-lg h-full shadow-md">
            </div>
            <div class="flex flex-col w-full md:w-3/5 rounded-lg shadow-md p-8 gap-6">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none">
                        <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round"/>
                    </svg>
                   <h2 class="uppercase py-4 text-yellow text-4xl md:text-5xl font-semibold">Siapa Kami</h2>
                </div>
                <div class="flex flex-row gap-4 items-start">
                    <img src="{{ asset('') }}//images/right-arrow.svg" alt="" class="pt-1">
                    <p class="text-normal text-xl">{!! $data->konten_1 !!}</p>
                </div>
            </div>
        </div>
        <div class="bg-[url({{ asset('') }}/{{'/images/unand3.png'}})] bg-dropdown-green object-cover bg-cover bg-center py-8">
            <div class="container my-24 flex flex-col gap-16 text-white">
            <h1 class="font-bold text-3xl text-center text-white px-64">{!! $data->benefit !!}</h1>
            <div class="flex flex-row gap-8">
                <div class="flex flex-col gap-2 rounded-xl bg-darkblue p-6 w-1/3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none">
                        <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round"/>
                    </svg>
                   <p class="text-normal text-xl text-white">{!! $data->benefit_1 !!}</p>
                </div>
                <div class="flex flex-col gap-2 rounded-xl bg-darkblue p-6 w-1/3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none">
                        <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round"/>
                    </svg>
                    <p class="text-normal text-xl text-white">{!! $data->benefit_2 !!}</p>
                </div>
                <div class="flex flex-col gap-2 rounded-xl bg-darkblue p-6 w-1/3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none">
                        <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round"/>
                    </svg>
                    <p class="text-normal text-xl text-white">{!! $data->benefit_3 !!}</p>
                </div>
            </div>
        </div>
        </div>
        <div class="my-16 md:my-32 container">
            <div class="rounded-tr-2xl rounded-bl-2xl bg-darkblue flex flex-col gap-4 p-8 text-white text-center mx-4">
                <p class="font-medium text-lg">{!! $data->konten_2 !!}</p>
            </div>
        </div>
        <div class="bg-[url({{ asset('') }}/{{'/images/unand3.png'}})] bg-dropdown-green object-cover bg-cover bg-center py-16 md:py-32">
            <div class="container px-4">
            <div class="bg-white rounded-xl flex flex-col p-6 w-full md:w-4/5">
                <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none">
                    <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round"/>
                </svg>
                <h2 class="uppercase py-4 text-yellow text-4xl md:text-5xl font-semibold">Kepercayaan Kami</h2>
                <p class="font-reguler text-xl pb-4">{!! $data->konten_3 !!}</p>
            </div>
            </div>
        </div>
</main>

@endforeach

@endsection
