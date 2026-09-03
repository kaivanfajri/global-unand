@php
    $configuration = \App\Models\Configuration::first();
@endphp
@extends('land.layout')
@section('content')
    <div class="max-w-screen-lg mx-auto px-5 min-h-screen py-20">
        <div class="flex gap-5">
            <div>
                <div class="bg-cover bg-center w-96 h-96 shadow-xl"
                    style="background-image: url('{{ asset('upload/' . $merchandise->image) }}')">
                </div>
            </div>
            <div class="flex-1 flex flex-col gap-5 items-start">
                <h1 class="text-3xl font-serif">
                    {{ $merchandise->nama }}
                </h1>
                <h2 class="text-2xl font-semibold text-primary">
                    Rp. {{ number_format($merchandise->harga) }}
                </h2>
                <a href="{{ $configuration->url_whatsapp }}&text=Saya tertarik dengan *{{ $merchandise->nama }}*"
                    class="inline-block cursor-pointer shadow-xl hover:opacity-90 p-2 px-7 text-sm font-semibold bg-primary text-white rounded">
                    <i class="fa fa-whatsapp" aria-hidden="true"></i>
                    Pesan Sekarang
                </a>
                <div class="normal">
                    {!! $merchandise->deskripsi !!}
                </div>
            </div>
        </div>
        <div class="grid grid-cols-3 gap-5">
            <div class="bg-white shadow-xl flex items-center justify-center gap-5 py-5">
                <div class="text-green-800 text-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="60" viewBox="0 0 24 24" style="fill: rgb(0, 75, 0);transform: ;msFilter:;"><path d="M22 8a.76.76 0 0 0 0-.21v-.08a.77.77 0 0 0-.07-.16.35.35 0 0 0-.05-.08l-.1-.13-.08-.06-.12-.09-9-5a1 1 0 0 0-1 0l-9 5-.09.07-.11.08a.41.41 0 0 0-.07.11.39.39 0 0 0-.08.1.59.59 0 0 0-.06.14.3.3 0 0 0 0 .1A.76.76 0 0 0 2 8v8a1 1 0 0 0 .52.87l9 5a.75.75 0 0 0 .13.06h.1a1.06 1.06 0 0 0 .5 0h.1l.14-.06 9-5A1 1 0 0 0 22 16V8zm-10 3.87L5.06 8l2.76-1.52 6.83 3.9zm0-7.72L18.94 8 16.7 9.25 9.87 5.34zM4 9.7l7 3.92v5.68l-7-3.89zm9 9.6v-5.68l3-1.68V15l2-1v-3.18l2-1.11v5.7z"></path></svg>
                </div>
                <div class="text-lg text-green-800 font-semibold">
                    Bisa COD / Pick-up!
                    <p class="text-xs text-black font-normal">Untuk area Padang & sekitarnya..</p>
                </div>
            </div>
            <div class="bg-white shadow-xl flex items-center justify-center gap-5 py-5">
                <div class="text-green-800 text-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="60" viewBox="0 0 24 24" style="fill: rgb(0, 75, 0);transform: ;msFilter:;"><path fill-rule="evenodd" clip-rule="evenodd" d="M18.403 5.633A8.919 8.919 0 0 0 12.053 3c-4.948 0-8.976 4.027-8.978 8.977 0 1.582.413 3.126 1.198 4.488L3 21.116l4.759-1.249a8.981 8.981 0 0 0 4.29 1.093h.004c4.947 0 8.975-4.027 8.977-8.977a8.926 8.926 0 0 0-2.627-6.35m-6.35 13.812h-.003a7.446 7.446 0 0 1-3.798-1.041l-.272-.162-2.824.741.753-2.753-.177-.282a7.448 7.448 0 0 1-1.141-3.971c.002-4.114 3.349-7.461 7.465-7.461a7.413 7.413 0 0 1 5.275 2.188 7.42 7.42 0 0 1 2.183 5.279c-.002 4.114-3.349 7.462-7.461 7.462m4.093-5.589c-.225-.113-1.327-.655-1.533-.73-.205-.075-.354-.112-.504.112s-.58.729-.711.879-.262.168-.486.056-.947-.349-1.804-1.113c-.667-.595-1.117-1.329-1.248-1.554s-.014-.346.099-.458c.101-.1.224-.262.336-.393.112-.131.149-.224.224-.374s.038-.281-.019-.393c-.056-.113-.505-1.217-.692-1.666-.181-.435-.366-.377-.504-.383a9.65 9.65 0 0 0-.429-.008.826.826 0 0 0-.599.28c-.206.225-.785.767-.785 1.871s.804 2.171.916 2.321c.112.15 1.582 2.415 3.832 3.387.536.231.954.369 1.279.473.537.171 1.026.146 1.413.089.431-.064 1.327-.542 1.514-1.066.187-.524.187-.973.131-1.067-.056-.094-.207-.151-.43-.263"></path></svg>
                </div>
                <div class="text-lg text-green-800 font-semibold">
                    Order via WhatsApp.
                    <p class="text-xs text-black font-normal">Instant Checkout tanpa Ribet!</p>
                </div>
            </div>
            <div class="bg-white shadow-xl flex items-center justify-center gap-5 py-5">
                <div class="text-green-800 text-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" style="fill: rgb(0, 75, 0);transform: ;msFilter:;"><path d="M21.947 9.179a1.001 1.001 0 0 0-.868-.676l-5.701-.453-2.467-5.461a.998.998 0 0 0-1.822-.001L8.622 8.05l-5.701.453a1 1 0 0 0-.619 1.713l4.213 4.107-1.49 6.452a1 1 0 0 0 1.53 1.057L12 18.202l5.445 3.63a1.001 1.001 0 0 0 1.517-1.106l-1.829-6.4 4.536-4.082c.297-.268.406-.686.278-1.065z"></path></svg>
                </div>
                <div class="text-lg text-green-800 font-semibold">
                    Mudah & Fast Response..
                    <p class="text-xs text-black font-normal">Pilih Produk › Checkout › Proses!</p>
                </div>
            </div>
        </div>
        @if ($banyak_dilihat->count() > 0)
            <div class="mt-10 mb-5 text-2xl font-semibold text-primary">
                Most viewed products
            </div>
            <div class="grid grid-cols-4 gap-5">
                @foreach ($banyak_dilihat as $item)
                    <a href="{{ route('land.merchandise.read', $item->slug) }}" class="group">
                        <div class="w-full pb-[70%] bg-cover bg-center"
                            style="background-image: url('{{ asset('upload/' . $item->image) }}')">
                        </div>
                        <div class="pt-1">
                            <h4 class="text-lg group-hover:underline leading-tight max-h-[40px] overflow-clip">
                                {{ $item->nama }}</h4>
                            <p class="text-sm">
                                {{ substr(strip_tags($item->deskripsi), 0, 60) }}
                                {{ strlen(strip_tags($item->deskripsi)) > 60 ? '...' : '' }}
                            </p>
                            <h5 class="text-md font-semibold text-primary">
                                Rp. {{ number_format($item->harga) }}
                            </h5>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
        @if ($terakhir_ditambahkan->count() > 0)
            <div class="mt-10 mb-5 text-2xl font-semibold text-primary">
                Recently added products
            </div>
            <div class="grid grid-cols-4 gap-5">
                @foreach ($terakhir_ditambahkan as $item)
                    <a href="{{ route('land.merchandise.read', $item->slug) }}" class="group">
                        <div class="w-full pb-[70%] bg-cover bg-center"
                            style="background-image: url('{{ asset('upload/' . $item->image) }}')">
                        </div>
                        <div class="pt-1">
                            <h4 class="text-lg group-hover:underline leading-tight max-h-[40px] overflow-clip">
                                {{ $item->nama }}</h4>
                            <p class="text-sm">
                                {{ substr(strip_tags($item->deskripsi), 0, 60) }}
                                {{ strlen(strip_tags($item->deskripsi)) > 60 ? '...' : '' }}
                            </p>
                            <h5 class="text-md font-semibold text-primary">
                                Rp. {{ number_format($item->harga) }}
                            </h5>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
@endsection
