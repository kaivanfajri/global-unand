@extends('User.Layout.index')
@section('title', 'Detail Produk')
@section('content')

    <main>
        <div class="my-16 container">
            <div class="flex flex-col xl:flex-row justify-between gap-16 p-4 md:p-8">
                <div class="rounded-3xl shadow-md flex flex-col items-center justify-center p-4 gap-6 w-full xl:w-1/2">
                    @foreach ($produkimages as $data)
                        <img src="{{ asset('assets/foto').'/'.$data->image }}" class="rounded-2xl w-full">
                    @endforeach
                    <div class="flex flex-row p-4 bg-white rounded-2xl shadow-md gap-4 w-full justify-between overflow-x-scroll">
                        @foreach ($produkimages1 as $data)
                            <img src="{{ asset('assets/foto').'/'.$data->image }}" class="rounded-xl w-[150px] h-auto">
                        @endforeach
                    </div>
                </div>
                <div class="flex flex-col w-full xl:w-1/2 gap-4 items-start p-4">
                    <div class="flex flex-col gap-6">
                        <h1 class="font-semibold text-dropdown-green text-3xl">{{ $produks->nama_produk }}</h1>
                        <p class="text-xl"><span class="font-medium">{!! $produks->konten_produk !!}</p>
                    </div>

                    <!-- <div class="flex items-start justify-start">
                        @foreach ($settings as $item)
                        <form action="mailto:{{ $item->email }}?subject=Mau%20Beli" method="post" enctype="text/plain" target="_blank">
                        @endforeach
                            <input type="hidden" value="{{ $produks->nama_produk }}" name="Nama Produk">
                            <input type="hidden" value="{{ $produks->nama_kategori }}" name="Nama Kategori">
                            <button type="submit" class="bg-[#F8C910] rounded-full px-5 py-5 text-white font-medium text-xl my-4">Hubungi Kami</button>
                        </form>
                    </div> -->

					<div class="flex space-x-2">
                    @if ($produks->video_produk != NULL)
                    <a href="{{ $produks->video_produk }}" target="_blank" class="bg-[#001524] rounded-2xl px-3 py-3 text-white font-medium text-sm my-4 hover:bg-[#B5CB99] hover:text-black">Video Produk</a>
                    @endif
                    @if ($produks->file_produk != NULL)
                    <a href="{{ asset('') }}../assets/foto/{{ $produks->file_produk }}" target="_blank" class="bg-[#001524] rounded-2xl px-3 py-3 text-white font-medium text-sm my-4 hover:bg-[#B5CB99] hover:text-black">Spesifikasi Teknis Produk</a>
                    @endif
                    </div>

                    <div class="flex items-start justify-start">
                        <button data-modal-target="defaultModal" data-modal-toggle="defaultModal" class="bg-[#F8C910] rounded-full px-5 py-5 text-white font-medium text-xl my-4" type="button">
                            Hubungi Kami
                        </button>
                        <div id="defaultModal" tabindex="-1" aria-hidden="true" class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
                            <div class="relative w-full max-w-2xl max-h-full">
                                <div class="relative bg-white rounded-lg shadow-md">
                                    <div class="flex items-start justify-between p-4 border-b rounded-t">
                                        <h3 class="text-xl font-semibold text-hijau-unand">
                                            Hubungi Kami
                                        </h3>
                                        <button type="button" class="text-gray-400 bg-transparent hover:bg-slate-900 hover:text-slate-300 rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center" data-modal-hide="defaultModal">
                                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                            </svg>
                                            <span class="sr-only">Close modal</span>
                                        </button>
                                    </div>
                                    <div class="p-6 space-y-4">
                                        <form class="space-y-4" id="emailForm"> 
                                            <div>
                                                <label for="nama" class="block mb-2 text-xl font-medium text-hijau-unand">Nama</label>
                                                <input type="text" name="nama" id="nama" class="bg-gray-50 border border-gray-300 text-hijau-unand text-sm rounded-lg focus:ring-slate-500 focus:border-slate-900 block w-full p-2.5" placeholder="Masukkan Nama Kamu Disini" required>
                                            </div>
                                            <div>
                                                <label for="notelp" class="block mb-2 text-xl font-medium text-hijau-unand">Nomor Telpon</label>
                                                <input type="text" name="notelp" id="notelp" class="bg-gray-50 border border-gray-300 text-hijau-unand text-sm rounded-lg focus:ring-slate-500 focus:border-slate-900 block w-full p-2.5" placeholder="Masukkan Nomor Telpon Kamu Disini" required>
                                            </div>
                                            <div>
                                                <label for="email" class="block mb-2 text-xl font-medium text-hijau-unand">Email</label>
                                                <input type="email" name="email" id="email" class="bg-gray-50 border border-gray-300 text-hijau-unand text-sm rounded-lg focus:ring-slate-500 focus:border-slate-900 block w-full p-2.5" placeholder="Masukkan Email Kamu Disini" required>
                                            </div>
                                            <div>
                                                <label for="pesan" class="block mb-2 text-xl font-medium text-hijau-unand">Pesan</label>
                                                <textarea rows="4" name="pesan" id="pesan" class="bg-gray-50 border border-gray-300 text-hijau-unand text-sm rounded-lg focus:ring-slate-500 focus:border-slate-900 block w-full p-2.5" placeholder="Masukkan Pesan Kamu Disini" required></textarea>
                                            </div>
                                            <div>
                                                <button class="bg-[#F8C910] rounded-full px-4 py-2 text-white font-medium text-xl" type="button" onclick="kirim()">
                                                    Hubungi Kami
                                                </button>
                                            </div>
                                        </form>
                                        @foreach ($settings as $item)
                                        <script type="text/javascript">
                                          function kirim() {
                                            var nama = document.getElementById('nama').value;
                                            var email = document.getElementById('email').value;
                                            var notelp = document.getElementById('notelp').value;
                                            var pesan = document.getElementById('pesan').value;
                                            var nama_produk = '{{ $produks->nama_produk }}';

                                            // Konfigurasi subjek dan isi email
                                            var subject = nama_produk;
                                            var body = "Nama: " + nama + "\nEmail: " + email + "\nPesan: " + pesan;

                                            // Membuat tautan "mailto" dengan subjek dan isi email
                                            var emailLink = "mailto:{{ $item->email }}?subject=" + encodeURIComponent(subject) + "&body=" + encodeURIComponent(body);

                                            // Membuka aplikasi email
                                            window.open(emailLink, "_blank");
                                          }
                                        </script>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="my-8 md:my-16 p-8 flex flex-col gap-8">
                <h1 class="text-3xl font-semibold uppercase px-2">Produk lain :</h1>
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-10 place-content-center place-items-center pt-9">
                    @foreach ($produkss as $data)
                    <div class="rounded-xl p-4 bg-white flex flex-col gap-5 shadow-md">
                        <img src="{{ asset('assets/foto').'/'.$data->image }}" class="rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none">
                            <path d="M3 3H83H163" stroke="#D4A72C" stroke-width="6" stroke-linecap="round"/>
                        </svg>
                        <h5 class="font-bold text-3xl text-almost-black">{{ $data->nama_produk }}</h5>
                        <div style="margin-bottom: 10px;"><br>
                            <a href="{{ route('detailproduks', $data->slug) }}" class="ring-2 ring-darkgreen rounded-full px-2 py-3 text-darkgreen font-medium text-xl">
                                Selengkapnya
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </main>

@endsection
