@extends('land.layout')
@section('content')
    {{-- Hero Header --}}
    <section class="relative pt-32 pb-20 overflow-hidden bg-gradient-to-b from-gray-50 to-white">
        <div class="absolute inset-0">
            <div class="absolute top-0 right-0 w-96 h-96 bg-secondary/10 rounded-full filter blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-teal/10 rounded-full filter blur-3xl"></div>
        </div>

        <div class="relative container mx-auto px-4 md:px-6 lg:px-8 max-w-7xl">
            <div class="text-center" data-aos="fade-up">
                <span class="px-4 py-2 bg-primary/5 text-primary rounded-full text-sm font-semibold inline-block mb-6">
                    <i class="fa fa-trophy mr-2"></i> Alumni Achievement
                </span>
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-serif font-bold text-primary mb-6">
                    Success Stories
                </h1>
                <div class="gradient-divider mx-auto mb-8"></div>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Inspirasi dari perjalanan sukses para alumni UNAND yang menginspirasi
                </p>
            </div>
        </div>
    </section>

    {{-- Stories List --}}
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-6xl">
            <div class="space-y-8">
                @foreach ($story as $i => $item)
                    <a href="{{ route('land.story.read', $item->slug) }}" class="block">
                        <article class="story-card group" data-aos="fade-up" data-aos-delay="{{ $i * 100 }}">
                            <div class="flex flex-col md:flex-row gap-8 p-6 bg-white rounded-3xl border border-gray-200 hover:border-teal/30 hover:shadow-xl transition-all duration-300">
                                {{-- Image --}}
                                <div class="w-full md:w-72 h-64 md:h-auto flex-shrink-0 overflow-hidden rounded-2xl">
                                    <img src="{{ asset('upload/' . $item->image) }}" 
                                         alt="{{ $item->judul }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                </div>

                                {{-- Content --}}
                                <div class="flex-1 flex flex-col justify-between">
                                    <div>
                                        {{-- Category Badge --}}
                                        <div class="flex items-center gap-3 mb-4">
                                            <span class="px-3 py-1 bg-secondary/20 text-primary rounded-full text-xs font-bold">
                                                <i class="fa fa-star mr-1"></i> Success Story
                                            </span>
                                            <div class="flex items-center gap-2 text-sm text-gray-500">
                                                <i class="fa fa-calendar"></i>
                                                <span>{{ \Carbon\Carbon::parse($item->tanggal_publish)->format('M d, Y') }}</span>
                                            </div>
                                        </div>

                                        {{-- Title --}}
                                        <h3 class="text-2xl md:text-3xl font-bold text-primary mb-4 group-hover:text-teal transition-colors line-clamp-2">
                                            {{ $item->judul }}
                                        </h3>

                                        {{-- Excerpt --}}
                                        <p class="text-gray-600 leading-relaxed line-clamp-3 mb-4">
                                            {{ Str::limit(strip_tags(html_entity_decode($item->konten)), 200) }}
                                        </p>
                                    </div>

                                    {{-- Read More --}}
                                    <span class="inline-flex items-center gap-2 text-teal font-semibold group-hover:gap-3 transition-all">
                                        Read Full Story
                                        <i class="fa fa-arrow-right"></i>
                                    </span>
                                </div>
                            </div>
                        </article>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="py-20 bg-gradient-to-r from-primary to-teal text-white">
        <div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-4xl text-center">
            <div data-aos="fade-up">
                <i class="fa fa-quote-left text-5xl text-secondary/50 mb-6"></i>
                <h2 class="text-4xl md:text-5xl font-bold mb-6">
                    Punya Kisah Sukses untuk Dibagikan?
                </h2>
                <p class="text-xl text-gray-200 mb-8">
                    Bagikan perjalanan karir Anda dan jadilah inspirasi bagi generasi alumni berikutnya
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="mailto:alumni@unand.ac.id" class="px-8 py-4 bg-secondary text-primary font-bold rounded-full hover:shadow-xl transition-all inline-block">
                        <i class="fa fa-paper-plane mr-2"></i> Share Your Story
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
