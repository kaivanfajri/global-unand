<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/flowbite@2.4.1/dist/flowbite.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style type="text/css">
        .normal * {
            all: revert !important;
        }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "hijau-unand": "#008B4B",
                        "gray": "#57606A",
                        "darkgreen": "#06A192",
                        "dropdown-green": "#048A89",
                        "lightgreen": "#97F5D2",
                        "yellow": "#EAC54F",
                        "almost-black": "#1E1E1E",
                        "almost-white": "#F6F8FA",
                        "gradient1l": "#11C318",
                        "gradient1r": "#F6821F",
                        "orange": "#D4A72C",
                    },
                    fontFamily: {
                        "poppins": ['Poppins', 'sans-serif'],
                    },
                    container: {
                        center: true,
                    },
                    backgroundColor: {
                        'blue-overlay': "rgba(0,0,255,0.4)",
                    },
                },
            },
        }
    </script>
    <style>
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

        html {
            scroll-behavior: smooth;
        }


        /* float button back to top */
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
    </style>
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('/') }}assets/img/apple-icon.png">
    <link rel="icon" type="image/png" href="{{ asset('/') }}assets/img/favicon.png">
    <title>
        @yield('title')
    </title>
</head>

<body class="font-poppins">
    {{-- Header --}}
    <div class="sticky top-0 z-50">
        {{-- Icon Sosmed --}}

        @php
            $setting = DB::table('tb_setting')->first();
        @endphp
        <nav class="px-12 sm:px-24 xl:px-32 h-8 sm:h-10 xl:h-12 bg-hijau-unand flex justify-end">
            <div class="container flex flex-row items-center justify-end gap-4 sm:gap-6 xl:gap-8">
                <a href="https://api.whatsapp.com/send?phone={{ $setting->whatsapp }}" target="_blank">

                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1"
                        id="Capa_1" x="0px" y="0px" viewBox="0 0 24 24" style="enable-background:new 0 0 24 24;"
                        xml:space="preserve" class="w-4 h-4 sm:h-5 sm:w-5 xl:w-6 xl:h-6">
                        <g id="WA_Logo">
                            <g>
                                <path style="fill-rule:evenodd;clip-rule:evenodd;"
                                    d="M20.463,3.488C18.217,1.24,15.231,0.001,12.05,0    C5.495,0,0.16,5.334,0.157,11.892c-0.001,2.096,0.547,4.142,1.588,5.946L0.057,24l6.304-1.654    c1.737,0.948,3.693,1.447,5.683,1.448h0.005c6.554,0,11.89-5.335,11.893-11.893C23.944,8.724,22.708,5.735,20.463,3.488z     M12.05,21.785h-0.004c-1.774,0-3.513-0.477-5.031-1.378l-0.361-0.214l-3.741,0.981l0.999-3.648l-0.235-0.374    c-0.99-1.574-1.512-3.393-1.511-5.26c0.002-5.45,4.437-9.884,9.889-9.884c2.64,0,5.122,1.03,6.988,2.898    c1.866,1.869,2.893,4.352,2.892,6.993C21.932,17.351,17.498,21.785,12.05,21.785z M17.472,14.382    c-0.297-0.149-1.758-0.868-2.031-0.967c-0.272-0.099-0.47-0.149-0.669,0.148s-0.767,0.967-0.941,1.166    c-0.173,0.198-0.347,0.223-0.644,0.074c-0.297-0.149-1.255-0.462-2.39-1.475c-0.883-0.788-1.48-1.761-1.653-2.059    s-0.018-0.458,0.13-0.606c0.134-0.133,0.297-0.347,0.446-0.521C9.87,9.97,9.919,9.846,10.019,9.647    c0.099-0.198,0.05-0.372-0.025-0.521C9.919,8.978,9.325,7.515,9.078,6.92c-0.241-0.58-0.486-0.501-0.669-0.51    C8.236,6.401,8.038,6.4,7.839,6.4c-0.198,0-0.52,0.074-0.792,0.372c-0.272,0.298-1.04,1.017-1.04,2.479    c0,1.463,1.065,2.876,1.213,3.074c0.148,0.198,2.095,3.2,5.076,4.487c0.709,0.306,1.263,0.489,1.694,0.626    c0.712,0.226,1.36,0.194,1.872,0.118c0.571-0.085,1.758-0.719,2.006-1.413c0.248-0.694,0.248-1.29,0.173-1.413    C17.967,14.605,17.769,14.531,17.472,14.382z"
                                    fill="#ffffff" />
                            </g>
                        </g>
                    </svg>
                </a>
                <a href="https://www.facebook.com/{{ $setting->facebook }}" target="_blank">
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1"
                        id="Capa_1" x="0px" y="0px" viewBox="0 0 24 24" style="enable-background:new 0 0 24 24;"
                        xml:space="preserve" class="w-4 h-4 sm:h-5 sm:w-5 xl:w-6 xl:h-6">
                        <g>
                            <path
                                d="M24,12.073c0,5.989-4.394,10.954-10.13,11.855v-8.363h2.789l0.531-3.46H13.87V9.86c0-0.947,0.464-1.869,1.95-1.869h1.509   V5.045c0,0-1.37-0.234-2.679-0.234c-2.734,0-4.52,1.657-4.52,4.656v2.637H7.091v3.46h3.039v8.363C4.395,23.025,0,18.061,0,12.073   c0-6.627,5.373-12,12-12S24,5.445,24,12.073z"
                                fill="#F3F3F3" />
                        </g>
                    </svg>
                </a>
                <a href="https://www.instagram.com/dirkermahil_unand" target="_blank">
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1"
                        id="Capa_1" x="0px" y="0px" viewBox="0 0 24 24" style="enable-background:new 0 0 24 24;"
                        xml:space="preserve" class="w-4 h-4 sm:h-5 sm:w-5 xl:w-6 xl:h-6">
                        <g>
                            <path
                                d="M12,2.162c3.204,0,3.584,0.012,4.849,0.07c1.308,0.06,2.655,0.358,3.608,1.311c0.962,0.962,1.251,2.296,1.311,3.608   c0.058,1.265,0.07,1.645,0.07,4.849c0,3.204-0.012,3.584-0.07,4.849c-0.059,1.301-0.364,2.661-1.311,3.608   c-0.962,0.962-2.295,1.251-3.608,1.311c-1.265,0.058-1.645,0.07-4.849,0.07s-3.584-0.012-4.849-0.07   c-1.291-0.059-2.669-0.371-3.608-1.311c-0.957-0.957-1.251-2.304-1.311-3.608c-0.058-1.265-0.07-1.645-0.07-4.849   c0-3.204,0.012-3.584,0.07-4.849c0.059-1.296,0.367-2.664,1.311-3.608c0.96-0.96,2.299-1.251,3.608-1.311   C8.416,2.174,8.796,2.162,12,2.162 M12,0C8.741,0,8.332,0.014,7.052,0.072C5.197,0.157,3.355,0.673,2.014,2.014   C0.668,3.36,0.157,5.198,0.072,7.052C0.014,8.332,0,8.741,0,12c0,3.259,0.014,3.668,0.072,4.948c0.085,1.853,0.603,3.7,1.942,5.038   c1.345,1.345,3.186,1.857,5.038,1.942C8.332,23.986,8.741,24,12,24c3.259,0,3.668-0.014,4.948-0.072   c1.854-0.085,3.698-0.602,5.038-1.942c1.347-1.347,1.857-3.184,1.942-5.038C23.986,15.668,24,15.259,24,12   c0-3.259-0.014-3.668-0.072-4.948c-0.085-1.855-0.602-3.698-1.942-5.038c-1.343-1.343-3.189-1.858-5.038-1.942   C15.668,0.014,15.259,0,12,0z"
                                fill="#F3F3F3" />
                            <path
                                d="M12,5.838c-3.403,0-6.162,2.759-6.162,6.162c0,3.403,2.759,6.162,6.162,6.162s6.162-2.759,6.162-6.162   C18.162,8.597,15.403,5.838,12,5.838z M12,16c-2.209,0-4-1.791-4-4s1.791-4,4-4s4,1.791,4,4S14.209,16,12,16z"
                                fill="#F3F3F3" />
                            <circle cx="18.406" cy="5.594" r="1.44" fill="#F3F3F3" />
                        </g>
                    </svg>
                </a>
                <style type="text/css">
                    #google_translate_element span {
                        color: white !important;
                    }
                </style>
                <div id="google_translate_element" class="normal m-1"></div>
            </div>
        </nav>
        {{-- Navbar Besar --}}
        <div class="bg-white shadow-md">
            <header
                class="container h-20 sm:h-24 xl:h-32 flex items-center justify-between font-medium px-4 sm:px-8 2xl:px-0">
                <div class="flex flex-wrap items-center justify-between w-full xl:w-auto py-4">
                    @if(empty($setting->logo2))
                        <div class="flex flex-row gap-4 items-center justify-start">
                            <img src="{{ asset('images/'. $setting->logo) }}" alt="Logo Unand" class=" h-14 sm:h-16 0 xl:h-20">
                            <div class="flex flex-col text-almost-black text-sm sm:text-base xl:text-xl justify-center">
                                <p class="text-orange">World Class University Program</p>
                                <p class="text-hijau-unand">Universitas Andalas</p>
                            </div>
                        </div>
                    @else
                        <div class="flex flex-row gap-4 items-center justify-between">
                            <img src="{{ asset('images/'. $setting->logo) }}" alt="Logo Unand" class=" h-14 sm:h-16  xl:h-20">
                            <img src="{{ asset('images/'. $setting->logo2) }}" alt="Logo top 10" class="w-[10.5rem] h-[10.5rem] sm:w-48 sm:h-48 xl:w-72 xl:h-72 object-contain hidden md:block">
                            <div class="flex flex-col text-almost-black text-sm sm:text-base xl:text-xl justify-center">
                                <p class="text-orange">Direktorat Kerjasama</p>
                                <p class="text-orange">dan Hilirisasi Riset</p>
                                <p class="text-hijau-unand">Universitas Andalas</p>
                            </div>
                        </div>
                    @endif
                <button type="button" data-drawer-target="drawer-navigation" data-drawer-show="drawer-navigation" aria-controls="drawer-navigation"class="xl:hidden inline-flex items-center justify-center p-2 w-10 h-10 ml-3 text-sm text-gray-500 rounded-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-hijau-unand">
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15"/>
                    </svg>
                </button>
                <div id="drawer-navigation" class="fixed top-0 left-0 z-40 w-64 h-screen p-4 overflow-y-auto transition-transform -translate-x-full bg-white xl:hidden shadows-md" tabindex="-1" aria-labelledby="drawer-navigation-label">
                    <h5 id="drawer-navigation-label" class="text-base font-semibold text-hijau-unand px-2 uppercase">Menu</h5>
                    <button type="button" data-drawer-hide="drawer-navigation" aria-controls="drawer-navigation" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 absolute top-2.5 right-2.5 inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white" >
                        <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                        <span class="sr-only">Close menu</span>
                    </button>
                    <div class="py-4 overflow-y-auto">
                        <!-- Navbar Minimaze -->
                        <ul class="space-y-2 font-medium">
                            @php
                                $navbar = DB::table('tb_navbar')
                                    ->whereNull('parent_id')
                                    ->get();
                            @endphp
                            @foreach($navbar as $i => $isi)
                                @php
                                $subnavbar = DB::table('tb_navbar')
                                    ->where('parent_id', $isi->navbar_id)
                                    ->get();
                                @endphp
                            @if(count($subnavbar))
                            <li>
                                <button type="button" class="flex items-center uppercase w-full p-2 text-base text-hijau-unand transition duration-75 rounded-lg group   hover:bg-gray-100" aria-controls="dropdown-example{{$i}}" data-collapse-toggle="dropdown-example{{$i}}">
                                  <span class="flex-1 text-left whitespace-nowrap  ">{{$isi->title}}</span>
                                  <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                   <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                               </svg>
                           </button>
                           <ul id="dropdown-example{{$i}}" class="hidden py-2 space-y-2 text-hijau-unand">
                            @foreach($subnavbar as $y => $isi_sub)
                            <li>
                                <a href="{{ env('ASSET_URL') }}{{$isi_sub->url}}" class="flex items-center w-full p-2 text-gray-900 transition duration-75 rounded-lg pl-6 hover:bg-gray-100">{{$isi_sub->title}}</a>
                            </li>
                            @endforeach
                        </ul>
                    </li>
                    @else
                    <li>
                        <a href="{{ env('ASSET_URL') }}{{$isi->url}}" class="flex items-center p-2 text-hijau-unand rounded-lg hover:bg-gray-100 group">{{$isi->title}}</a>
                    </li>
                    @endif
                    @endforeach
                </ul>
                <!-- END Navbar Minimaze -->
            </div>

            </header>


            <div class="px-4 h-auto bg-hijau-unand flex">
             {{-- Nav Bar --}}
             <div class="container px-8 justify-start hidden uppercase xl:flex flex-wrap gap-4 text-white w-full">
                @php
                    $navbar = DB::table('tb_navbar')->whereNull('parent_id')->get();
                @endphp

                 @foreach ($navbar as $i => $isi)
                 @php
                     $subnavbar = DB::table('tb_navbar')
                         ->where('parent_id', $isi->navbar_id)
                         ->get();
                 @endphp
                 @if (count($subnavbar))
                     <div>
                         <button id="dropdownHoverButton{{ $i }}"
                             data-dropdown-toggle="dropdownHover{{ $i }}"
                             data-dropdown-trigger="hover"
                             class=" uppercase text-white text-lg 2xl:text-xl focus:ring-2 focus:outline-none focus:ring-blue-300 whitespace-nowrap font-medium rounded-lg px-2 py-2.5 text-center inline-flex items-center"
                             type="button">
                             {{ $isi->title }}
                             <svg class="w-2.5 h-2.5 ml-2.5" aria-hidden="true"
                                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                 <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                     stroke-width="2" d="m1 1 4 4 4-4" />
                             </svg>
                         </button>
                         <div id="dropdownHover{{ $i }}"
                             class="z-10 hidden bg-white divide-y divide-gray-100 shadow min-w-44">
                             <ul class="py-2 text-sm text-gray-700 dark:text-gray-200 list-none"
                                 aria-labelledby="dropdownHoverButton{{ $i }}">
                                 @foreach ($subnavbar as $y => $isi_sub)
                                     <li class="relative">
                                         <a href="{{ env('ASSET_URL') }}{{ $isi_sub->url }}"
                                             class="block px-4 py-2 hover:bg-gray-100">{{ $isi_sub->title }}</a>
                                     </li>
                                 @endforeach
                             </ul>
                             <hr class="bg-dropdown-green h-1">
                         </div>
                     </div>
                    @else
                     <a href="{{ env('ASSET_URL') }}{{ $isi->url }}" rel="noopener noreferrer"
                                class="px-2 py-2 text-white whitespace-nowrap inline-flex items-center text-lg 2xl:text-xl font-medium">{{ $isi->title }}</a>
                        @endif
                    @endforeach
                </div>
            </div>

        </div>
    </div>
    @yield('content')
    {{-- Footer --}}
    <footer>
        <div class="bg-gradient-to-r from-gradient1l to-gradient1r h-5"></div>
        <div class="bg-almost-black h-auto">
            <div class="flex flex-col sm:flex-row gap-8 sm:gap-0 container py-8 justify-between">
                <div class="flex flex-col gap-8 px-4 sm:px-0">
                    <div class="flex flex-row gap-2 sm:gap-4 xl:gap-6">
                        <img src="/images/unand.png" alt="Logo Unand"
                            class="w-14 h-14 sm:w-16 sm:h-16 xl:w-20 xl:h-20">
                        <div class="flex flex-col text-almost-black text-xl justify-center">
                            <p class="text-yellow text-2xl sm:text-3xl xl:text-4xl font-semibold">Universitas Andalas
                            </p>

                            @php
                                $setting = DB::table('tb_setting')->first();
                            @endphp
                            <p class="text-almost-white text-sm sm:text-base xl:text-xl">{{ $setting->alamat }}</p>
                        </div>
                    </div>
                    <div class="flex flex-col gap-4 sm:gap-0 sm:flex-row justify-between">
                        <!--  <div class="flex flex-col gap-2 pl-3">
                            <ul class="text-darkgreen font-medium flex flex-col gap-2">
                                <li>Home</li>
                                <li>About Age</li>
                                <li>Study At Unand</li>
                                <li>Study Abroad</li>
                                <li>Research</li>
                                <li>Events</li>
                                <li>News</li>
                            </ul>
                        </div> -->
                        <div class="flex flex-row gap-8 pl-3 sm:pl-0">
                            <div class="flex flex-col gap-2">
                                <ul class="text-darkgreen font-medium flex flex-col gap-2">
                                    <li>Phone</li>
                                    <li>Email</li>
                                    <li>Instagram</li>
                                    <li>Facebook</li>
                                    <li>WhatsApp</li>
                                    <li>Youtube</li>
                                </ul>
                            </div>
                            <div class="flex flex-col gap-2">
                                <ul class="text-almost-white font-medium flex flex-col gap-2">
                                    <li>:<a href="tel:{{ $setting->phone }}" class="hover:text-yellow" target="_blank"> {{ $setting->phone }}</a></li>
                                    <li>:<a href="mailto:{{ $setting->email }}" class="hover:text-yellow" target="_blank"> {{ $setting->email }}</a> </li>
                                    <li>:<a href="https://www.instagram.com/{{ $setting->intagram }}" class="hover:text-yellow" target="_blank"> <span>@</span>{{ $setting->intagram }}</a> </li>
                                    <li>:<a href="https://www.facebook.com/{{ $setting->facebook }}" target="_blank" class="hover:text-yellow"> {{ $setting->facebook }}</a></li>
                                    <li>:<a href="https://wa.me/{{ $setting->whatsapp }}" target="_blank" class="hover:text-yellow"> +{{ $setting->whatsapp }}</a> </li>
                                    <li>:<a href="https://www.youtube.com/{{ $setting->youtube }}" target="_blank" class="hover:text-yellow"> {{ $setting->youtube }}</a></li>
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="flex flex-col gap-8">
                    <h1 class="text-white font-semibold text-3xl pl-7 sm:pl-0">Maps</h1>
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7978.615547850133!2d100.45451771385079!3d-0.9166073136285301!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2fd4b7969c6d51df%3A0xe826014ce459af90!2sAndalas%20University!5e0!3m2!1sen!2sid!4v1697014522681!5m2!1sen!2sid"
                        class="lg:w-[650px] lg:h-[350px] p-4 w-96 h-96 pl-7 sm:pl-0" style="border:0;"
                        allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.4.1/dist/flowbite.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    {{-- float button back to top --}}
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
</body>

