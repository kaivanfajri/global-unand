@extends('landing_page.welcome')

@section('title')
    Kerjasama
@endsection

@section('content')
    <div
        class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-80 bg-[url({{ asset('/') }}images/unand7.png)]  object-cover bg-cover bg-center">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-semibold flex items-center justify-center text-hijau-unand">
            Pengajuan Kerja Sama</h1>
    </div>
    <div class="container mx-auto my-8">
        <section class="w-full p-4 rounded-xl bg-white drop-shadow-md h-fit">
            <div class="relative mt-1">
                <h1 class="font-semibold text-xl text-yellow relative z-10">Pengajuan</h1>
                <div class="absolute w-20 h-1 bg-lightgreen bottom-1 -mb-2 transform z-0"></div>
            </div>
            <form method="POST" action="{{ route('tambahpengajuan') }}" enctype="multipart/form-data">
                @csrf
                <div class="flex flex-col px-2 py-4 gap-3">
                    <label class="flex flex-col gap-1"><span class="text-base font-medium text-gray-900">Nomor
                            Dokumen</span>
                            <input class="border p-2 rounded-lg border-gray-300 drop-shadow-sm "
                            placeholder="Nomor Dokumen" name="nomordokumen" type="text" required />
                            @error('nomordokumen')
                            <div class="text-red-500 fw-bold ml-1" style="font-size: 13px">
                                {{$message}}
                            </div>
                            @enderror
                    </label>
                    <label class="flex flex-col gap-1"><span class="text-base font-medium text-gray-900">Judul
                            Kerjasama</span><input class="border p-2 rounded-lg border-gray-300 drop-shadow-sm "
                            placeholder="Judul Kerjasama" name="judulkerjasama" type="text" required />
                            @error('judulkerjasama')
                            <div class="text-red-500 fw-bold ml-1" style="font-size: 13px">
                                {{$message}}
                            </div>
                            @enderror
                    </label>
                    <label class="flex flex-col gap-1"><span class="text-base font-medium text-gray-900">Deskripsi</span>
                        <textarea class="border p-2 rounded-lg border-gray-300 drop-shadow-sm " placeholder="Deskripsi" name="deskripsi"
                            required></textarea>
                            @error('deskripsi')
                            <div class="text-red-500 fw-bold ml-1" style="font-size: 13px">
                                {{$message}}
                            </div>
                            @enderror
                    </label>
                    <label class="flex flex-col gap-1"><span class="text-base font-medium text-gray-900">Tanggal Awal</span><input class="border p-2 rounded-lg border-gray-300 drop-shadow-sm"
                            name="tglawal" type="date" required />
                            @error('tglawal')
                            <div class="text-red-500 fw-bold ml-1" style="font-size: 13px">
                                {{$message}}
                            </div>
                            @enderror
                    </label>
                    <label class="flex flex-col gap-1"><span class="text-base font-medium text-gray-900">Tanggal Berakhir</span><input class="border p-2 rounded-lg border-gray-300 drop-shadow-sm"
                            name="tglberakhir" type="date" required />
                            @error('tglberakhir')
                            <div class="text-red-500 fw-bold ml-1" style="font-size: 13px">
                                {{$message}}
                            </div>
                            @enderror
                    </label>
                    <label class="flex flex-col gap-1"><span class="text-base font-medium text-gray-900">Nama
                            Instansi</span><input class="border p-2 rounded-lg border-gray-300 drop-shadow-sm"
                            name="instansi" placeholder="Nama Instansi" type="text" required />
                            @error('instansi')
                            <div class="text-red-500 fw-bold ml-1" style="font-size: 13px">
                                {{$message}}
                            </div>
                            @enderror
                    </label>
                    <label class="flex flex-col gap-1"><span class="text-base font-medium text-gray-900">Dokumen
                            Pengajuan</span><input class="border rounded-lg border-gray-300 drop-shadow-sm" name="dokumen"
                            type="file" required />
                            @error('dokumen')
                            <div class="text-red-500 fw-bold ml-1" style="font-size: 13px">
                                {{$message}}
                            </div>
                            @enderror
                    </label>
                    <button type="submit"
                        class="text-center bg-hijau-unand hover:bg-hijau-unand/80 text-white p-2 rounded-lg">
                        Submit
                    </button>
                </div>
            </form>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.9/dist/sweetalert2.all.min.js"></script>

    <script>
        @if(session('success'))
                Swal.fire({
                    title: 'Success!',
                    text: '{{ session('success') }}',
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
        @endif
    </script>

@endsection
