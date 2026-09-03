@extends('land.layout')
@section('bodyClass', 'has-hero')
@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"
        integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"
        integrity="sha512-sMXtMNL1zRzolHYKEujM2AqCLUR9F2C4/05cdbxjjLSRvMQIciEPCQZo++nk7go3BtSuK9kfa/s+a4f4i5pLkw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    {{-- Immersive Hero Section --}}
    <section class="immersive-hero" id="hero-carousel">
        @php
            $limited_event = $upcoming_event->take(3);
        @endphp
        
        {{-- Background Slides --}}
        @foreach ($limited_event as $i => $item)
            <div class="immersive-hero__slide {{ $i === 0 ? 'active' : '' }}" data-slide="{{ $i }}">
                <img src="{{ $item->thumbnail ? asset('upload/' . $item->thumbnail) : 'https://www.unand.ac.id/images/Galeri%20Foto/Mahasiswa%20Unand.jpg' }}" 
                     alt="{{ $item->judul }}" class="absolute inset-0 w-full h-full object-cover">
                {{-- Gradient Overlays --}}
                <div class="absolute inset-0 bg-gradient-to-r from-primary via-primary/80 to-transparent"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-primary via-transparent to-transparent"></div>
            </div>
        @endforeach
        
        {{-- Content with 2-Column Grid --}}
        <div class="relative z-20 h-full flex items-center">
            <div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-7xl">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    {{-- Left Content --}}
                    <div class="text-white space-y-6">
                        {{-- Tag --}}
                        <div id="hero-tag" class="inline-block">
                            <span class="px-4 py-2 bg-secondary/20 backdrop-blur-sm border border-secondary/50 rounded-full text-secondary text-sm font-semibold">
                                <i class="fa fa-star mr-2"></i>Featured Event
                            </span>
                        </div>
                        
                        {{-- Title --}}
                        <h1 id="hero-title" class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight">
                            {{ $limited_event[0]->judul ?? 'Welcome to UNAND Alumni' }}
                        </h1>
                        
                        {{-- Description --}}
                        <p id="hero-desc" class="text-lg md:text-xl text-gray-300 max-w-xl leading-relaxed">
                            {{ isset($limited_event[0]) ? \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($limited_event[0]->konten)), 150) : 'Bangga menjadi bagian dari UNAND, kampus hijau dengan lulusan terbaik di Indonesia' }}
                        </p>
                        
                        {{-- Buttons --}}
                        <div class="flex flex-wrap gap-4 pt-4">
                            @if ($limited_event[0] ?? false)
                                <a href="{{ route('land.event.read', $limited_event[0]->slug) }}" 
                                   class="px-8 py-4 bg-secondary text-primary font-bold rounded-full flex items-center gap-2 hover:shadow-2xl hover:shadow-secondary/40 transition-all group">
                                    Read Detail
                                    <i class="fa fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                                </a>
                            @endif
                            <a href="{{ route('land.event') }}" 
                               class="px-8 py-4 bg-white/10 backdrop-blur-md text-white font-bold rounded-full border border-white/20 flex items-center gap-2 hover:bg-white/20 transition-all">
                                <i class="fa fa-play"></i>
                                More Events
                            </a>
                        </div>
                    </div>
                    
                    {{-- Right - Slide Thumbnails --}}
                    <div class="hidden lg:flex flex-col gap-4">
                        @foreach ($limited_event as $i => $item)
                            <div class="hero-thumb relative h-32 rounded-2xl overflow-hidden cursor-pointer transition-all {{ $i === 0 ? 'ring-4 ring-secondary shadow-xl' : 'opacity-50 hover:opacity-100' }}"
                                 data-slide="{{ $i }}">
                                <img src="{{ $item->thumbnail ? asset('upload/' . $item->thumbnail) : 'https://www.unand.ac.id/images/Galeri%20Foto/Mahasiswa%20Unand.jpg' }}" 
                                     alt="{{ $item->judul }}" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-r from-primary/80 to-transparent flex items-center px-4">
                                    <div class="text-white">
                                        <div class="text-xs font-semibold text-secondary mb-1">
                                            {{ \Carbon\Carbon::parse($item->tanggal_dilaksanakan)->format('M d, Y') }}
                                        </div>
                                        <div class="text-sm font-bold line-clamp-2">{{ $item->judul }}</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Navigation Arrows --}}
        <button id="hero-prev" class="absolute left-4 top-1/2 -translate-y-1/2 z-30 bg-white/10 hover:bg-white/20 backdrop-blur-md text-white p-4 rounded-full transition-all border border-white/20 hover:scale-110">
            <i class="fa fa-chevron-left text-xl"></i>
        </button>
        <button id="hero-next" class="absolute right-4 top-1/2 -translate-y-1/2 z-30 bg-white/10 hover:bg-white/20 backdrop-blur-md text-white p-4 rounded-full transition-all border border-white/20 hover:scale-110">
            <i class="fa fa-chevron-right text-xl"></i>
        </button>
        
        {{-- Dots Navigation --}}
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-30 flex gap-3">
            @foreach ($limited_event as $i => $item)
                <button class="immersive-hero__dot h-2 rounded-full transition-all {{ $i === 0 ? 'bg-secondary w-12' : 'bg-white/40 w-2 hover:bg-white/60' }}" 
                        data-slide="{{ $i }}"></button>
            @endforeach
        </div>
        
        {{-- Scroll Indicator --}}
        <div class="absolute bottom-8 right-8 z-20 hidden md:flex flex-col items-center gap-2 text-white/60">
            <span class="text-xs font-semibold tracking-wider rotate-90 origin-center mb-8">SCROLL</span>
            <div class="w-0.5 h-16 bg-gradient-to-b from-white/60 to-transparent animate-pulse"></div>
        </div>
    </section>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.immersive-hero__slide');
            const dots = document.querySelectorAll('.immersive-hero__dot');
            const thumbs = document.querySelectorAll('.hero-thumb');
            const heroTitle = document.getElementById('hero-title');
            const heroDesc = document.getElementById('hero-desc');
            const heroTag = document.getElementById('hero-tag');
            const titles = @json($limited_event->pluck('judul'));
            const descs = @json($limited_event->map(fn($e) => \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($e->konten ?? $e->deskripsi ?? '')), 150)));
            let current = 0;
            let interval;
            let direction = 1; // 1 = forward, -1 = backward
            
            function showSlide(index, dir = 1) {
                direction = dir;
                
                // Animate out current slide
                slides.forEach((s, i) => {
                    if (i === current && i !== index) {
                        s.style.transition = 'transform 0.8s cubic-bezier(0.25, 1, 0.5, 1), opacity 0.5s ease';
                        s.style.transform = `translateX(${dir > 0 ? '-100%' : '100%'}) scale(0.8)`;
                        s.style.opacity = '0';
                        s.style.zIndex = '5';
                    }
                });
                
                // Animate in new slide
                const newSlide = slides[index];
                newSlide.style.transition = 'none';
                newSlide.style.transform = `translateX(${dir > 0 ? '100%' : '-100%'}) scale(0.8)`;
                newSlide.style.opacity = '0';
                newSlide.style.zIndex = '10';
                
                // Trigger reflow
                void newSlide.offsetWidth;
                
                // Animate to center
                newSlide.style.transition = 'transform 0.8s cubic-bezier(0.25, 1, 0.5, 1), opacity 0.5s ease';
                newSlide.style.transform = 'translateX(0) scale(1)';
                newSlide.style.opacity = '1';
                
                // Update dots - active gets wider and secondary color
                dots.forEach((d, i) => {
                    if (i === index) {
                        d.style.width = '3rem';
                        d.style.backgroundColor = 'var(--color-secondary)';
                    } else {
                        d.style.width = '0.5rem';
                        d.style.backgroundColor = 'rgba(255,255,255,0.4)';
                    }
                });
                
                // Update thumbs - active gets ring-4 and full opacity
                thumbs.forEach((t, i) => {
                    if (i === index) {
                        t.classList.remove('opacity-50');
                        t.classList.add('ring-4', 'ring-secondary', 'shadow-xl');
                    } else {
                        t.classList.add('opacity-50');
                        t.classList.remove('ring-4', 'ring-secondary', 'shadow-xl');
                    }
                });
                
                // Animate content with stagger
                if (heroTitle) {
                    heroTitle.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                    heroTitle.style.opacity = '0';
                    heroTitle.style.transform = 'translateY(20px)';
                    
                    setTimeout(() => {
                        heroTitle.textContent = titles[index] || 'Welcome to UNAND Alumni';
                        heroTitle.style.opacity = '1';
                        heroTitle.style.transform = 'translateY(0)';
                    }, 300);
                }
                
                if (heroDesc) {
                    heroDesc.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                    heroDesc.style.opacity = '0';
                    heroDesc.style.transform = 'translateY(20px)';
                    
                    setTimeout(() => {
                        heroDesc.textContent = descs[index] || '';
                        heroDesc.style.opacity = '1';
                        heroDesc.style.transform = 'translateY(0)';
                    }, 400);
                }
                
                current = index;
            }
            
            function nextSlide() { showSlide((current + 1) % slides.length, 1); }
            function prevSlide() { showSlide((current - 1 + slides.length) % slides.length, -1); }
            
            function startAutoplay() { interval = setInterval(nextSlide, 6000); }
            function stopAutoplay() { clearInterval(interval); }
            
            document.getElementById('hero-next').addEventListener('click', () => { stopAutoplay(); nextSlide(); startAutoplay(); });
            document.getElementById('hero-prev').addEventListener('click', () => { stopAutoplay(); prevSlide(); startAutoplay(); });
            
            dots.forEach(d => d.addEventListener('click', () => { 
                const target = +d.dataset.slide;
                const dir = target > current ? 1 : -1;
                stopAutoplay(); 
                showSlide(target, dir); 
                startAutoplay(); 
            }));
            
            thumbs.forEach(t => t.addEventListener('click', () => { 
                const target = +t.dataset.slide;
                const dir = target > current ? 1 : -1;
                stopAutoplay(); 
                showSlide(target, dir); 
                startAutoplay(); 
            }));
            
            // Initialize first slide
            slides.forEach((s, i) => {
                if (i === 0) {
                    s.style.transform = 'translateX(0) scale(1)';
                    s.style.opacity = '1';
                    s.style.zIndex = '10';
                } else {
                    s.style.transform = 'translateX(100%) scale(0.8)';
                    s.style.opacity = '0';
                    s.style.zIndex = '0';
                }
            });
            
            startAutoplay();
        });
    </script>

    {{-- Floating Countdown Section --}}
    @if ($upcoming_event[0] ?? false)
        <section class="floating-countdown">
            <div class="floating-countdown__bg"></div>
            
            {{-- Animated Background Patterns --}}
            <div class="absolute inset-0 overflow-hidden">
                <div class="absolute top-20 left-10 w-64 h-64 bg-white/5 rounded-full blur-3xl animate-pulse"></div>
                <div class="absolute bottom-20 right-10 w-96 h-96 bg-secondary/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
            </div>
            
            <div class="relative container mx-auto px-4 md:px-6 lg:px-8 max-w-7xl">
                <div class="floating-countdown__card p-8 lg:p-12">
                    <div class="grid lg:grid-cols-2 gap-12 items-center">
                        
                        {{-- Left: Event Info --}}
                        <div class="text-white" data-aos="fade-right">
                            <span class="inline-block px-4 py-2 bg-secondary/20 border border-secondary/30 text-secondary rounded-full text-sm font-semibold mb-6">
                                <i class="fa fa-clock-o mr-2"></i> Upcoming Event
                            </span>
                            
                            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-4 leading-tight">
                                {{ $upcoming_event[0]->judul }}
                            </h2>
                            
                            <p class="text-white/70 text-lg mb-6 leading-relaxed">
                                {{ \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($upcoming_event[0]->deskripsi)), 150) }}
                            </p>
                            
                            {{-- Event Meta --}}
                            <div class="grid grid-cols-2 gap-4 mb-8">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 bg-white/10 rounded-lg">
                                        <i class="fa fa-calendar text-secondary"></i>
                                    </div>
                                    <div>
                                        <div class="text-xs text-white/50">Date</div>
                                        <div class="text-sm font-semibold">{{ \Carbon\Carbon::parse($upcoming_event[0]->tanggal_dilaksanakan)->format('M d, Y') }}</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div class="p-2 bg-white/10 rounded-lg">
                                        <i class="fa fa-user text-secondary"></i>
                                    </div>
                                    <div>
                                        <div class="text-xs text-white/50">Organizer</div>
                                        <div class="text-sm font-semibold">{{ $upcoming_event[0]->pelaksana }}</div>
                                    </div>
                                </div>
                            </div>
                            
                            <a href="{{ route('land.event.read', $upcoming_event[0]->slug) }}" 
                               class="inline-flex items-center gap-2 px-8 py-4 bg-secondary text-primary font-bold rounded-full hover:shadow-xl transition-all hover-scale">
                                Lihat Event <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                        
                        {{-- Right: Countdown --}}
                        <div data-aos="fade-left">
                            <div class="text-center mb-6">
                                <span class="text-white/60 text-sm uppercase tracking-wider">Event Starts In</span>
                            </div>
                            
                            <div class="grid grid-cols-4 gap-4">
                                <div class="countdown-box bg-gradient-to-br from-white/20 to-white/5 hover:from-white/30 hover:to-white/10 transition-all cursor-pointer">
                                    <div class="countdown-box__number" id="countdown-days">00</div>
                                    <div class="countdown-box__label">Days</div>
                                </div>
                                <div class="countdown-box bg-gradient-to-br from-white/20 to-white/5 hover:from-white/30 hover:to-white/10 transition-all cursor-pointer">
                                    <div class="countdown-box__number" id="countdown-hours">00</div>
                                    <div class="countdown-box__label">Hours</div>
                                </div>
                                <div class="countdown-box bg-gradient-to-br from-white/20 to-white/5 hover:from-white/30 hover:to-white/10 transition-all cursor-pointer">
                                    <div class="countdown-box__number" id="countdown-minutes">00</div>
                                    <div class="countdown-box__label">Minutes</div>
                                </div>
                                <div class="countdown-box bg-gradient-to-br from-white/20 to-white/5 hover:from-white/30 hover:to-white/10 transition-all cursor-pointer">
                                    <div class="countdown-box__number" id="countdown-seconds">00</div>
                                    <div class="countdown-box__label">Seconds</div>
                                </div>
                            </div>
                            

                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <script>
            (function() {
                var countDownDate = new Date("{{ $upcoming_event[0]->tanggal_dilaksanakan }}").getTime();
                var x = setInterval(function() {
                    var now = new Date().getTime();
                    var distance = countDownDate - now;
                    
                    var days = Math.floor(distance / (1000 * 60 * 60 * 24)).toString().padStart(2, '0');
                    var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)).toString().padStart(2, '0');
                    var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60)).toString().padStart(2, '0');
                    var seconds = Math.floor((distance % (1000 * 60)) / 1000).toString().padStart(2, '0');
                    
                    document.getElementById("countdown-days").textContent = days;
                    document.getElementById("countdown-hours").textContent = hours;
                    document.getElementById("countdown-minutes").textContent = minutes;
                    document.getElementById("countdown-seconds").textContent = seconds;
                    
                    if (distance < 0) {
                        clearInterval(x);
                        document.querySelectorAll('.countdown-box__number').forEach(el => el.textContent = '00');
                    }
                }, 1000);
            })();
        </script>
    @endif
    {{-- BentoGrid Section: Success Stories + Events --}}
    <section class="section bg-white">
        <div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-7xl">
            {{-- Section Header --}}
            <div class="text-center mb-12" data-aos="fade-up">
                <span class="inline-block px-4 py-2 bg-primary/5 text-primary rounded-full text-sm font-semibold mb-4">
                    <i class="fa fa-star mr-2"></i> Alumni Stories
                </span>
                <h2 class="text-4xl md:text-5xl font-bold text-primary mb-4">Cerita Sukses & Event</h2>
                <div class="gradient-divider mx-auto mb-6"></div>
                <p class="text-gray-600 max-w-2xl mx-auto">Kisah inspiratif dan kegiatan terbaru dari komunitas alumni UNAND</p>
            </div>
            
            <div class="bento-grid">
                {{-- Featured Story (Large Card) --}}
                @if($success_story->first())
                    @php $featured = $success_story->first(); @endphp
                    <div class="bento-grid__featured" data-aos="fade-right">
                        <a href="{{ route('land.story.read', $featured->slug) }}" class="bento-card block h-full min-h-[500px] group">
                            <img src="{{ asset('upload/' . $featured->image) }}" alt="{{ $featured->judul }}" 
                                 class="w-full h-full object-cover absolute inset-0 transition-transform duration-500 group-hover:scale-105">
                            <div class="bento-card__overlay h-full flex flex-col justify-end">
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="px-3 py-1 bg-secondary text-primary text-xs font-bold rounded-full">Featured</span>
                                    <span class="px-3 py-1 bg-white/20 text-white text-xs font-semibold rounded-full">
                                        <i class="fa fa-trophy mr-1"></i> Success Story
                                    </span>
                                </div>
                                <div class="flex items-center gap-2 text-white/70 text-sm mb-2">
                                    <i class="fa fa-calendar"></i>
                                    {{ \Carbon\Carbon::parse($featured->tanggal_publish)->format('M d, Y') }}
                                </div>
                                <h3 class="text-2xl md:text-3xl font-bold text-white mb-3 group-hover:text-secondary transition-colors">
                                    {{ $featured->judul }}
                                </h3>
                                <p class="text-white/70 line-clamp-2 mb-4">
                                    {{ \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($featured->konten)), 150) }}
                                </p>
                                <span class="inline-flex items-center gap-2 text-secondary font-semibold group-hover:gap-3 transition-all">
                                    Read Full Story <i class="fa fa-arrow-right"></i>
                                </span>
                            </div>
                        </a>
                    </div>
                @endif
                
                {{-- Events Sidebar --}}
                <div class="space-y-4" data-aos="fade-left">
                    <h3 class="text-lg font-bold text-primary flex items-center gap-2 mb-4">
                        <i class="fa fa-calendar-check-o text-teal"></i> Upcoming Events
                        <div class="flex-1 h-px bg-gradient-to-r from-teal/30 to-transparent"></div>
                    </h3>
                    
                    @foreach ($program_events->take(4) as $i => $item)
                        <a href="{{ route('land.event.read', $item->slug) }}" 
                           class="block p-4 rounded-xl bg-gradient-to-br from-primary/5 to-teal/5 border border-primary/10 hover:border-primary/30 transition-all group hover:-translate-y-1">
                            <div class="flex gap-4">
                                <div class="flex flex-col items-center justify-center bg-gradient-to-br from-primary to-teal text-white rounded-xl px-4 py-3 min-w-[65px]">
                                    <div class="text-xs font-semibold uppercase">
                                        {{ \Carbon\Carbon::parse($item->tanggal_dilaksanakan)->format('M') }}
                                    </div>
                                    <div class="text-2xl font-bold">
                                        {{ \Carbon\Carbon::parse($item->tanggal_dilaksanakan)->format('d') }}
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <span class="text-xs text-teal font-semibold uppercase">{{ $item->pelaksana }}</span>
                                    <h4 class="font-bold text-primary group-hover:text-teal transition-colors line-clamp-1">
                                        {{ $item->judul }}
                                    </h4>
                                    <div class="flex items-center gap-2 text-xs text-gray-500 mt-1">
                                        <i class="fa fa-map-marker"></i> {{ $item->lokasi ?? 'Kampus UNAND' }}
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                    
                    <a href="{{ route('land.event') }}" 
                       class="block text-center py-3 bg-gradient-to-r from-primary to-teal text-white rounded-xl font-semibold hover:shadow-lg transition-all hover-scale">
                        View All Events <i class="fa fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
            
            {{-- More Stories Grid --}}
            @if($success_story->count() > 1)
                <div class="grid md:grid-cols-2 gap-6 mt-8" data-aos="fade-up">
                    @foreach ($success_story->skip(1)->take(2) as $item)
                        <a href="{{ route('land.story.read', $item->slug) }}" class="card flex gap-4 p-5 group">
                            <div class="w-24 h-24 rounded-xl overflow-hidden flex-shrink-0">
                                <img src="{{ asset('upload/' . $item->image) }}" alt="{{ $item->judul }}" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform">
                            </div>
                            <div class="flex-1 min-w-0">
                                <span class="text-xs text-primary font-semibold">
                                    <i class="fa fa-award mr-1"></i> Success Story
                                </span>
                                <h4 class="font-bold text-gray-800 group-hover:text-primary transition-colors line-clamp-2 mt-1">
                                    {{ $item->judul }}
                                </h4>
                                <p class="text-sm text-gray-500 line-clamp-1 mt-1">
                                    {{ \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($item->konten)), 80) }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
                
                <div class="text-center mt-8">
                    <a href="{{ route('land.story') }}" class="btn btn-primary btn-lg">
                        View All Stories <i class="fa fa-arrow-right ml-2"></i>
                    </a>
                </div>
            @endif
        </div>
    </section>

    {{-- Modern Alumni Map Section --}}
    <section class="section bg-gradient-to-b from-white to-gray-50 border-t border-gray-200">
        <div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-7xl">
            {{-- Section Header --}}
            <div class="text-center mb-12" data-aos="fade-up">
                <span class="inline-block px-4 py-2 bg-teal/10 text-teal rounded-full text-sm font-semibold mb-4">
                    <i class="fa fa-globe mr-2"></i> Global Network
                </span>
                <h2 class="text-4xl md:text-5xl font-bold text-primary mb-4">Peta Sebaran Alumni</h2>
                <div class="gradient-divider mx-auto mb-6"></div>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Alumni Universitas Andalas tersebar di <strong class="text-primary">38 provinsi</strong> di Indonesia dan <strong class="text-teal"> di seluruh dunia</strong>. Gunakan scroll mouse untuk zoom in/out pada peta.
                </p>
            </div>
            
            <div class="w-full bg-white rounded-2xl shadow-xl p-3 border border-gray-100 relative overflow-hidden h-[500px]" data-aos="zoom-in">
               <div id="map-container" class="w-full h-full bg-[#f8f9fa] rounded-xl overflow-hidden relative">
                    <map class="w-full h-full block"></map>
               </div> 
               
               <div class="absolute bottom-6 left-6 bg-white/95 p-4 rounded-xl shadow-lg backdrop-blur-sm text-xs border border-gray-100 z-10">
                    <div class="font-bold mb-3 text-sm flex items-center gap-2">
                        <i class="fa fa-map text-primary"></i> Legenda
                    </div>
                    <div class="grid grid-cols-2 gap-x-4 gap-y-2">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-[#d73027]"></span> Tinggi
                        </div>
                        <div class="flex items-center gap-2">
                             <span class="w-3 h-3 rounded-full bg-[#fee08b]"></span> Sedang
                        </div>
                        <div class="flex items-center gap-2">
                             <span class="w-3 h-3 rounded-full bg-[#1a9850]"></span> Rendah
                        </div>
                        <div class="flex items-center gap-2">
                             <span class="w-3 h-3 rounded-full bg-[#ededed] border border-gray-200"></span> Kosong
                        </div>
                    </div>
               </div>
            </div>
        </div>
        
        <script src="https://d3js.org/d3.v4.min.js"></script>
        <script src="https://d3js.org/topojson.v2.min.js"></script>
        <script>
            $(function() {
                var width = $("#map-container").width(),
                    height = $("#map-container").height();
    
                var colorRange = ["#1a9850", "#66bd63", "#a6d96a", "#d9ef8b", "#ffffbf", "#fee08b", "#fdae61",
                    "#f46d43", "#d73027"
                ];

                var svg = d3.select("map").append("svg")
                    .attr("width", width)
                    .attr("height", height);

                // Group for the map features to support zoom
                var g = svg.append("g");

                // Zoom Behavior
                var zoom = d3.zoom()
                    .scaleExtent([1, 20]) // Larger zoom limit for details
                    .on("zoom", zoomed);

                svg.call(zoom);

                function zoomed() {
                    g.attr("transform", d3.event.transform);
                }

                // World Map Projection
                var projection = d3.geoMercator()
                    .center([118, 0]) // Center closer to Indonesia but keeping world visible
                    .scale(width / 6.5) 
                    .translate([width / 2, height / 2]);
    
                var path = d3.geoPath().projection(projection);
    
                // Load ALL Data: World + Indonesia (Old for Data, New for Map)
                d3.queue()
                    .defer(d3.json, "{{ asset('data/world.geojson.txt') }}")
                    .defer(d3.csv, "{{ asset('data/WORLD.csv') }}")
                    .defer(d3.json, "{{ asset('data/IDN.json') }}") // Old Map (Used for City->Prov lookup)
                    .defer(d3.csv, "{{ asset('data/IDN.csv') }}") // City Population Data
                    .defer(d3.json, "{{ asset('data/indonesia-38-provinces.topo.json') }}") // New 38 Prov Map
                    .await(ready);
    
                function ready(error, worldTopo, worldPop, oldIdnTopo, idnPop, newIdnTopo) {
                    if (error) {
                        console.error("Error loading map data:", error);
                        return;
                    }
    
                    // 1. Process World Data
                    var worldPopData = {};
                    var maxVal = 0;
                    
                    worldPop.forEach(function(d) {
                        worldPopData[d.code] = +d.pop;
                        if(+d.pop > maxVal) maxVal = +d.pop;
                    });

                    // 2. Aggregation Logic: City Data -> Province Totals
                    // Step A: Map City ID -> Population
                    var cityPopData = {};
                    idnPop.forEach(function(d) {
                        cityPopData[d.id] = +d.population;
                    });

                    // Step B: Map City ID -> Province Name (Using Old Map Metadata)
                    // The old map has ID_2 (City ID) and NAME_1 (Province Name)
                    var oldGeometries = oldIdnTopo.objects.IDN.geometries;
                    var provincePopAggregated = {};

                    oldGeometries.forEach(function(d) {
                        var provName = d.properties.NAME_1; 
                        var cityId = d.properties.ID_2;
                        var pop = cityPopData[cityId] || 0;
                        
                        // Normalizing name (uppercase) to matching probability
                        var cleanProvName = provName.toUpperCase().trim();
                        // Manual fixes for common discrepancies between Old and New filenames
                        if(cleanProvName.includes("JAKARTA")) cleanProvName = "DKI JAKARTA";
                        if(cleanProvName.includes("YOGYAKARTA")) cleanProvName = "DAERAH ISTIMEWA YOGYAKARTA";
                        
                        if (!provincePopAggregated[cleanProvName]) {
                            provincePopAggregated[cleanProvName] = 0;
                        }
                        provincePopAggregated[cleanProvName] += pop;
                    });
                    
                    // Update MaxVal
                    for (var prov in provincePopAggregated) {
                        if (provincePopAggregated[prov] > maxVal) maxVal = provincePopAggregated[prov];
                    }
                    
                    // Unified Domain
                    var populationDomain = d3.range(0, maxVal + 1, Math.ceil(maxVal / 9));
                    populationDomain.shift();

                    var populationColor = d3.scaleThreshold()
                        .domain(populationDomain)
                        .range(colorRange);
    
                    // DRAW WORLD (Except Indonesia)
                    g.selectAll(".country")
                        .data(worldTopo.features)
                        .enter()
                        .append("path")
                        .attr("class", "country")
                        .filter(function(d) { return d.id !== "IDN" && d.id !== "ID"; }) 
                        .attr("d", path)
                        .attr("stroke", "#999")
                        .attr("stroke-width", "0.2")
                        .attr("fill", "white")
                        .attr("vector-effect", "non-scaling-stroke") 
                        .transition().duration(1000)
                        .attr("fill", function(d) {
                             var pop = worldPopData[d.id] || 0;
                             if (pop === 0) return "#ededed";
                             return populationColor(pop);
                        });

                    g.selectAll(".country")
                        .append("title")
                        .text(function(d) {
                            var pop = worldPopData[d.id] || 0;
                            return (d.properties.name || d.id) + " : " + pop + " Alumni";
                        });

                    // DRAW INDONESIA (NEW 38 PROVINCES)
                    // The new file object key is "indonesia-38-prov-topo"
                    var newFeatures = topojson.feature(newIdnTopo, newIdnTopo.objects["indonesia-38-prov-topo"]).features;
                    
                    g.selectAll(".province")
                        .data(newFeatures)
                        .enter()
                        .append("path")
                        .attr("class", "province")
                        .attr("d", path)
                        .attr("stroke", "#666")
                        .attr("stroke-width", "0.1") 
                        .attr("fill", "white")
                        .attr("vector-effect", "non-scaling-stroke")
                        .attr("fill", function(d) {
                            // Match New Map Name with Aggregated Data Name
                            var mapProvName = d.properties.PROVINSI.toUpperCase().trim();
                            var pop = provincePopAggregated[mapProvName] || 0;
                            

                            
                            if (pop === 0) return "#ededed";
                            return populationColor(pop);
                        });
                        
                    // Tooltip Indonesia Province
                    g.selectAll(".province")
                        .append("title")
                        .text(function(d) {
                            var mapProvName = d.properties.PROVINSI.toUpperCase().trim();
                            var pop = provincePopAggregated[mapProvName] || 0;
                            return d.properties.PROVINSI + " : " + pop + " Alumni";
                        });
                        
                    // --- SMART ZOOM / AUTO-FIT LOGIC ---
                    var populatedFeatures = [];
                    
                    // Check World
                    worldTopo.features.forEach(function(d) {
                        if (d.id !== "IDN" && d.id !== "ID" && worldPopData[d.id] > 0) {
                            populatedFeatures.push(d);
                        }
                    });
                    
                    // Check Indonesia Provinces (New Map)
                    newFeatures.forEach(function(d) {
                        var mapProvName = d.properties.PROVINSI.toUpperCase().trim();
                        if (provincePopAggregated[mapProvName] > 0) {
                            populatedFeatures.push(d);
                        }
                    });

                    // If we have data, zoom to fit
                    if (populatedFeatures.length > 0) {
                        var combinedFeature = {
                            type: "FeatureCollection",
                            features: populatedFeatures
                        };
                        
                        var bounds = path.bounds(combinedFeature),
                            dx = bounds[1][0] - bounds[0][0],
                            dy = bounds[1][1] - bounds[0][1],
                            x = (bounds[0][0] + bounds[1][0]) / 2,
                            y = (bounds[0][1] + bounds[1][1]) / 2,
                            scale = Math.max(1, Math.min(20, 0.9 / Math.max(dx / width, dy / height))),
                            translate = [width / 2 - scale * x, height / 2 - scale * y];

                        svg.transition()
                           .duration(1500)
                           .call(zoom.transform, d3.zoomIdentity.translate(translate[0], translate[1]).scale(scale));
                    }
                }

                 // Responsive resize
                d3.select(window).on("resize", function() {
                    width = $("#map-container").width();
                    height = $("#map-container").height();
                    
                    svg.attr("width", width).attr("height", height);
                    
                    projection.translate([width / 2, height / 2])
                              .scale(width / 6.5);
                    svg.selectAll("path").attr("d", path);
                });
            });
        </script>
    </section>

    {{-- Magazine News Section --}}
    <section class="section bg-gradient-to-b from-gray-50 to-white">
        <div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-7xl">
            {{-- Section Header --}}
            <div class="text-center mb-12" data-aos="fade-up">
                <span class="inline-block px-4 py-2 bg-primary/5 text-primary rounded-full text-sm font-semibold mb-4">
                    <i class="fa fa-newspaper-o mr-2"></i> Latest News
                </span>
                <h2 class="text-4xl md:text-5xl font-bold text-primary mb-4">Berita & Informasi</h2>
                <div class="gradient-divider mx-auto mb-6"></div>
                <p class="text-gray-600 max-w-2xl mx-auto">Berita dan informasi terbaru seputar alumni UNAND</p>
            </div>
            
            <div class="magazine-grid">
                {{-- Featured News (Hero) --}}
                @if($news->first())
                    @php $heroNews = $news->first(); @endphp
                    <div data-aos="fade-right">
                        <a href="{{ '/berita/' . $heroNews->slug }}" class="magazine-hero block group">
                            <img src="{{ '/thumbnail/' . $heroNews->thumbnail }}" alt="{{ $heroNews->title }}" 
                                 class="w-full h-full object-cover absolute inset-0 transition-transform duration-500 group-hover:scale-105">
                            <div class="magazine-hero__overlay"></div>
                            <div class="magazine-hero__content">
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="px-3 py-1 bg-secondary text-primary text-xs font-bold rounded-full flex items-center gap-1">
                                        <i class="fa fa-line-chart"></i> Trending
                                    </span>
                                </div>
                                <div class="flex items-center gap-2 text-white/70 text-sm mb-2">
                                    <i class="fa fa-calendar"></i>
                                    {{ \Carbon\Carbon::parse($heroNews->tanggal)->format('M d, Y') }}
                                </div>
                                <h3 class="text-2xl md:text-3xl font-bold text-white mb-3 group-hover:text-secondary transition-colors">
                                    {{ $heroNews->title }}
                                </h3>
                                <p class="text-white/70 line-clamp-2 mb-4">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($heroNews->kontent), 180) }}
                                </p>
                                <span class="inline-flex items-center gap-2 text-secondary font-semibold group-hover:gap-3 transition-all">
                                    Read More <i class="fa fa-arrow-right"></i>
                                </span>
                            </div>
                        </a>
                    </div>
                @endif
                
                {{-- Secondary News --}}
                <div class="space-y-4" data-aos="fade-left">
                    @foreach ($news->skip(1)->take(3) as $item)
                        <a href="{{ '/berita/' . $item->slug }}" class="news-card-horizontal group">
                            <div class="news-card-horizontal__image">
                                <img src="{{ '/thumbnail/' . $item->thumbnail }}" alt="{{ $item->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform">
                            </div>
                            <div class="flex-1 min-w-0">
                                <span class="text-xs text-teal font-semibold">
                                    <i class="fa fa-calendar mr-1"></i>
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('M d, Y') }}
                                </span>
                                <h4 class="font-bold text-gray-800 group-hover:text-primary transition-colors line-clamp-2 mt-1">
                                    {{ $item->title }}
                                </h4>
                                <p class="text-sm text-gray-500 line-clamp-2 mt-1">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($item->kontent), 80) }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                    
                    {{-- More News CTA Box --}}
                    <div class="p-6 bg-gradient-to-br from-primary to-teal rounded-xl text-white">
                        <div class="flex items-center gap-2 mb-2">
                            <i class="fa fa-newspaper-o"></i>
                            <span class="font-bold">Berita Lainnya</span>
                        </div>
                        <p class="text-sm text-white/70 mb-4">Lihat semua berita dan informasi terbaru seputar alumni UNAND</p>
                        <a href="{{ route('land.news') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-secondary text-primary font-bold rounded-full text-sm hover:shadow-lg transition-all hover-scale">
                            View All News <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    {{-- Modern Shop Section --}}
    <section class="section bg-white">
        <div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-7xl">
            {{-- Section Header --}}
            <div class="text-center mb-12" data-aos="fade-up">
                <span class="inline-block px-4 py-2 bg-secondary/10 text-primary rounded-full text-sm font-semibold mb-4">
                    <i class="fa fa-shopping-bag mr-2"></i> Official Store
                </span>
                <h2 class="text-4xl md:text-5xl font-bold text-primary mb-4">UNAND Shop</h2>
                <div class="gradient-divider mx-auto mb-6"></div>
                <p class="text-gray-600 max-w-2xl mx-auto">Merchandise resmi Universitas Andalas dengan kualitas premium</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach ($merchandise as $i => $item)
                    <div class="shop-card group" data-aos="fade-up" data-aos-delay="{{ $i * 100 }}">
                        <div class="shop-card__image">
                            <img src="{{ asset('upload/' . $item->image) }}" alt="{{ $item->nama }}">
                            
                            {{-- Badge --}}
                            @if($i === 0)
                                <span class="shop-card__badge">Best Seller</span>
                            @endif
                            
                            {{-- Add to Cart (Slide up) --}}
                            <div class="shop-card__cart">
                                <a href="{{ route('land.merchandise.read', $item->slug) }}" 
                                   class="block w-full py-3 bg-primary text-white text-center font-bold rounded-lg hover:bg-primary/90 transition-colors">
                                    <i class="fa fa-shopping-cart mr-2"></i> View Details
                                </a>
                            </div>
                        </div>
                        
                        <div class="shop-card__info">

                            
                            {{-- Name --}}
                            <a href="{{ route('land.merchandise.read', $item->slug) }}">
                                <h4 class="shop-card__name line-clamp-2 group-hover:text-teal transition-colors">
                                    {{ $item->nama }}
                                </h4>
                            </a>
                            
                            {{-- Price --}}
                            <div class="shop-card__price">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="text-center mt-12">
                <a href="{{ route('land.merchandise') }}" class="btn btn-primary btn-lg">
                    <i class="fa fa-shopping-bag mr-2"></i> View All Products <i class="fa fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </section>

    {{-- Graduate Statistics Section - Added 2026-02-05 --}}
    <section class="section bg-gradient-to-b from-white to-gray-50">
        <div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-7xl">
            {{-- Section Header --}}
            <div class="text-center mb-12" data-aos="fade-up">
                <span class="inline-block px-4 py-2 bg-primary/5 text-primary rounded-full text-sm font-semibold mb-4">
                    <i class="fa fa-graduation-cap mr-2"></i> Alumni Distribution
                </span>
                <h2 class="text-4xl md:text-5xl font-bold text-primary mb-4">
                    Sebaran Alumni per Fakultas
                </h2>
                <div class="gradient-divider mx-auto mb-6"></div>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Distribusi lulusan Universitas Andalas berdasarkan fakultas
                </p>
            </div>

            {{-- Summary Stats --}}
            <div class="flex flex-wrap justify-center gap-4 mb-12" data-aos="fade-up" data-aos-delay="100">
                <div class="px-8 py-5 bg-white rounded-xl shadow-md border border-gray-100 text-center">
                    <span class="block text-3xl font-bold text-primary">{{ number_format($total_lulusan) }}</span>
                    <span class="text-sm text-gray-500">Total Alumni</span>
                </div>
                <div class="px-8 py-5 bg-white rounded-xl shadow-md border border-gray-100 text-center">
                    <span class="block text-3xl font-bold text-teal">{{ $total_fakultas }}</span>
                    <span class="text-sm text-gray-500">Fakultas Aktif</span>
                </div>
            </div>

            {{-- Horizontal Bar Chart --}}
            <div class="bg-white rounded-2xl shadow-lg p-6 md:p-8 border border-gray-100" id="facultyBarChart" data-aos="fade-up" data-aos-delay="200">
                <div class="space-y-5">
                    @foreach($fakultas_stats as $index => $fakultas)
                        <div class="faculty-bar-item {{ $index > 4 ? 'faculty-hidden' : '' }}" data-aos="fade-up" data-aos-delay="{{ 200 + ($index * 30) }}" style="{{ $index > 4 ? 'display: none;' : '' }}">
                            {{-- Header: Name + Count --}}
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-3">
                                    {{-- Rank Badge --}}
                                    <span class="flex items-center justify-center w-8 h-8 rounded-full text-xs font-bold
                                        {{ $index === 0 ? 'bg-secondary text-primary' : '' }}
                                        {{ $index === 1 ? 'bg-gray-200 text-gray-700' : '' }}
                                        {{ $index === 2 ? 'bg-orange-100 text-orange-700' : '' }}
                                        {{ $index > 2 ? 'bg-gray-50 text-gray-500' : '' }}">
                                        {{ $index + 1 }}
                                    </span>
                                    
                                    {{-- Faculty Name --}}
                                    <h3 class="text-base md:text-lg font-bold text-gray-800">
                                        {{ $fakultas['nama'] }}
                                    </h3>
                                </div>
                                
                                {{-- Count + Percentage --}}
                                <div class="text-right">
                                    <div class="text-lg md:text-xl font-bold text-primary">
                                        {{ number_format($fakultas['total_lulusan']) }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $fakultas['share'] }}% dari total
                                    </div>
                                </div>
                            </div>
                            
                            {{-- Progress Bar --}}
                            <div class="relative h-3 bg-gray-100 rounded-full overflow-hidden">
                                <div class="absolute top-0 left-0 h-full bg-gradient-to-r from-primary to-teal rounded-full transition-all duration-1000 ease-out faculty-progress-bar" 
                                     style="width: 0%" 
                                     data-width="{{ $fakultas['percentage'] }}%">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                {{-- Toggle Button --}}
                @if($fakultas_stats->count() > 5)
                <div class="mt-6 text-center">
                    <button id="toggleFaculty" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-primary to-teal text-white rounded-full font-semibold shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300">
                        <span id="toggleText">Lihat Semua Fakultas</span>
                        <span id="toggleCount" class="px-2 py-0.5 bg-white/20 rounded-full text-xs">({{ $fakultas_stats->count() - 5 }} lainnya)</span>
                        <i id="toggleIcon" class="fa fa-chevron-down transition-transform duration-300"></i>
                    </button>
                </div>
                @endif
                
                {{-- Footer Note --}}
                <div class="mt-8 pt-6 border-t border-gray-100 text-center text-sm text-gray-500">
                    <i class="fa fa-info-circle mr-1"></i> Data diperbarui setiap semester
                </div>
            </div>
        </div>
    </section>

    {{-- Graduate Statistics Animation Script --}}
    <script>
        $(document).ready(function() {
            const chartContainer = document.getElementById('facultyBarChart');
            if (!chartContainer) return;

            let isExpanded = false;

            // Intersection Observer for scroll trigger
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
                        entry.target.classList.add('animated');
                        // Trigger animation for visible bars only
                        $('.faculty-bar-item:visible .faculty-progress-bar').each(function() {
                            $(this).css('width', $(this).data('width'));
                        });
                    }
                });
            }, { threshold: 0.2 });

            observer.observe(chartContainer);

            // Toggle functionality
            $('#toggleFaculty').on('click', function() {
                const hiddenItems = $('.faculty-hidden');
                const toggleText = $('#toggleText');
                const toggleCount = $('#toggleCount');
                const toggleIcon = $('#toggleIcon');

                if (!isExpanded) {
                    // Expand: Show all items
                    hiddenItems.slideDown(400, function() {
                        // Animate bars after slide down
                        $(this).find('.faculty-progress-bar').css('width', $(this).find('.faculty-progress-bar').data('width'));
                    });
                    toggleText.text('Tampilkan Lebih Sedikit');
                    toggleCount.hide();
                    toggleIcon.css('transform', 'rotate(180deg)');
                    isExpanded = true;
                } else {
                    // Collapse: Hide items > 5
                    hiddenItems.slideUp(400);
                    toggleText.text('Lihat Semua Fakultas');
                    toggleCount.show();
                    toggleIcon.css('transform', 'rotate(0deg)');
                    isExpanded = false;
                    
                    // Scroll to chart top on collapse
                    $('html, body').animate({
                        scrollTop: $(chartContainer).offset().top - 100
                    }, 300);
                }
            });
        });
    </script>

    {{-- Parallax CTA Section - Full Width --}}
    <section class="relative py-24 overflow-hidden"
             style="background-image: url('https://i0.wp.com/langgam.id/wp-content/uploads/2022/04/Unand.jpg?fit=1200%2C860&ssl=1'); background-attachment: fixed; background-position: center; background-size: cover; background-repeat: no-repeat;">
        {{-- Dark Overlay --}}
        <div class="absolute inset-0 bg-primary/80 backdrop-blur-[2px]"></div>
        {{-- Floating Animated Patterns --}}
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-20 left-10 w-64 h-64 bg-white/5 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-secondary/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
        </div>
        
        {{-- Content with 2-Column Grid --}}
        <div class="relative z-10 w-full px-4 md:px-8 lg:px-16">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
                {{-- Left Content --}}
                <div class="text-white space-y-8" data-aos="fade-right">
                    {{-- Tag --}}
                    <div>
                        <span class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-md border border-white/20 rounded-full text-sm font-semibold">
                            <i class="fa fa-users"></i>
                            Join Our Community
                        </span>
                    </div>
                    
                    {{-- Title --}}
                    <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight">
                        Bergabung dengan
                        <span class="block text-secondary drop-shadow-lg">Komunitas Alumni UNAND</span>
                    </h2>
                    
                    {{-- Description --}}
                    <p class="text-lg text-gray-200 leading-relaxed max-w-xl">
                        Terhubung dengan ribuan alumni UNAND di seluruh dunia. Dapatkan akses ke networking, mentorship, event eksklusif, dan peluang karir yang luar biasa.
                    </p>
                    
                    {{-- CTA Buttons --}}
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('app.register') }}" 
                           class="px-8 py-4 bg-secondary text-primary font-bold rounded-full flex items-center gap-2 hover:shadow-2xl hover:shadow-secondary/50 transition-all group hover:-translate-y-1">
                            Daftar Sekarang
                            <i class="fa fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                        </a>
                        <a href="{{ route('land.profile') }}" 
                           class="px-8 py-4 bg-white/10 backdrop-blur-md border border-white/30 text-white font-bold rounded-full flex items-center gap-2 hover:bg-white/20 transition-all">
                            <i class="fa fa-info-circle"></i>
                            Pelajari Lebih Lanjut
                        </a>
                    </div>
                    
                    {{-- Inline Stats --}}
                    <div class="grid grid-cols-2 gap-6 pt-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-white/10 backdrop-blur-sm rounded-lg">
                                    <i class="fa fa-users text-secondary"></i>
                                </div>
                                <span class="text-3xl font-bold">{{ number_format($total_lulusan) }}+</span>
                            </div>
                            <span class="text-sm text-gray-300">Total Alumni</span>
                        </div>
                        <div class="space-y-1">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-white/10 backdrop-blur-sm rounded-lg">
                                    <i class="fa fa-graduation-cap text-secondary"></i>
                                </div>
                                <span class="text-3xl font-bold">{{ $total_fakultas }}</span>
                            </div>
                            <span class="text-sm text-gray-300">Fakultas</span>
                        </div>
                    </div>
                </div>
                
                {{-- Right Content - Join Card --}}
                <div class="flex items-center" data-aos="fade-left">
                    {{-- Large Feature Card --}}
                    <div class="w-full relative group rounded-2xl overflow-hidden hover:-translate-y-1 transition-all duration-300">
                        <div class="relative p-8 bg-primary/80 backdrop-blur-xl border border-white/20 hover:bg-primary/90 transition-all duration-300 shadow-xl">
                            {{-- Decorative Background --}}
                            <div class="absolute inset-0 bg-gradient-to-br from-secondary/20 to-transparent"></div>
                            <div class="absolute inset-0 border-2 border-secondary/0 group-hover:border-secondary/50 transition-all duration-500 rounded-2xl"></div>
                            
                            <div class="relative flex items-center gap-6">
                                <div class="p-4 bg-secondary rounded-xl shrink-0">
                                    <i class="fa fa-user-plus text-2xl text-primary"></i>
                                </div>
                                <div class="flex-1">
                                    <div class="text-2xl font-bold text-white mb-1">Join Today</div>
                                    <p class="text-gray-300 text-sm mb-3">Dapatkan akses penuh ke seluruh fitur dan benefit alumni UNAND.</p>
                                    <a href="{{ route('app.register') }}" class="inline-flex items-center gap-2 text-secondary font-bold hover:gap-3 transition-all">
                                        Get Started <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"
        integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
@endsection
