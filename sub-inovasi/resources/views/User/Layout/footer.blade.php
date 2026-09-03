@foreach ($settings as $data)
    <footer>
        <div class="bg-gradient-to-r from-gradient1l to-gradient1r h-5"></div>
        <div class="bg-almost-black h-auto">
            <div class="flex flex-col sm:flex-row gap-8 sm:gap-0 container py-8 justify-between">
                <div class="flex flex-col gap-8 px-4 sm:px-0">
                    <div class="flex flex-row gap-2 sm:gap-4 xl:gap-6">
                        <img src="/images/unand.png" alt="Logo Unand" class="w-14 h-14 sm:w-16 sm:h-16 xl:w-20 xl:h-20">
                        <div class="flex flex-col text-almost-black text-xl justify-center">
                            <p class="text-yellow text-2xl sm:text-3xl xl:text-4xl font-semibold">Universitas Andalas</p>
                            <p class="text-almost-white text-sm sm:text-base xl:text-[15px]">{{ $data->alamat }}</p>
                        </div>
                    </div>
                    <div class="flex flex-col gap-4 sm:gap-0 sm:flex-row justify-between">
                        <div class="flex flex-col gap-2 pl-3">
                            <ul class="text-darkgreen font-medium flex flex-col gap-2">
                                <a href="{{ route('home_user') }}">
                                    <li>Home</li>
                                </a>
                                <a href="{{ route('tentangkami') }}">
                                    <li>Tentang Kami</li>
                                </a>
                                <a href="{{ route('produks') }}">
                                    <li>Produk</li>
                                </a>
                                <a href="{{ route('beritas') }}">
                                    <li>Berita</li>
                                </a>
                                <a href="https://sikav.kemdikbud.go.id/" target="_blank">
                                    <li>Estimasi Nilai Inovasi</li>
                                </a>
                            </ul>
                        </div>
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
                                    <li>:<a href="tel:{{ $data->phone }}" class="hover:text-yellow" target="_blank"> {{ $data->phone }}</a></li>
                                    <li>:<a href="mailto:{{ $data->email }}" class="hover:text-yellow" target="_blank"> {{ $data->email }}</a> </li>
                                    <li>:<a href="https://www.instagram.com/{{ $data->instagram }}" class="hover:text-yellow" target="_blank"> <span>@</span>{{ $data->instagram }}</a> </li>
                                    <li>:<a href="https://www.facebook.com/{{ $data->facebook }}" target="_blank" class="hover:text-yellow"> {{ $data->facebook }}</a></li>
                                    <li>:<a href="https://wa.me/{{ $data->whatsapp }}" target="_blank" class="hover:text-yellow"> +{{ $data->whatsapp }}</a> </li>
                                    <li>:<a href="https://www.youtube.com/{{ $data->youtube }}" target="_blank" class="hover:text-yellow"> {{ $data->youtube }}</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-8">
                    <h1 class="text-white font-semibold text-3xl pl-7 sm:pl-0">Maps</h1>
                    <iframe src="{{ $data->maps }}" class="lg:w-[650px] lg:h-[350px] p-4 w-96 h-96 pl-7 sm:pl-0"
                        style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </footer>
@endforeach
<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.8.1/flowbite.min.js"></script>
<script type="text/javascript">
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'id',
            includedLanguages: 'en,id,es,fr,de,zh,ru',
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE
        }, 'google_translate_element');
    }
</script>

<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit">
</script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    const swiper = new Swiper('.swiper', {
        // Optional parameters
        direction: 'horizontal',
        grabCursor: 'false',
        loop: 'true',

        // Navigation arrows
        navigation: {
            nextEl: '.next-button',
            prevEl: '.prev-button',
        },

        // And if we need scrollbar
        scrollbar: {
            el: '.swiper-scrollbar',
        },
    });

    const paginationButton = document.querySelectorAll('.custom-pagination button[data-slide]');
    paginationButton.forEach(button => {
        button.addEventListener('click', function() {
            const slideIndex = parseInt(this.getAttribute('data-slide'))
            swiper.slideTo(slideIndex);
        });
    });
</script>
</body>

</html>