</html>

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
<script>
    const swiper = new Swiper('.swiper', {
        direction: 'horizontal',
        autoHeight: true,
        speed: 1000,
        loop: 'true',
        effect: 'fade',
        fadeEffect: {
            crossFade: true,
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true
        },
        autoplay: {
            delay: 3000,
        }
    })
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
@php
    $kriteria = DB::table('tb_kriteriamitra')->get();
    $dataset = [];
    foreach ($kriteria as $k) {
        $mitra_count = DB::table('tb_mitra')
            ->where('kriteriamitra_id', $k->id)
            ->count();
        $dataset[] = $mitra_count;
    }
@endphp
<script>
    function decodeHtml(html) {
        const txt = document.createElement("textarea");
        txt.innerHTML = html;
        return txt.value;
    }
    const pieChart = new Chart(document.getElementById('mitra-pie-chart'), {
        type: 'pie',
        data: {
            labels: [
                @foreach ($kriteria as $label)
                    decodeHtml('{{ $label->klasifikasimitra }}'),
                @endforeach
            ],
            datasets: [{
                label: 'Mitra',
                data: [
                    @foreach ($dataset as $data)
                        decodeHtml({{ $data }}),
                    @endforeach
                ],
                backgroundColor: [
                    @foreach ($kriteria as $color)
                        decodeHtml(`{{ $color->chart_color }}`),
                    @endforeach
                ],
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false,
                }
            }
        }
    })
</script>
