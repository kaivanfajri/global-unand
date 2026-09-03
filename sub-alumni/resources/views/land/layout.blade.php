@php
    $configuration = \App\Models\Configuration::first();
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon"
        href="https://upload.wikimedia.org/wikipedia/commons/thumb/0/01/Logo_Unand.svg/1200px-Logo_Unand.svg.png">
    <!-- Google Fonts Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Stylesheets -->
    <link rel="stylesheet" href="{{ asset('assets') }}/css/font-awesome.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/redesign.css') }}">
    <title>{{ env('APP_NAME') }}</title>


    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#00341f',
                        secondary: '#f0d323',
                        teal: '#0f8b8d'
                    }
                }
            }
        }
    </script>
    <style>
        .normal *:not(iframe) {
            all: revert;
        }
		.normal iframe {
        	width: 100%;
        }
        .trans * {
            all: revert;
        }
    </style>

</head>

<body class="!top-0 @hasSection('bodyClass') @yield('bodyClass') @endif">
    {{-- Modern Header - Enhanced --}}
    <header id="modern-header" class="modern-header @hasSection('bodyClass') @yield('bodyClass') @endif">
        <div class="modern-header__container">
            {{-- Back to Global UNAND Button --}}
            <a href="https://global.unand.ac.id" target="" class="back-to-global-btn hidden lg:flex" title="Kembali ke Global UNAND">
                <i class="fa fa-arrow-left"></i>
                <span>Global UNAND</span>
            </a>
            
            {{-- Logo with Gradient Effect --}}
            <a href="{{ route('land.home') }}" class="modern-header__logo group">
                <div class="modern-header__logo-icon">
                    <div class="modern-header__logo-gradient"></div>
                    <img src="{{ asset('upload/'. ($configuration->logo ?? 'default-logo.png')) }}" alt="Logo" class="w-10 h-10 object-contain relative z-10">
                </div>
                <div class="modern-header__logo-text">
                    <span class="modern-header__logo-title">Alumni</span>
                    <span class="modern-header__logo-subtitle">Universitas Andalas</span>
                </div>
            </a>
            
            {{-- Desktop Navigation --}}
            <nav class="modern-header__nav">
                @php
                    $navItems = [
                        'Beranda' => route('land.home'),
                        'Tentang' => [
                            "Profile IKA" => route('land.profile'),
                            "Struktur Organisasi" => route('land.struktur'),
                            "Website IKA" => "https://ika.unand.ac.id/",
                        ],
                        'Event' => route('land.event'),
                        'Berita' => route('land.news'),
                        'Shop' => route('land.merchandise'),
                        // NOTE: Display as "Donasi" but route remains 'land.wakaf' for backward compatibility
                        // Internal structure (DB table 'wakafs', column 'nominal_wakaf') unchanged
                        'Donasi' => route('land.wakaf'),
                        'Karir' => route('land.career'),
                    ];
                    $currentUrl = request()->url();
                @endphp
                
                @foreach ($navItems as $name => $url)
                    @if(is_array($url))
                        <div class="modern-header__dropdown">
                            <button class="modern-header__link">
                                {{ $name }}
                                <i class="fa fa-chevron-down text-xs ml-1 transition-transform group-hover:rotate-180"></i>
                            </button>
                            <div class="modern-header__dropdown-menu">
                                @foreach($url as $subname => $suburl)
                                    <a href="{{ $suburl }}" class="modern-header__dropdown-item" @if(str_starts_with($suburl, 'http')) target="_blank" @endif>
                                        <i class="fa fa-angle-right mr-2 text-secondary"></i>
                                        {{ $subname }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <a href="{{ $url }}" class="modern-header__link {{ $currentUrl == $url ? 'active' : '' }}">
                            {{ $name }}
                        </a>
                    @endif
                @endforeach
            </nav>
            
            {{-- Right Section: Search + Auth --}}
            <div class="modern-header__actions">


                {{-- Auth Buttons --}}
                <a href="{{ route('app.login') }}" class="modern-header__auth-btn modern-header__auth-btn--glass">
                    <i class="fa fa-user"></i>
                    <span class="hidden sm:inline">Login</span>
                </a>
                
                {{-- Mobile Menu Button --}}
                <button id="mobile-menu-btn" class="modern-header__mobile-btn lg:hidden">
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                </button>
            </div>
        </div>
        
        {{-- Mobile Navigation Drawer --}}
        <div id="mobile-drawer" class="modern-header__drawer">
            <div class="modern-header__drawer-content">
                <div class="modern-header__drawer-header">
                    <img src="{{ asset('upload/'. ($configuration->logo ?? 'default-logo.png')) }}" alt="Logo" class="w-12 h-12">
                    <div>
                        <div class="font-bold text-primary">Alumni UNAND</div>
                        <div class="text-xs text-gray-500">Portal Alumni</div>
                    </div>
                </div>
                
                {{-- Back to Global UNAND - Mobile --}}
                <a href="https://global.unand.ac.id" target="_blank" class="back-to-global-mobile">
                    <i class="fa fa-arrow-left"></i>
                    <span>Kembali ke Global UNAND</span>
                    <i class="fa fa-external-link text-xs ml-auto"></i>
                </a>
                
                <nav class="modern-header__drawer-nav">
                    @foreach ($navItems as $name => $url)
                        @if(is_array($url))
                            <div class="mobile-accordion">
                                <button class="mobile-accordion__trigger">
                                    {{ $name }}
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                                <div class="mobile-accordion__content">
                                    @foreach($url as $subname => $suburl)
                                        <a href="{{ $suburl }}" class="mobile-accordion__link">{{ $subname }}</a>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <a href="{{ $url }}" class="modern-header__drawer-link {{ $currentUrl == $url ? 'active' : '' }}">
                                {{ $name }}
                            </a>
                        @endif
                    @endforeach
                </nav>
                
                <div class="modern-header__drawer-footer">
                    <a href="{{ route('app.login') }}" class="btn btn-primary w-full">
                        <i class="fa fa-sign-in mr-2"></i> Login
                    </a>
                    <a href="{{ route('app.register') }}" class="btn btn-secondary w-full mt-3">
                        <i class="fa fa-user-plus mr-2"></i> Register
                    </a>
                </div>
            </div>
        </div>
    </header>
    
    <script>
        // Header Scroll Effect
        const header = document.getElementById('modern-header');
        let lastScroll = 0;
        
        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;
            
            if (currentScroll > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
            
            lastScroll = currentScroll;
        });
        
        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileDrawer = document.getElementById('mobile-drawer');
        
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenuBtn.classList.toggle('active');
            mobileDrawer.classList.toggle('open');
            document.body.classList.toggle('menu-open');
        });
        
        // Mobile Accordion
        document.querySelectorAll('.mobile-accordion__trigger').forEach(trigger => {
            trigger.addEventListener('click', () => {
                const accordion = trigger.parentElement;
                accordion.classList.toggle('open');
            });
        });
    </script>
    @yield('content')
    {{-- Modern Footer --}}
    <footer class="modern-footer">


        
        {{-- Main Footer --}}
        <div class="modern-footer__main">
            <div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-7xl">
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-10">
                    {{-- Column 1: About --}}
                    <div>
                        <div class="flex items-center gap-3 mb-6">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/0/01/Logo_Unand.svg/1200px-Logo_Unand.svg.png" 
                                 alt="Logo" class="w-14 h-14">
                            <div>
                                <div class="text-xl font-bold text-white">Alumni</div>
                                <div class="text-secondary font-semibold">Universitas Andalas</div>
                            </div>
                        </div>
                        <p class="text-gray-400 text-sm leading-relaxed mb-6">
                            Portal alumni resmi Universitas Andalas. Menghubungkan alumni di seluruh dunia untuk membangun jaringan dan kontribusi.
                        </p>
                        <div class="flex gap-3">
                            <a href="{{ $configuration->url_facebook ?? '#' }}" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-secondary hover:text-primary transition-all">
                                <i class="fa fa-facebook"></i>
                            </a>
                            <a href="{{ $configuration->url_instagram ?? '#' }}" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-secondary hover:text-primary transition-all">
                                <i class="fa fa-instagram"></i>
                            </a>
                            <a href="{{ $configuration->url_twitter ?? '#' }}" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-secondary hover:text-primary transition-all">
                                <i class="fa fa-twitter"></i>
                            </a>
                            <a href="{{ $configuration->url_whatsapp ?? '#' }}" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-secondary hover:text-primary transition-all">
                                <i class="fa fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                    
                    {{-- Column 2: Quick Links --}}
                    <div>
                        <h4 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                            <span class="w-2 h-2 bg-secondary rounded-full"></span>
                            Quick Links
                        </h4>
                        <ul class="space-y-3">
                            <li><a href="{{ route('land.home') }}" class="text-gray-400 hover:text-secondary transition-colors flex items-center gap-2"><i class="fa fa-chevron-right text-xs"></i> Home</a></li>
                            <li><a href="{{ route('land.profile') }}" class="text-gray-400 hover:text-secondary transition-colors flex items-center gap-2"><i class="fa fa-chevron-right text-xs"></i> About IKA</a></li>
                            <li><a href="{{ route('land.event') }}" class="text-gray-400 hover:text-secondary transition-colors flex items-center gap-2"><i class="fa fa-chevron-right text-xs"></i> Events</a></li>
                            <li><a href="{{ route('land.news') }}" class="text-gray-400 hover:text-secondary transition-colors flex items-center gap-2"><i class="fa fa-chevron-right text-xs"></i> News</a></li>
                            <li><a href="{{ route('land.career') }}" class="text-gray-400 hover:text-secondary transition-colors flex items-center gap-2"><i class="fa fa-chevron-right text-xs"></i> Career</a></li>
                        </ul>
                    </div>
                    
                    {{-- Column 3: Services --}}
                    <div>
                        <h4 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                            <span class="w-2 h-2 bg-secondary rounded-full"></span>
                            Services
                        </h4>
                        <ul class="space-y-3">
                            <li><a href="{{ route('land.merchandise') }}" class="text-gray-400 hover:text-secondary transition-colors flex items-center gap-2"><i class="fa fa-chevron-right text-xs"></i> Shop</a></li>
                            <li><a href="{{ route('land.wakaf') }}" class="text-gray-400 hover:text-secondary transition-colors flex items-center gap-2"><i class="fa fa-chevron-right text-xs"></i> Donasi</a></li>
                            <li><a href="{{ route('app.login') }}" class="text-gray-400 hover:text-secondary transition-colors flex items-center gap-2"><i class="fa fa-chevron-right text-xs"></i> Login</a></li>
                            <li><a href="{{ route('app.register') }}" class="text-gray-400 hover:text-secondary transition-colors flex items-center gap-2"><i class="fa fa-chevron-right text-xs"></i> Register</a></li>
                            <li><a href="https://ika.unand.ac.id/" class="text-gray-400 hover:text-secondary transition-colors flex items-center gap-2"><i class="fa fa-chevron-right text-xs"></i> IKA Website</a></li>
                        </ul>
                    </div>
                    
                    {{-- Column 4: Contact --}}
                    <div>
                        <h4 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                            <span class="w-2 h-2 bg-secondary rounded-full"></span>
                            Contact Us
                        </h4>
                        <ul class="space-y-4">
                            <li class="flex items-start gap-3">
                                <i class="fa fa-map-marker text-secondary mt-1"></i>
                                <a href="{{ $configuration->url_alamat ?? '#' }}" class="text-gray-400 hover:text-secondary transition-colors text-sm">{{ $configuration->view_alamat ?? 'Alamat tidak tersedia' }}</a>
                            </li>
                            <li class="flex items-center gap-3">
                                <i class="fa fa-phone text-secondary"></i>
                                <a href="{{ $configuration->url_telp ?? '#' }}" class="text-gray-400 hover:text-secondary transition-colors text-sm">{{ $configuration->view_telp ?? 'Telepon tidak tersedia' }}</a>
                            </li>
                            <li class="flex items-center gap-3">
                                <i class="fa fa-globe text-secondary"></i>
                                <a href="{{ $configuration->url_website ?? '#' }}" class="text-gray-400 hover:text-secondary transition-colors text-sm">{{ $configuration->view_website ?? 'Website tidak tersedia' }}</a>
                            </li>
                        </ul>
                        
                        {{-- Mini Map --}}
                        <div class="mt-6 rounded-xl overflow-hidden border border-white/10">
                            <iframe class="w-full h-[120px]" src="{{ $configuration->embed_map ?? '' }}" 
                                    style="border:0;" allowfullscreen="" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Bottom Bar --}}
        <div class="modern-footer__bottom">
            <div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-7xl">
                <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                    <p class="text-gray-500 text-sm">
                        © {{ date('Y') }} Alumni Universitas Andalas. All rights reserved.
                    </p>
                    <div class="flex gap-6 text-sm text-gray-500">
                        <a href="#" class="hover:text-secondary transition-colors">Privacy Policy</a>
                        <a href="#" class="hover:text-secondary transition-colors">Terms of Service</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <style>
        html {
            scroll-behavior: smooth;
        }

        #myBtn {
            display: none;
            /* Hidden by default */
            position: fixed;
            /* Fixed/sticky position */
            bottom: 20px;
            /* Place the button at the bottom of the page */
            right: 30px;
            /* Place the button 30px from the right */
            z-index: 99;
            /* Make sure it does not overlap */
            border: none;
            /* Remove borders */
            outline: none;
            /* Remove outline */


            cursor: pointer;
            /* Add a mouse pointer on hover */
            padding: 1rem;
            /* Some padding */

        }

        ::-webkit-scrollbar {
            width: 10px;
            height: 4px;
            display: block;
        }

        ::-webkit-scrollbar:hover {
            display: block;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 8px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>
    <button onclick="topFunction()" id="myBtn" title="Back to top"
        class="text-[#008B4B] hover:text-[#A48734] transition ease-in-out duration-500">
        <svg width="2rem" height="2rem" viewBox="0 0 16 16" class="bi bi-arrow-up-square-fill"
            fill="currentColor" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd"
                d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm3.354 8.354a.5.5 0 1 1-.708-.708l3-3a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1-.708.708L8.5 6.207V11a.5.5 0 0 1-1 0V6.207L5.354 8.354z" />
        </svg>
    </button>


    <script>
        // Get the button:
        let mybutton = document.getElementById("myBtn");

        // When the user scrolls down 20px from the top of the document, show the button
        window.onscroll = function() {
            scrollFunction()
        };

        function scrollFunction() {
            if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                mybutton.style.display = "block";
            } else {
                mybutton.style.display = "none";
            }
        }

        // When the user clicks on the button, scroll to the top of the document
        function topFunction() {
            document.body.scrollTop = 0; // For Safari
            document.documentElement.scrollTop = 0; // For Chrome, Firefox, IE and Opera
        }
    </script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit">
    </script>
    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'id',
                includedLanguages: 'en,id,ar,cn,fr,de,es',
                layout: google.translate.TranslateElement.InlineLayout.SIMPLE
            }, 'google_translate_element');
        }
    </script>
    
    <!-- AOS Animation Library -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-out-cubic',
            once: true,
            offset: 50
        });
    </script>
</body>

</html>
