<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.8.1/flowbite.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins">
    <link rel="icon" type="image/png" href="{{ asset('assets') }}/img/Logo.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "hijau-unand": "#008B4B",
                        "gray": "#57606A",
                        "darkgreen": "#06A192",
                        "darkblue": "#014D5D",
                        "dropdown-green": "#048A89",
                        "lightgreen": "#97F5D2",
                        "yellow": "#EAC54F",
                        "orange": "#D4A72C",
                        "almost-black": "#1E1E1E",
                        "almost-white": "#F6F8FA",
                        "gradient1l": "#11C318",
                        "gradient1r": "#F6821F",
                    },
                    fontFamily: {
                        "poppins": ['Poppins'],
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
    <style type="text/css">
        #google_translate_element span {
            color: white !important;
        }

        .normal * {
            all: revert !important;
        }
    </style>
    <title>@yield('title') - Hilirisasi UNAND</title>
</head>

<body class="font-poppins">
    {{-- Header --}}
