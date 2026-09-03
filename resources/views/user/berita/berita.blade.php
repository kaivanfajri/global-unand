@extends('user.layout.index')
@section('title', 'Berita')
@section('content')
    <main>
        <div class="bg-[url({{ '/images/unand2.png' }})] sm:bg-white object-cover bg-cover bg-center">
            <div class="py-8 sm:py-12 flex flex-col gap-8 md:gap-16">
                <div class="container flex flex-col gap-8 md:gap-16">
                    <h1
                        class="font-semibold text-2xl sm:text-4xl xl:text-5xl text-hijau-unand flex items-center justify-center gap-2 my-36">
                        Berita</h1>
                </div>
            </div>
        </div>
        <div class="rounded-3xl mx-4 xl:mx-auto p-4 lg:p-10 my-10 xl:container bg-white shadow-md">
            <div class="flex flex-col md:flex-row justify-between gap-8">
                <div class="flex flex-col gap-8 w-full md:w-3/5">
                    <div class="flex flex-col gap-2">
                        <h2 class="uppercase text-yellow text-3xl font-semibold">
                            {{ $beritanamakategoris->nama_kategori ?? '' }}
                        </h2>
                        <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6"
                            fill="none">
                            <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round" />
                        </svg>
                    </div>
                    <div class="w-full">
                        <div class="grid grid-cols-2 grid-rows-2 gap-8">
                            @foreach ($beritakategoripaginate as $data)
                                <div>
                                    <img src="{{ url('thumbnail', $data->thumbnail) }}" alt=""
                                        class="pb-2 aspect-video object-cover bg-cover bg-center">
                                    <div class="mb-2">
                                        <a href="{{ route('detailberita', $data->slug) }}"
                                            class="font-semibold text-lg pb-1 text-black">{{ $data->title }}
                                        </a>
                                        <p class="text-xs md:text-sm text-[#008b4b] font-bold">
                                            {{ date('d F Y', strtotime($data->tanggal)) }}
                                        </p>
                                    </div>
                                    <p class="text-sm text-black">
                                        {{ Str::limit(strip_tags(html_entity_decode($data->kontent)), 150) }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="w-full text-base h-10">
                        {{ $beritakategoripaginate->links() }}
                    </div>
                </div>
                <div class="flex flex-col gap-8 w-full md:w-2/5">
                    <div class="flex flex-col gap-2">
                        <h2 class="uppercase text-yellow text-3xl font-semibold">{{ $beritanamakategoris->nama_kategori ?? '' }}
                            Populer
                        </h2>
                        <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6"
                            fill="none">
                            <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round" />
                        </svg>
                    </div>
                    <div class="flex flex-col gap-4">
                        @foreach ($newspopuler1 as $data)
                            <div class="flex flex-col md:flex-row gap-4">
                                <img src="{{ url('thumbnail/' . $data->thumbnail) }}"
                                    class="aspect-video rounded object-cover bg-cover bg-center w-[150px] h-[110px]">
                                <div class="flex flex-col flex-1">
                                    <a href="{{ route('detailberita', $data->slug) }}">
                                        <h6 class="font-medium text-lg pb-1 line-clamp-2 text-ellipsis text-black">
                                            {{ $data->title }}
                                        </h6>
                                    </a>
                                    <p class="text-sm">{{ date('d F Y', strtotime($data->tanggal)) }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </main>

@endsection
