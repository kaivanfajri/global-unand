@extends('land.layout')
@section('content')
    {{-- Hero Header --}}
    <section class="relative pt-32 pb-20 overflow-hidden bg-gradient-to-b from-gray-50 to-white">
        {{-- Decorative background --}}
        <div class="absolute inset-0">
            <div class="absolute top-0 right-0 w-96 h-96 bg-secondary/10 rounded-full filter blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-teal/10 rounded-full filter blur-3xl"></div>
        </div>

        <div class="relative container mx-auto px-4 md:px-6 lg:px-8 max-w-6xl">
            <div class="text-center" data-aos="fade-up">
                <span class="px-4 py-2 bg-primary/5 text-primary rounded-full text-sm font-semibold inline-block mb-6">
                    <i class="fa fa-newspaper-o mr-2"></i> Stay Updated
                </span>
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-serif font-bold text-primary mb-6">
                    News & Information
                </h1>
                <div class="gradient-divider mx-auto mb-8"></div>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Berita terkini dan informasi penting seputar UNAND dan alumni
                </p>
            </div>
        </div>
    </section>

    {{-- News List --}}
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-6xl">
            <div class="space-y-6">
                @foreach ($news as $i => $item)
                    <a href="{{ '/berita/' . $item->slug }}" class="block">
                        <article class="news-card-modern group" data-aos="fade-up" data-aos-delay="{{ $i * 50 }}">
                            <div class="flex flex-col md:flex-row">
                                {{-- Image --}}
                                <div class="w-full md:w-80 h-64 md:h-56 flex-shrink-0 overflow-hidden">
                                    <img src="{{ '/thumbnail/' . $item->thumbnail }}" 
                                         alt="{{ $item->title }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                </div>

                                {{-- Content --}}
                                <div class="flex-1 p-6 md:p-8 flex flex-col justify-between">
                                    {{-- Top section --}}
                                    <div>
                                        {{-- Meta info --}}
                                        <div class="flex flex-wrap items-center gap-4 mb-4">
                                            <span class="px-3 py-1 bg-teal/10 text-teal text-xs font-bold rounded-full">
                                                Berita
                                            </span>
                                            <div class="flex items-center gap-2 text-sm text-gray-500">
                                                <i class="fa fa-calendar"></i>
                                                <span>{{ \Carbon\Carbon::parse($item->tanggal)->format('M d, Y') }}</span>
                                            </div>
                                            <div class="flex items-center gap-2 text-sm text-gray-500">
                                                <i class="fa fa-clock-o"></i>
                                                <span>{{ \Carbon\Carbon::parse($item->tanggal)->format('h:i A') }}</span>
                                            </div>
                                        </div>

                                        {{-- Title --}}
                                        <h2 class="text-2xl md:text-3xl font-serif font-bold text-primary mb-3 line-clamp-2 group-hover:text-teal transition-colors">
                                            <span class="news-title-underline">
                                                {{ $item->title }}
                                            </span>
                                        </h2>

                                        {{-- Excerpt --}}
                                        <p class="text-gray-600 leading-relaxed line-clamp-3 mb-4">
                                            {{ Str::limit(strip_tags($item->kontent), 200) }}
                                        </p>
                                    </div>

                                    {{-- Bottom section --}}
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-500">
                                            By <span class="font-semibold text-primary">Humas UNAND</span>
                                        </span>
                                        <span class="flex items-center gap-2 text-teal font-semibold text-sm group-hover:text-primary transition-colors">
                                            Read More
                                            <i class="fa fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </a>
                @endforeach
            </div>

            {{-- Pagination --}}
            @php
                $total_pages = ceil($total_beritas / $per_page);
                $page = request()->input('page', 1);
                $page = max(1, min($page, $total_pages));
                $paginationRange = 2;
                $startPage = max(1, $page - $paginationRange);
                $endPage = min($total_pages, $page + $paginationRange);
            @endphp

            @if ($total_pages > 1)
                <div class="mt-16" data-aos="fade-up">
                    {{-- Result count --}}
                    <div class="text-center mb-8">
                        <p class="text-gray-600">
                            Showing <span class="font-bold text-primary">{{ ($page - 1) * $per_page + 1 }}</span> to
                            <span class="font-bold text-primary">{{ min($page * $per_page, $total_beritas) }}</span> of
                            <span class="font-bold text-primary">{{ $total_beritas }}</span> results
                        </p>
                    </div>

                    {{-- Page numbers --}}
                    <div class="flex items-center justify-center gap-2 flex-wrap">
                        {{-- Previous button --}}
                        @if ($page > 1)
                            <a href="{{ request()->fullUrlWithQuery(['page' => $page - 1]) }}" 
                               class="pagination-btn">
                                <i class="fa fa-chevron-left"></i>
                            </a>
                        @else
                            <span class="pagination-btn pagination-btn--disabled">
                                <i class="fa fa-chevron-left"></i>
                            </span>
                        @endif

                        {{-- First Page --}}
                        @if ($startPage > 1)
                            <a href="{{ request()->fullUrlWithQuery(['page' => 1]) }}" 
                               class="pagination-btn">1</a>
                            @if ($startPage > 2)
                                <span class="px-4 py-3 text-gray-400">...</span>
                            @endif
                        @endif

                        {{-- Page Number Links --}}
                        @for ($i = $startPage; $i <= $endPage; $i++)
                            @if ($i == $page)
                                <span class="pagination-btn pagination-btn--active">{{ $i }}</span>
                            @else
                                <a href="{{ request()->fullUrlWithQuery(['page' => $i]) }}" 
                                   class="pagination-btn">{{ $i }}</a>
                            @endif
                        @endfor

                        {{-- Last Page --}}
                        @if ($endPage < $total_pages)
                            @if ($endPage < $total_pages - 1)
                                <span class="px-4 py-3 text-gray-400">...</span>
                            @endif
                            <a href="{{ request()->fullUrlWithQuery(['page' => $total_pages]) }}" 
                               class="pagination-btn">{{ $total_pages }}</a>
                        @endif

                        {{-- Next button --}}
                        @if ($page < $total_pages)
                            <a href="{{ request()->fullUrlWithQuery(['page' => $page + 1]) }}" 
                               class="pagination-btn">
                                <i class="fa fa-chevron-right"></i>
                            </a>
                        @else
                            <span class="pagination-btn pagination-btn--disabled">
                                <i class="fa fa-chevron-right"></i>
                            </span>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
