@extends('land.layout')
@section('content')
    <div class="w-full h-96 bg-cover bg-center relative"
        style="background-image: url('{{ asset('upload/' . $story->image) }}')">
        <div class="max-w-screen-lg mx-auto px-5 flex items-end h-full">
            <div class="max-w-[90%] p-3 px-5 bg-white mb-10 bg-opacity-60">
                <h1 class="text-4xl font-serif">
                    {{ $story->judul }}
                </h1>
                <div class="text-neutral-800">pada <span class="font-semibold">
                        {{ \Carbon\Carbon::parse($story->tanggal_publish)->format('h:i @ M d, Y') }}
                    </span></div>
            </div>
        </div>
    </div>
    <div class="max-w-screen-lg mx-auto px-5 min-h-screen py-20">
        <div class="normal">
            {!! $story->konten !!}
        </div>
        <div class="flex flex-col items-start gap-3 pt-14">
            <!-- AddToAny BEGIN -->
            <div class="a2a_kit a2a_kit_size_32 a2a_default_style">
                <a class="a2a_button_facebook"></a>
                <a class="a2a_button_whatsapp"></a>
                <a class="a2a_button_linkedin"></a>
                <a class="a2a_button_telegram"></a>
                <a class="a2a_button_x"></a>
                <a class="a2a_button_copy_link"></a>
            </div>
            <script async src="https://static.addtoany.com/menu/page.js"></script>
            <!-- AddToAny END -->
        </div>
    </div>
@endsection
