   @extends('landing_page.welcome')

@section('title')
Enhanced Gold Profile
@endsection

@section('content')    
   <main>
        <div class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-50 bg-[url({{asset('/')}}images/HeaderImageUNAND.jpg)] object-cover bg-cover bg-center">
            <h1 class="text-3xl sm:text-4xl md:text-5xl text-center font-semibold flex items-center justify-center text-hijau-unand">Enhanced Gold Profile Specifications UNAND</h1>
        </div>


        <div class="flex flex-col gap-5">
            <div class="rounded-3xl mx-4 xl:mx-auto p-4 py-10 lg:p-10 my-10 xl:container bg-white shadow-md">
                <div class="container grid grid-cols-2 gap-5 p-4">
                @foreach($gallery as $i => $isi)
                    <img src="{{asset('/')}}gambar/egp/{{$isi->file}}" class="rounded-xl bg-no-repeat bg-cover object-cover">
                @endforeach
                </div>
            </div>
            <div class="rounded-3xl mx-4 xl:mx-auto p-4 py-10 lg:px-10 xl:container bg-white shadow-md">
                <div class="container flex flex-col gap-5 p-4">
                   <div class="flex flex-col gap-2 normal text-base">
                        {!!$egp->description!!}
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 mx-4 xl:mx-auto lg:px-10 gap-4 lg:gap-6">
                <div class="rounded-3xl mx-4 xl:mx-auto py-10 lg:p-10 my-10 xl:container bg-white shadow-md">
                    <div class="flex flex-col gap-8 ">
                        <h2 class="text-yellow text-2xl lg:text-3xl font-medium">Contact Detail</h2>
                        <div class="normal">
                            {!!$egp->contact_detail!!}    
                        </div>
                    </div>
                </div>
                <div class="rounded-3xl mx-4 xl:mx-auto py-10 lg:p-10 my-10 xl:container bg-white shadow-md">
                    <div class="flex flex-col gap-8 ">
                        <h2 class="text-yellow text-2xl lg:text-3xl font-medium">Social Media</h2>
                        <div class="normal">
                            {!!$egp->social_media!!}    
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
