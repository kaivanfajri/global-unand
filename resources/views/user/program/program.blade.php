@extends('user.layout.index')
@section('title','Program')
@section('content')

<main>
    <div class="">
        <div class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-50 bg-[url({{asset('/')}}images/unand7.png)] object-cover bg-cover bg-center">
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-semibold flex items-center justify-center text-hijau-unand">{{$program->title}}</h1>
        </div>

        <div class="rounded-3xl mx-4 xl:mx-auto p-4 lg:p-10 my-10 xl:container bg-white shadow-md">
            <div class="flex flex-col gap-4 xl:gap-10 ">
                <div class="relative">
                    <h1 class="font-semibold text-3xl xl:text-4xl text-yellow relative z-10">{{$program->title}}</h1>
                    <div class="absolute w-20 xl:w-24 h-4 bg-lightgreen bottom-2 left-10 -ml-4 -mb-2 transform z-0"></div>
                </div>
                <div class="normal text-justify text-black">
                    {!!$program->content!!}
                </div>
            </div>
        </div>
    </div>
</main>

@endsection
