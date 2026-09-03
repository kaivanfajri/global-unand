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
                    <i class="fa fa-info-circle mr-2"></i> Tentang Kami
                </span>
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-serif font-bold text-primary mb-6">
                    Profil IKA UNAND
                </h1>
                <div class="gradient-divider mx-auto mb-8"></div>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Ikatan Keluarga Alumni Universitas Andalas
                </p>
            </div>
        </div>
    </section>

    {{-- Profile Content --}}
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-4xl">
            <div class="prose prose-lg max-w-none" data-aos="fade-up">
                <div class="bg-gray-50 rounded-3xl p-8 md:p-12 border border-gray-200">
                    {!! $config->profile ?? "<p class='text-gray-500 text-center'>Profile belum di set</p>" !!}
                </div>
            </div>

            {{-- Share Section --}}
            <div class="mt-12 pt-8 border-t border-gray-200" data-aos="fade-up">
                <h3 class="text-xl font-bold text-primary mb-6 text-center">Bagikan Halaman Ini</h3>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" 
                       target="_blank"
                       class="share-btn share-btn--facebook">
                        <i class="fa fa-facebook"></i>
                        <span>Facebook</span>
                    </a>
                    <a href="https://api.whatsapp.com/send?text={{ urlencode(request()->url()) }}" 
                       target="_blank"
                       class="share-btn share-btn--whatsapp">
                        <i class="fa fa-whatsapp"></i>
                        <span>WhatsApp</span>
                    </a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}" 
                       target="_blank"
                       class="share-btn share-btn--linkedin">
                        <i class="fa fa-linkedin"></i>
                        <span>LinkedIn</span>
                    </a>
                    <a href="https://t.me/share/url?url={{ urlencode(request()->url()) }}" 
                       target="_blank"
                       class="share-btn share-btn--telegram">
                        <i class="fa fa-telegram"></i>
                        <span>Telegram</span>
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}" 
                       target="_blank"
                       class="share-btn share-btn--twitter">
                        <i class="fa fa-twitter"></i>
                        <span>Twitter</span>
                    </a>
                    <button onclick="copyToClipboard('{{ request()->url() }}')" 
                            class="share-btn share-btn--copy">
                        <i class="fa fa-link"></i>
                        <span>Copy Link</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- Mission Cards --}}
    <section class="py-16 bg-gradient-to-b from-gray-50 to-white">
        <div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-6xl">
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white rounded-3xl p-8 border border-gray-200 hover:shadow-xl transition-all" data-aos="fade-up">
                    <div class="w-16 h-16 bg-gradient-to-br from-primary to-teal rounded-2xl flex items-center justify-center mb-6">
                        <i class="fa fa-eye text-2xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-primary mb-4">Visi</h3>
                    <p class="text-gray-600">Menjadi organisasi alumni terdepan yang berkontribusi aktif dalam kemajuan pendidikan dan pembangunan bangsa.</p>
                </div>

                <div class="bg-white rounded-3xl p-8 border border-gray-200 hover:shadow-xl transition-all" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 bg-gradient-to-br from-teal to-secondary rounded-2xl flex items-center justify-center mb-6">
                        <i class="fa fa-rocket text-2xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-primary mb-4">Misi</h3>
                    <p class="text-gray-600">Membangun jaringan alumni yang solid, memfasilitasi pengembangan karir, dan mendukung almamater tercinta.</p>
                </div>

                <div class="bg-white rounded-3xl p-8 border border-gray-200 hover:shadow-xl transition-all" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 bg-gradient-to-br from-secondary to-primary rounded-2xl flex items-center justify-center mb-6">
                        <i class="fa fa-heart text-2xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-primary mb-4">Nilai</h3>
                    <p class="text-gray-600">Integritas, Kolaborasi, Keunggulan, Kepedulian, dan Inovasi dalam setiap langkah organisasi.</p>
                </div>
            </div>
        </div>
    </section>

    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                alert('Link berhasil disalin!');
            });
        }
    </script>
@endsection
