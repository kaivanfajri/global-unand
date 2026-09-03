@extends('land.layout')
{{-- 
    LEGACY NOTE: Donation Page (formerly "Wakaf")
    - Display: "Donasi" (Donation)
    - Route: land.wakaf (unchanged for SEO & backward compatibility)
    - Database: 'wakafs' table, 'nominal_wakaf' column (internal structure unchanged)
    - Model: App\Models\Wakaf (unchanged)
    - Folder: public/upload/wakaf_fotos/ (unchanged)
    
    This is a display-only change (soft change) to align with modern terminology.
    All internal references remain "wakaf" for system stability.
--}}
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
                    <i class="fa fa-heart mr-2"></i> Alumni Giving Back
                </span>
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-serif font-bold text-primary mb-6">
                    Top Donatur Alumni
                </h1>
                <div class="gradient-divider mx-auto mb-8"></div>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Apresiasi kepada alumni yang telah berkontribusi untuk almamater tercinta
                </p>
            </div>
        </div>
    </section>

    {{-- Stats Section --}}
    <section class="py-8 bg-white border-b border-gray-200">
        <div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-4xl">
            <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                <div class="text-center" data-aos="fade-up">
                    <div class="text-4xl md:text-5xl font-bold text-primary mb-2">{{ $wakafs->count() }}</div>
                    <div class="text-gray-600">Total Donatur</div>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-4xl md:text-5xl font-bold text-teal mb-2">
                        {{-- Variable name $wakafs & nominal_wakaf kept for backward compatibility --}}
                        Rp {{ number_format($wakafs->sum('nominal_wakaf'), 0, ',', '.') }}
                    </div>
                    <div class="text-gray-600">Total Donasi</div>
                </div>
                <div class="text-center col-span-2 md:col-span-1" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-4xl md:text-5xl font-bold text-secondary mb-2">
                        <i class="fa fa-heart text-red-500"></i>
                    </div>
                    <div class="text-gray-600">Terima Kasih!</div>
                </div>
            </div>
        </div>
    </section>

    {{-- Top 3 Podium --}}
    <section class="py-16 bg-gradient-to-b from-white to-gray-50">
        <div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-4xl">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-primary mb-4">Top 3 Donatur</h2>
            </div>

            @php
                $topThree = $wakafs->take(3);
            @endphp

            <div class="flex justify-center items-end gap-4 md:gap-8 mb-12">
                {{-- 2nd Place --}}
                @if($topThree->count() >= 2)
                    <div class="donor-podium donor-podium--silver order-1" data-aos="fade-up" data-aos-delay="100">
                        <div class="relative">
                            <img src="{{ asset('upload/wakaf_fotos/' . $topThree[1]->foto) }}" 
                                 alt="{{ $topThree[1]->nama }}"
                                 class="w-20 h-20 md:w-24 md:h-24 rounded-full mx-auto mb-3 object-cover border-4 border-gray-300 shadow-lg">
                            <span class="absolute -top-2 -right-2 w-8 h-8 bg-gray-400 text-white rounded-full flex items-center justify-center font-bold text-sm shadow-lg">2</span>
                        </div>
                        <h4 class="font-bold text-primary text-center mb-1 line-clamp-1">{{ $topThree[1]->nama }}</h4>
                        <p class="text-sm text-gray-600 text-center mb-2 line-clamp-1">{{ $topThree[1]->instansi }}</p>
                        <div class="text-lg font-bold text-teal text-center">
                            Rp {{ number_format($topThree[1]->nominal_wakaf, 0, ',', '.') }}
                        </div>
                        <div class="h-32 bg-gradient-to-t from-gray-300 to-gray-200 rounded-t-xl mt-4"></div>
                    </div>
                @endif

                {{-- 1st Place --}}
                @if($topThree->count() >= 1)
                    <div class="donor-podium donor-podium--gold order-2" data-aos="fade-up">
                        <div class="relative">
                            <div class="absolute -top-6 left-1/2 -translate-x-1/2">
                                <i class="fa fa-crown text-3xl text-secondary"></i>
                            </div>
                            <img src="{{ asset('upload/wakaf_fotos/' . $topThree[0]->foto) }}" 
                                 alt="{{ $topThree[0]->nama }}"
                                 class="w-24 h-24 md:w-32 md:h-32 rounded-full mx-auto mb-3 object-cover border-4 border-secondary shadow-xl">
                            <span class="absolute -top-2 -right-2 w-10 h-10 bg-secondary text-primary rounded-full flex items-center justify-center font-bold shadow-lg">1</span>
                        </div>
                        <h4 class="font-bold text-primary text-center text-lg mb-1 line-clamp-1">{{ $topThree[0]->nama }}</h4>
                        <p class="text-sm text-gray-600 text-center mb-2 line-clamp-1">{{ $topThree[0]->instansi }}</p>
                        <div class="text-xl font-bold text-teal text-center">
                            Rp {{ number_format($topThree[0]->nominal_wakaf, 0, ',', '.') }}
                        </div>
                        <div class="h-40 bg-gradient-to-t from-secondary to-yellow-300 rounded-t-xl mt-4"></div>
                    </div>
                @endif

                {{-- 3rd Place --}}
                @if($topThree->count() >= 3)
                    <div class="donor-podium donor-podium--bronze order-3" data-aos="fade-up" data-aos-delay="200">
                        <div class="relative">
                            <img src="{{ asset('upload/wakaf_fotos/' . $topThree[2]->foto) }}" 
                                 alt="{{ $topThree[2]->nama }}"
                                 class="w-20 h-20 md:w-24 md:h-24 rounded-full mx-auto mb-3 object-cover border-4 border-amber-600 shadow-lg">
                            <span class="absolute -top-2 -right-2 w-8 h-8 bg-amber-600 text-white rounded-full flex items-center justify-center font-bold text-sm shadow-lg">3</span>
                        </div>
                        <h4 class="font-bold text-primary text-center mb-1 line-clamp-1">{{ $topThree[2]->nama }}</h4>
                        <p class="text-sm text-gray-600 text-center mb-2 line-clamp-1">{{ $topThree[2]->instansi }}</p>
                        <div class="text-lg font-bold text-teal text-center">
                            Rp {{ number_format($topThree[2]->nominal_wakaf, 0, ',', '.') }}
                        </div>
                        <div class="h-24 bg-gradient-to-t from-amber-600 to-amber-400 rounded-t-xl mt-4"></div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Other Donors Leaderboard --}}
    @if($wakafs->count() > 3)
        <section class="py-16 bg-white">
            <div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-4xl">
                <div class="text-center mb-12" data-aos="fade-up">
                    <h2 class="text-3xl font-bold text-primary mb-4">Leaderboard Donatur</h2>
                </div>

                <div class="bg-gray-50 rounded-3xl p-6 md:p-8" data-aos="fade-up">
                    <div class="space-y-4">
                        @foreach ($wakafs->skip(3) as $wakaf)
                            <div class="donor-row flex items-center gap-4 p-4 bg-white rounded-2xl border border-gray-200 hover:border-teal/30 hover:shadow-lg transition-all">
                                {{-- Rank --}}
                                <div class="w-12 h-12 flex-shrink-0 bg-gradient-to-br from-primary to-teal text-white rounded-xl flex items-center justify-center font-bold">
                                    {{ $loop->iteration + 3 }}
                                </div>

                                {{-- Photo --}}
                                <img src="{{ asset('upload/wakaf_fotos/' . $wakaf->foto) }}" 
                                     alt="{{ $wakaf->nama }}"
                                     class="w-12 h-12 rounded-full object-cover border-2 border-gray-200 flex-shrink-0">

                                {{-- Info --}}
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-bold text-primary truncate">{{ $wakaf->nama }}</h4>
                                    <p class="text-sm text-gray-600 truncate">{{ $wakaf->instansi }}</p>
                                </div>

                                {{-- Amount --}}
                                <div class="text-right flex-shrink-0">
                                    <div class="font-bold text-teal">
                                        Rp {{ number_format($wakaf->nominal_wakaf, 0, ',', '.') }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- CTA Section --}}
    <section class="py-20 bg-gradient-to-r from-primary to-teal text-white">
        <div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-4xl text-center">
            <div data-aos="fade-up">
                <i class="fa fa-heart text-5xl text-secondary mb-6"></i>
                <h2 class="text-4xl md:text-5xl font-bold mb-6">
                    Berkontribusi untuk Almamater
                </h2>
                <p class="text-xl text-gray-200 mb-8">
                    Jadilah bagian dari gerakan alumni yang peduli terhadap kemajuan UNAND
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="mailto:alumni@unand.ac.id" class="px-8 py-4 bg-secondary text-primary font-bold rounded-full hover:shadow-xl transition-all inline-block">
                        <i class="fa fa-gift mr-2"></i> Mulai Berdonasi
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
