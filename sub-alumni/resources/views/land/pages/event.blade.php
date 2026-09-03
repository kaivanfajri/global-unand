@extends('land.layout')
@section('content')
    {{-- Hero Header --}}
    <section class="relative pt-32 pb-20 overflow-hidden bg-gradient-to-b from-gray-50 to-white">
        {{-- Decorative background --}}
        <div class="absolute inset-0">
            <div class="absolute top-0 right-0 w-96 h-96 bg-secondary/10 rounded-full filter blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-teal/10 rounded-full filter blur-3xl"></div>
        </div>

        <div class="relative container mx-auto px-4 md:px-6 lg:px-8 max-w-7xl">
            <div class="text-center" data-aos="fade-up">
                <span class="px-4 py-2 bg-primary/5 text-primary rounded-full text-sm font-semibold inline-block mb-6">
                    <i class="fa fa-calendar mr-2"></i> Alumni Activities
                </span>
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-serif font-bold text-primary mb-6">
                    Programs & Events
                </h1>
                <div class="gradient-divider mx-auto mb-8"></div>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Temukan berbagai acara dan program menarik untuk mempererat jaringan alumni UNAND
                </p>
            </div>
        </div>
    </section>

    {{-- Timeline Section --}}
    <section class="pb-20">
        <div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-5xl">
            @php
                $lastYear = '';
                $eventIndex = 0;
            @endphp
            
            @foreach ($event as $item)
                @php
                    $year = \Carbon\Carbon::parse($item->tanggal_dilaksanakan)->format('Y');
                    $month = \Carbon\Carbon::parse($item->tanggal_dilaksanakan)->format('M');
                    $day = \Carbon\Carbon::parse($item->tanggal_dilaksanakan)->format('d');
                @endphp

                {{-- Year Divider --}}
                @if ($lastYear != $year)
                    @php
                        $lastYear = $year;
                    @endphp
                    <div class="sticky top-24 z-10 mb-12" data-aos="fade-right">
                        <div class="flex items-center gap-6">
                            <div class="text-7xl md:text-8xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-primary to-teal">
                                {{ $year }}
                            </div>
                            <div class="flex-1 h-px bg-gradient-to-r from-teal/50 to-transparent"></div>
                        </div>
                    </div>
                @endif

                {{-- Event Card --}}
                <div class="event-timeline-item relative mb-8" data-aos="fade-up" data-aos-delay="{{ $eventIndex * 100 }}">
                    <a href="{{ route('land.event.read', $item->slug) }}" class="block">
                        <div class="flex gap-6 items-start group">
                            {{-- Date Box --}}
                            <div class="event-date-box flex-shrink-0">
                                <div class="w-24 h-24 bg-white rounded-2xl shadow-lg border border-gray-200 flex flex-col items-center justify-center relative overflow-hidden group-hover:border-teal transition-all">
                                    <div class="absolute inset-0 bg-gradient-to-br from-teal/10 to-secondary/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                    <div class="relative text-center">
                                        <div class="text-sm font-mono font-bold text-teal mb-1">
                                            {{ strtoupper($month) }}
                                        </div>
                                        <div class="text-3xl font-mono font-bold text-primary">
                                            {{ $day }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Event Card --}}
                            <div class="flex-1">
                                <div class="event-card relative rounded-3xl overflow-hidden bg-white shadow-lg hover:shadow-2xl transition-all duration-500">
                                    {{-- Background Image --}}
                                    <div class="relative h-64 md:h-72 overflow-hidden">
                                        <img src="{{ asset('upload/' . $item->thumbnail) }}" 
                                             alt="{{ $item->judul }}"
                                             class="w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-110 transition-all duration-700">
                                        
                                        {{-- Gradient Overlay --}}
                                        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-transparent opacity-90 group-hover:opacity-70 transition-opacity duration-500"></div>



                                        {{-- Content --}}
                                        <div class="absolute bottom-0 left-0 right-0 p-8">
                                            {{-- Organizer --}}
                                            <div class="text-secondary text-sm font-semibold mb-3 flex items-center gap-2">
                                                <div class="w-1.5 h-1.5 bg-secondary rounded-full"></div>
                                                {{ $item->pelaksana }}
                                            </div>

                                            {{-- Title --}}
                                            <h3 class="text-2xl md:text-3xl font-bold text-white mb-3 group-hover:text-secondary transition-colors line-clamp-2">
                                                {{ $item->judul }}
                                            </h3>

                                            {{-- Description --}}
                                            <p class="text-gray-200 mb-4 line-clamp-2">
                                                {{ Str::limit(strip_tags(html_entity_decode($item->deskripsi)), 150) }}
                                            </p>

                                            {{-- Meta Info --}}
                                            <div class="flex flex-wrap gap-4 text-sm text-gray-300">
                                                <div class="flex items-center gap-2">
                                                    <i class="fa fa-clock-o text-secondary"></i>
                                                    <span>{{ \Carbon\Carbon::parse($item->tanggal_dilaksanakan)->format('h:i A') }}</span>
                                                </div>
                                            </div>

                                            {{-- View Details Button --}}
                                            <div class="mt-6 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                                <span class="px-6 py-3 bg-white/10 backdrop-blur-md border border-white/30 text-white font-bold rounded-full hover:bg-white/20 transition-all inline-flex items-center gap-2">
                                                    View Details
                                                    <i class="fa fa-arrow-right"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                @php
                    $eventIndex++;
                @endphp
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-5xl mt-12 pb-12">
            @if ($event->hasPages())
                <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-center gap-2" data-aos="fade-up">
                    {{-- Previous Page Link --}}
                    @if ($event->onFirstPage())
                        <span aria-disabled="true" aria-label="@lang('pagination.previous')"
                             class="px-4 py-2 rounded-lg bg-gray-100 text-gray-400 cursor-not-allowed">
                            <i class="fa fa-chevron-left mr-1"></i> Prev
                        </span>
                    @else
                        <a href="{{ $event->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')"
                           class="px-4 py-2 rounded-lg bg-white border border-gray-200 text-gray-600 hover:bg-secondary hover:text-primary hover:border-secondary transition-all shadow-sm">
                            <i class="fa fa-chevron-left mr-1"></i> Prev
                        </a>
                    @endif

                    {{-- Pagination Elements --}}
                    <div class="hidden md:flex gap-2">
                        @foreach ($event->getUrlRange(1, $event->lastPage()) as $page => $url)
                            @if ($page == $event->currentPage())
                                <span aria-current="page" 
                                      class="w-10 h-10 flex items-center justify-center rounded-lg bg-primary text-white font-bold shadow-md">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" 
                                   class="w-10 h-10 flex items-center justify-center rounded-lg bg-white border border-gray-200 text-gray-600 hover:bg-secondary hover:text-primary hover:border-secondary transition-all shadow-sm font-medium">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    </div>

                    {{-- Next Page Link --}}
                    @if ($event->hasMorePages())
                        <a href="{{ $event->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')"
                           class="px-4 py-2 rounded-lg bg-white border border-gray-200 text-gray-600 hover:bg-secondary hover:text-primary hover:border-secondary transition-all shadow-sm">
                            Next <i class="fa fa-chevron-right ml-1"></i>
                        </a>
                    @else
                        <span aria-disabled="true" aria-label="@lang('pagination.next')"
                              class="px-4 py-2 rounded-lg bg-gray-100 text-gray-400 cursor-not-allowed">
                            Next <i class="fa fa-chevron-right ml-1"></i>
                        </span>
                    @endif
                </nav>
            @endif
        </div>
    </section>
@endsection
