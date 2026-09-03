@extends('User.Layout.index')
@section('title', 'Berita')
@section('content')

    <main>
        @foreach ($eventupcoming as $data)
            @if ($data->tgl > now())
                <div class="bg-hijau-unand">
                    <div class="sm:flex sm:grid-cols-2 gap-5 py-8 px-4 sm:px-14">
                        <div class="w-full sm:w-3/4 p-4 text-white text-xs">
                            <h1 class="mb-4 text-xl font-bold text-white">Upcoming Event</h1>
                            <h1 class="text-5xl mb-2 font-bold text-white" id="countdownPlaceholder">{{ $data->tgl }}</h1>
                            <p class="text-xs font-semibold text-slate-300 mb-8">{{ date('d F Y', strtotime($data->tgl)) }}
                            </p>
                            <h1 class="text-xl font-semibold text-yellow">{{ $data->title }}</h1>
                            <p class="mt-2 mb-4 text-xs text-white"> {!! \Illuminate\Support\Str::limit($data->kontent, 150, '...') !!}</p>
                            <div class="mt-8"><a
                                    class="mt-4 rounded bg-white px-4 py-2 text-xs font-bold text-hijau-unand hover:bg-slate-100"
                                    href="{{ route('detailevents', $data->slug) }}">View Event</a></div>
                        </div>
                        <div class="w-full sm:w-1/3 p-4">
                            <img src="{{ "/thumbnail/". $data->thumbnail }}" alt=""
                                class="pb-2 w-full">
                        </div>
                    </div>
                </div>
            @else
            @endif
        @endforeach
        <div class="rounded-3xl mx-4 xl:mx-auto p-4 lg:p-10 my-10 xl:container bg-white shadow-md">
            <div class="flex flex-col md:flex-row justify-between gap-8">
                <div class="flex flex-col gap-8 xl:w-3/5">
                    <div class="flex flex-col gap-2">
                        <h2 class="uppercase text-yellow text-3xl font-semibold">Berita Terkini</h2>
                        <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6"
                            fill="none">
                            <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round" />
                        </svg>
                    </div>
                    <div class="w-full">
                        <div class="grid grid-cols-2 grid-rows-2 gap-8">
                            @foreach ($beritapaginate as $data)
                                <div>
                                    <img src="{{ "/thumbnail/". $data->thumbnail }}" alt=""
                                        class="pb-2 aspect-video object-cover bg-cover bg-center">
                                    <div class="h-20 overflow-hidden mb-2">
                                        <a href="{{ "/berita/" . $data->slug }}">
                                            <h5 class="font-semibold text-lg pb-1">
                                                {{ ucwords(strtolower($data->title)) }}</h5>
                                        </a>
                                        <p class="text-xs md:text-sm text-[#008b4b] font-bold">
                                            {{ date('d F Y', strtotime($data->tanggal)) }}</p>
                                    </div>
                                    <p class="text-sm">
                                        {{ $data->kontent }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                        <div class="w-full text-base h-10 mt-10">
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
                    <div class="w-full text-base h-10">
                        {{-- {{ $beritapaginate->links() }} --}}
                    </div>
                </div>
                <div class="flex flex-col gap-8 w-full md:w-2/5">
                    <div class="flex flex-col gap-2">
                        <h2 class="uppercase text-yellow text-3xl font-semibold">Berita Populer</h2>
                        <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6"
                            fill="none">
                            <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round" />
                        </svg>
                    </div>
                    <div class="flex flex-col gap-4">
                        @foreach ($beritaviews as $data)
                            <div class="flex flex-row gap-4">
                                <img src="{{ "/thumbnail/". $data->thumbnail }}"
                                    class="aspect-video rounded w-full md:w-40 h-24 object-cover bg-cover bg-center">
                                <div class="flex flex-col gap-2">
                                    <a href="{{ "/berita/" . $data->slug }}">
                                        <h5 class="font-semibold text-base">{{ ucwords(strtolower($data->title)) }}</h5>
                                    </a>
                                    <p class=" text-xs">{{ date('d F Y', strtotime($data->tanggal)) }}</p>
                                    <!--<p class="font-normal text-sm">{{ $data->kontent }}...</p>-->
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script>
        $(document).ready(function() {
            var dateString = $("#countdownPlaceholder").text();
            var targetDate = new Date(dateString).getTime();

            var x = setInterval(function() {
                var now = new Date().getTime();
                var distance = targetDate - now;

                var days = Math.floor(distance / (1000 * 60 * 60 * 24));
                var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                var seconds = Math.floor((distance % (1000 * 60)) / 1000);

                var countdownText =
                    ('0' + days).slice(-2) + ":" +
                    ('0' + hours).slice(-2) + ":" +
                    ('0' + minutes).slice(-2) + ":" +
                    ('0' + seconds).slice(-2);

                $("#countdownPlaceholder").text(countdownText);

                if (distance < 0) {
                    clearInterval(x);
                    $("#countdownPlaceholder").text("Event Sedang Berlangsung!");
                }
            }, 1000); // Perbarui setiap 1 detik
        });
    </script>
@endsection
