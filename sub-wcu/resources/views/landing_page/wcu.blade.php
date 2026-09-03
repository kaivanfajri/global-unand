   @extends('landing_page.welcome')

@section('title')
World Class University
@endsection

@section('content')    
   <main>
        <div class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-50 bg-[url({{asset('/')}}images/unand7.png)] object-cover bg-cover bg-center">
            <h1 class="text-3xl sm:text-4xl md:text-5xl text-center font-semibold flex items-center justify-center text-hijau-unand">UNAND Siap Jadi World Class University</h1>
        </div>
        <div class="flex flex-col gap-5">
            <div class="rounded-3xl mx-4 xl:mx-auto p-4 py-10 lg:p-10 my-10 xl:container bg-white shadow-md">
                <div class="flex flex-col lg:flex-row justify-between gap-8">
                    <img src="{{asset('/')}}gambar/wcu/{{$wcu->thumbnail}}" class="rounded-xl bg-no-repeat bg-cover object-cover lg:w-2/5">
                   <div class="normal">
                    <p class="text-base xl:text-xl lg:w-3/5">
                        {!!$wcu->section_1!!}
                    </p>
                </div>
                </div>
            </div>
            <div class="bg-[url({{'images/unand2.png'}})] bg-indigo-500 object-cover bg-cover bg-center py-8">
                <div class="container flex flex-col gap-5 p-4">
                    <h1 class="text-yellow font-medium text-2xl lg:text-4xl text-center">Penilaian dan Indikator Kampus Bertaraf Internasional</h1>
                   <div class="flex flex-col gap-2 normal text-white">
                        {!!$wcu->section_2!!}
                    </div>
                </div>
            </div>
            <div class="rounded-3xl mx-4 xl:mx-auto py-10 lg:p-10 my-10 xl:container bg-white shadow-md">
                <div class="flex flex-col gap-8 p-4">
                    <h2 class="text-yellow text-2xl lg:text-3xl font-medium">Program UNAND Sebagai World Class University</h2>
                    <div class="normal">
                        {!!$wcu->section_3!!}
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
