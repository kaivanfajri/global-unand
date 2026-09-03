  @extends('landing_page.welcome')

@section('title')
Vision & Mission
@endsection

@section('content')    
    <main>
        <div class="">
            <div class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-80 bg-[url({{asset('/')}}images/unand7.png)]  object-cover bg-cover bg-center">
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-semibold flex items-center justify-center text-hijau-unand">Vision and Mission</h1>
            </div>
            <div class="rounded-3xl mx-4 xl:mx-auto p-4 lg:p-10 my-10 xl:container bg-white shadow-md">
                <div class="flex flex-col w-full lg:flex-row justify-between gap-10 xl:gap-20">
                    <img src="{{asset('/')}}gambar/vm/{{$vm->thumbnail}}" class="rounded-xl bg-no-repeat bg-cover object-cover lg:w-2/5">
                    <div class="flex flex-col gap-10 xl:gap-20 lg:w-3/5">
                        <div class="flex flex-col gap-4 xl:gap-10">
                            <div class="relative">
                                <h1 class="font-semibold text-3xl xl:text-4xl text-yellow relative z-10">Vision</h1>
                                <div class="absolute w-20 xl:w-24 h-4 bg-lightgreen bottom-2 left-10 -ml-4 -mb-2 transform z-0"></div>
                            </div>
                            <p class="text-base xl:text-xl font-bold">{!!$vm->visi!!}</p>
                        </div>
                        <div class="flex flex-col gap-4 xl:gap-10">
                            <div class="relative">
                                <h1 class="font-semibold text-3xl xl:text-4xl text-yellow relative z-10">Mission</h1>
                                <div class="absolute w-24 xl:w-32 h-4 bg-lightgreen bottom-2 left-10 -ml-4 -mb-2 transform z-0"></div>
                            </div>
                            <div class="normal">
                                <!-- <p class="text-base xl:text-xl"> -->
                                    {!!$vm->misi!!}
                                <!-- </p> -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col mt-10 gap-4 xl:gap-10">
                    <div class="relative">
                        <h1 class="font-semibold text-3xl xl:text-4xl text-yellow relative z-10">Responsibilities</h1>
                        <div class="absolute w-56 xl:w-72 h-4 bg-lightgreen bottom-2 left-10 -ml-4 -mb-2 transform z-0"></div>
                    </div>
                     <div class="normal">
                    <p class="text-base xl:text-xl">
                       {!!$vm->respon!!}
                    </p>
                    </div>
                    
                </div>
            </div>
        </div>
    </main>
@endsection
