@extends('user.layout.index')
@section('title','Download')
@section('content')
<main>
    <div class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-50 bg-[url({{asset('/')}}images/unand7.png)] object-cover bg-cover bg-center">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-semibold flex items-center justify-center text-hijau-unand">Download</h1>
    </div>

    {{-- content --}}
    <div class="cotainer py-4 px-3 w-full text-black text-sm ">
        <div class="rounded-xl shadow-md  px-4 py-4 mt-7 mb-40 md:mx-10 md:mt-10">
            @foreach ($download as $data)
            <div class="w-full flex border border-slate-300 rounded-xl justify-between bg-slate-200 mt-2 mb-3 mr-5 ">
                <div class="w-full py-2 px-1">
                    <h1 class="pl-2">{{$data->title}} </h1>
                </div>
                <div class="w-[7%] m-1  rounded-full md:w-[4%]" title="download" >
                <a href="{{$data->url}}" target="_blank" class="flex justify-center pt-[2px] text-hijau-unand hover:opacity-80">
                        <svg class="" xmlns="http://www.w3.org/2000/svg" width="25"  viewBox="0 0 24 24"><path fill="currentColor" d="M7 17h10v-2H7zm5-3l4-4l-1.4-1.4l-1.6 1.55V6h-2v4.15L9.4 8.6L8 10zm0 8q-2.075 0-3.9-.788t-3.175-2.137T2.788 15.9T2 12t.788-3.9t2.137-3.175T8.1 2.788T12 2t3.9.788t3.175 2.137T21.213 8.1T22 12t-.788 3.9t-2.137 3.175t-3.175 2.138T12 22"/></svg>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</main>
<footer>
@endsection
