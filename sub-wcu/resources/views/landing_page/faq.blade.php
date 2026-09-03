   @extends('landing_page.welcome')

@section('title')
Frequently Asked Question (FAQ)
@endsection

@section('content')
 <main>
        <div class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-50 bg-[url({{asset('/')}}images/unand7.png)] object-cover bg-cover bg-center">
            <h1 class="text-3xl sm:text-4xl md:text-5xl text-center font-semibold flex items-center justify-center text-hijau-unand">Frequently Asked Question (FAQ)</h1>
        </div>
        <div class="flex flex-col gap-5">
            <div class="rounded-3xl mx-4 xl:mx-auto py-10 lg:p-10 my-10 xl:container bg-white shadow-md">
                <div class="flex items-center justify-center mb-5">
                    <div class="relative">
                        <h1 class="font-semibold text-3xl xl:text-4xl text-center text-yellow relative z-10">English Version</h1>
                        <div class="absolute w-20 xl:w-24 h-4 bg-lightgreen bottom-2 right-0 -ml-4 -mb-2 transform z-0"></div>
                    </div>
                </div>
                <div class="flex flex-col">
                    @foreach($faq_eng as $f => $isi_faq)

                    <div class="w-full bg-almost-white py-3">
                        <h1 class="text-base sm:text-lg lg:text-xl text-hijau-unand text-center font-medium">{{$isi_faq->pertanyaan}}</h1>
                    </div>
                    <div class="w-full py-3">
                        <p class="text-base sm:text-lg lg:text-xl px-8 sm:px-16 lg:px-24 text-center">{{$isi_faq->jawaban}}</p>
                    </div>
					@endforeach

                </div>
            </div>
            <div class="rounded-3xl mx-4 xl:mx-auto py-10 lg:p-10 my-10 xl:container bg-white shadow-md">
                <div class="flex items-center justify-center mb-5">
                    <div class="relative">
                        <h1 class="font-semibold text-3xl xl:text-4xl text-center text-yellow relative z-10">Bahasa Indonesia Version</h1>
                        <div class="absolute w-20 xl:w-24 h-4 bg-lightgreen bottom-2 right-28 lg:right-0 -ml-4 -mb-2 transform z-0"></div>
                    </div>
                </div>
                <div class="flex flex-col">
                	  @foreach($faq_id as $f => $isi_faq)
                    <div class="w-full bg-almost-white py-3">
                        <h1 class="text-base sm:text-lg lg:text-xl text-hijau-unand text-center font-medium">{{$isi_faq->pertanyaan}}</h1>
                    </div>
                    <div class="w-full py-3">
                        <p class="text-base sm:text-lg lg:text-xl px-8 sm:px-16 lg:px-24 text-center">{{$isi_faq->jawaban}}</p>
                    </div>
					@endforeach
                </div>
            </div>
        </div>
    </main>  
@endsection
