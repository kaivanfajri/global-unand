@extends('landing_page.welcome')

@section('title')
    News
@endsection

@section('content')
    <main>
        <div
            class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-50 bg-[url({{ asset('/') }}images/unand7.png)] object-cover bg-cover bg-center">
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-semibold flex items-center justify-center text-hijau-unand">News
            </h1>
        </div>

        <div class="rounded-3xl mx-4 xl:mx-auto p-4 lg:p-10 my-10 xl:container bg-white shadow-md">
            <div class="flex flex-col md:flex-row justify-between gap-4 md:gap-8">
                <div class="flex flex-col gap-8 w-full md:w-3/5">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none">
                            <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round" />
                        </svg>
                        <h2 class="uppercase py-4 text-yellow text-3xl font-semibold">Berita Terkini</h2>
                    </div>
                    <div class="w-full">
                        <div class="grid grid-cols-2 grid-rows-2 gap-8">
                            @foreach ($beritas as $data)
                                <div>
                                    <a href="{{ "/berita/". $data->slug }}">
                                        <img src="/thumbnail/{{ $data->thumbnail }}" alt=""
                                            class="pb-2 aspect-video bg-cover bg-center">
                                        <div class="h-20 overflow-hidden">
                                            <h5
                                                class="font-medium text-base md:text-lg pb-1 overflow-hidden line-clamp-2 overflow-ellipsis">
                                                {{ $data->title }} </h5>
                                            <p class="text-xs md:text-sm" style="color: #008b4b; font-weight: bold;">
                                                {{ TglJam($data->tanggal) }}</p>
                                        </div>
                                        <p class="text-sm">
                                            {{ $data->kontent }}
                                        </p>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="w-full text-base h-10">
                        <div>
                            @php
                                $total_pages = ceil($total_beritas / $per_page);
                                $page = request()->input('page', 1);
                                $page = max(1, min($page, $total_pages));
                                $paginationRange = 2; // How many pages to show around the current page

                                $startPage = max(1, $page - $paginationRange);
                                $endPage = min($total_pages, $page + $paginationRange);
                            @endphp

                            @if ($total_pages > 1)
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">
                                        Showing {{ ($page - 1) * $per_page + 1 }} to {{ min($page * $per_page, $total_beritas) }} of {{ $total_beritas }} results
                                    </span>

                                    <ul class="inline-flex items-center space-x-1 mt-2">
                                        {{-- Previous Page Link --}}
                                        @if ($page > 1)
                                            <li>
                                                <a href="{{ request()->fullUrlWithQuery(['page' => $page - 1]) }}" class="px-3 py-1 border border-gray-300 rounded-l-md hover:bg-gray-200">
                                                    &lsaquo;
                                                </a>
                                            </li>
                                        @endif

                                        {{-- First Page Link --}}
                                        @if ($startPage > 1)
                                            <li>
                                                <a href="{{ request()->fullUrlWithQuery(['page' => 1]) }}" class="px-3 py-1 border border-gray-300 hover:bg-gray-200">
                                                    1
                                                </a>
                                            </li>
                                            @if ($startPage > 2)
                                                <li>
                                                    <span class="px-3 py-1">...</span>
                                                </li>
                                            @endif
                                        @endif

                                        {{-- Page Number Links --}}
                                        @for ($i = $startPage; $i <= $endPage; $i++)
                                            <li>
                                                @if ($i == $page)
                                                    <span class="px-3 py-1 border border-gray-300 bg-gray-300">{{ $i }}</span>
                                                @else
                                                    <a href="{{ request()->fullUrlWithQuery(['page' => $i]) }}" class="px-3 py-1 border border-gray-300 hover:bg-gray-200">
                                                        {{ $i }}
                                                    </a>
                                                @endif
                                            </li>
                                        @endfor

                                        {{-- Last Page Link --}}
                                        @if ($endPage < $total_pages)
                                            @if ($endPage < $total_pages - 1)
                                                <li>
                                                    <span class="px-3 py-1">...</span>
                                                </li>
                                            @endif
                                            <li>
                                                <a href="{{ request()->fullUrlWithQuery(['page' => $total_pages]) }}" class="px-3 py-1 border border-gray-300 hover:bg-gray-200">
                                                    {{ $total_pages }}
                                                </a>
                                            </li>
                                        @endif

                                        {{-- Next Page Link --}}
                                        @if ($page < $total_pages)
                                            <li>
                                                <a href="{{ request()->fullUrlWithQuery(['page' => $page + 1]) }}" class="px-3 py-1 border border-gray-300 rounded-r-md hover:bg-gray-200">
                                                    &rsaquo;
                                                </a>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
                <div class="flex flex-col gap-8 w-full md:w-2/5">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6"
                            fill="none">
                            <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round" />
                        </svg>
                        <h2 class="uppercase py-4 text-yellow text-3xl font-semibold">Berita Populer</h2>
                    </div>
                    <div class="flex flex-col gap-4">
                        @foreach ($news_populer as $n => $isi_news)
                            <div class="flex flex-col md:flex-row gap-4">
                                <img src="/thumbnail/{{ $isi_news->thumbnail }}"
                                    class="aspect-video rounded w-full md:w-40 h-24 object-cover bg-cover bg-center">
                                <a href="{{ "/berita/". $isi_news->slug }}">
                                    <div class="flex flex-col gap-1 sm:gap-2">
                                        <h5 class="font-medium text-base">{{ $isi_news->title }}</h5>
                                        <p class="font-normal text-sm">{{ TglJam($isi_news->tanggal) }}</p>
                                    </div>
                                </a>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
