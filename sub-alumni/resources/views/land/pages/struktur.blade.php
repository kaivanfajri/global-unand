@extends('land.layout')
@section('content')
    {{-- Hero Header --}}
    <section class="relative pt-32 pb-16 overflow-hidden bg-gradient-to-b from-gray-50 to-white">
        <div class="absolute inset-0">
            <div class="absolute top-0 right-0 w-96 h-96 bg-secondary/10 rounded-full filter blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-teal/10 rounded-full filter blur-3xl"></div>
        </div>

        <div class="relative container mx-auto px-4 md:px-6 lg:px-8 max-w-6xl">
            <div class="text-center" data-aos="fade-up">
                <span class="px-4 py-2 bg-primary/5 text-primary rounded-full text-sm font-semibold inline-block mb-6">
                    <i class="fa fa-sitemap mr-2"></i> Struktur Organisasi
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold text-primary mb-6">
                    Pengurus IKA UNAND
                </h1>
                <div class="gradient-divider mx-auto mb-6"></div>
                <p class="text-lg text-gray-600 max-w-xl mx-auto">
                    Para pengurus yang menggerakkan Ikatan Keluarga Alumni UNAND
                </p>
            </div>
        </div>
    </section>

    {{-- Organization Structure --}}
    <section class="py-12 bg-white">
        <div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-6xl">
            @php
                $urutan = ["Ketua Yayasan", "Ketua Komite", "Rektor", "Wakil Rektor", "Dekan", "Wakil Dekan", "Ketua", "Wakil Ketua", "Sekretaris", "Bendahara", "Kepala", "Staf"];
                
                $struktur = $struktur->sortBy(function ($item) use ($urutan) {
                    return array_search(strtolower($item->jabatan), array_map('strtolower', $urutan));
                });
            @endphp

            @foreach ($urutan as $jabatan)
                @php
                    $members = $struktur->filter(function($item) use ($jabatan) {
                        return strpos($item->jabatan, $jabatan) === 0;
                    });
                @endphp

                @if($members->count() > 0)
                    <div class="mb-12" data-aos="fade-up">
                        {{-- Section Header --}}
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 bg-gradient-to-br from-primary to-teal rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fa fa-users text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl md:text-3xl font-bold text-primary">{{ $jabatan }}</h2>
                                <p class="text-sm text-gray-500">{{ $members->count() }} orang</p>
                            </div>
                        </div>

                        {{-- Members Grid - Responsive --}}
                        @if($members->count() == 1)
                            {{-- Single member - centered --}}
                            <div class="flex justify-center">
                                @foreach ($members as $member)
                                    <div class="w-full max-w-xs" data-aos="fade-up">
                                        <div class="bg-white rounded-2xl p-6 border border-gray-200 hover:border-teal/30 hover:shadow-lg transition-all text-center">
                                            <img src="{{ asset('upload/' . $member->foto) }}" 
                                                 alt="{{ $member->nama }}"
                                                 class="w-28 h-28 rounded-full object-cover mx-auto mb-4 border-4 border-gray-100">
                                            <h3 class="text-lg font-bold text-primary mb-1">{{ $member->nama }}</h3>
                                            <p class="text-sm text-gray-500">{{ $member->jabatan }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @elseif($members->count() == 2)
                            {{-- Two members - centered row --}}
                            <div class="flex flex-wrap justify-center gap-6">
                                @foreach ($members as $member)
                                    <div class="w-full sm:w-auto sm:max-w-xs" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                                        <div class="bg-white rounded-2xl p-6 border border-gray-200 hover:border-teal/30 hover:shadow-lg transition-all text-center">
                                            <img src="{{ asset('upload/' . $member->foto) }}" 
                                                 alt="{{ $member->nama }}"
                                                 class="w-24 h-24 rounded-full object-cover mx-auto mb-4 border-4 border-gray-100">
                                            <h3 class="text-base font-bold text-primary mb-1">{{ $member->nama }}</h3>
                                            <p class="text-sm text-gray-500">{{ $member->jabatan }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            {{-- Multiple members - grid --}}
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                                @foreach ($members as $member)
                                    <div class="group" data-aos="fade-up" data-aos-delay="{{ $loop->index * 30 }}">
                                        <div class="bg-white rounded-xl p-4 border border-gray-200 hover:border-teal/30 hover:shadow-lg transition-all text-center h-full">
                                            <img src="{{ asset('upload/' . $member->foto) }}" 
                                                 alt="{{ $member->nama }}"
                                                 class="w-20 h-20 rounded-full object-cover mx-auto mb-3 border-3 border-gray-100 group-hover:border-teal/50 transition-all">
                                            <h3 class="text-sm font-bold text-primary mb-1 line-clamp-2 group-hover:text-teal transition-colors">{{ $member->nama }}</h3>
                                            <p class="text-xs text-gray-500 line-clamp-1">{{ $member->jabatan }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Divider between sections --}}
                    @if(!$loop->last)
                        <hr class="border-gray-200 mb-12">
                    @endif
                @endif
            @endforeach
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="py-16 bg-gradient-to-r from-primary to-teal text-white">
        <div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-4xl text-center">
            <div data-aos="fade-up">
                <i class="fa fa-users text-4xl text-secondary mb-4"></i>
                <h2 class="text-3xl md:text-4xl font-bold mb-4">
                    Bergabunglah Bersama Kami
                </h2>
                <p class="text-lg text-gray-200 mb-6">
                    Jadilah bagian dari keluarga besar alumni UNAND
                </p>
                <a href="{{ route('land.home') }}" class="inline-block px-8 py-4 bg-secondary text-primary font-bold rounded-full hover:shadow-xl transition-all">
                    <i class="fa fa-home mr-2"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>
@endsection
