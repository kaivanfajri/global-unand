@extends('app.layout')
@section('head')
    <link rel="stylesheet" href="{{ asset('assets/plugins/dropify/css/dropify.min.css') }}">
@endsection
@section('content')
    <div class="page">
        @include('app.components.topbar')
        <!-- Start Page title and tab -->
        <div class="section-body">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center ">
                    <div class="header-action">
                        <h1 class="page-title">Verifikasi Data Diri Alumni</h1>
                        <ol class="breadcrumb page-breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('app.home') }}">University</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Verify</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="section-body mt-4">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <form class="card-body" action="{{ route('app.verify.action') }}" method="post"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="row city-selector-wrapper" data-current-city="{{ old('kota', $mahasiswa->kota ?? '') }}" data-regencies-url="{{ asset('data/regencies.json') }}">
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group">
                                            <label>Nama Lengkap</label>
                                            <input type="text" class="form-control" disabled
                                                value="{{ $mahasiswa->nama_lengkap }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group">
                                            <label>NIM</label>
                                            <input type="text" class="form-control" disabled
                                                value="{{ $mahasiswa->nim }}">
                                        </div>
                                    </div>
                                    {{-- <div class="col-md-3 col-sm-12">
                                        <label>Jenis Kelamin</label>
                                        <select class="form-control show-tick @error('jenis_kelamin') is-invalid @enderror"
                                            id="gender" name="jenis_kelamin">
                                            <option value="" disabled selected>-- Jenis Kelamin --</option>
                                            <option value="Laki-laki">Laki-laki</option>
                                            <option value="Perempuan">Perempuan</option>
                                        </select>
                                        @error('jenis_kelamin')
                                            <sup class="text-danger">{{ $message }}</sup>
                                        @enderror
                                    </div> --}}
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group">
                                            <label>No. Telp</label>
                                            <input type="text" class="form-control @error('telp') is-invalid @enderror"
                                                value="{{ old('telp') ?? $mahasiswa->telp }}" name="telp" oninput="this.value = this.value.replace(/[^0-9+]/g, '').replace(/(?!^\+.*)\+/g, '').replace(/^(\+628|0*(8))/, '+628').slice(0, 15);">
                                            @error('telp')
                                                <sup class="text-danger">{{ $message }}</sup>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group">
                                            <label>Tanggal Lahir</label>
                                            <input type="date" class="form-control @error('tgl_lahir') is-invalid @enderror"
                                                value="{{ old('tgl_lahir') ?? $mahasiswa->tgl_lahir }}" name="tgl_lahir">
                                            @error('tgl_lahir')
                                                <sup class="text-danger">{{ $message }}</sup>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12">
                                        <div class="form-group">
                                            <label>Alamat</label>
                                            <input type="text" class="form-control @error('alamat') is-invalid @enderror"
                                                value="{{ old('alamat') ?? $mahasiswa->alamat }}" name="alamat" placeholder="Contoh: Kampus Unand Limau Manis, RT 01/RW 02, Kel. Limau Manis, Kec. Pauh">
                                            @error('alamat')
                                                <sup class="text-danger">{{ $message }}</sup>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group">
                                            <label>Negara</label>
                                            <select class="form-control select2 @error('negara') is-invalid @enderror" id="negara-select" name="negara">
                                                <option value="">Pilih Negara</option>
                                                @foreach ($countries as $country)
                                                    <option value="{{ $country->name }}" {{ $country->name == old('negara', $mahasiswa->negara) ? 'selected' : '' }}>{{ $country->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('negara')
                                                <sup class="text-danger">{{ $message }}</sup>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6 col-sm-12" id="kota-col">
                                        <div class="form-group">
                                            <label>Kota</label>
                                            <!-- Container untuk Input Kota via API (Default: Indonesia) -->
                                            <div id="kota-api-container">
                                                <select class="form-control select2 @error('kota') is-invalid @enderror" id="kota-select" name="kota">
                                                    <option value="">Pilih Kota/Kabupaten</option>
                                                </select>
                                            </div>

                                            <!-- Container untuk Input Kota Manual (Luar Negeri) -->
                                            <div id="kota-manual-container" style="display: none;">
                                                <input type="text" class="form-control @error('kota') is-invalid @enderror" 
                                                    id="kota-manual-input" 
                                                    name="kota"
                                                    value="{{ old('kota', $mahasiswa->kota) }}"
                                                    placeholder="Ketik nama kota manual (contoh: Tokyo)"
                                                    disabled> 
                                            </div>
                                            @error('kota')
                                                <sup class="text-danger">{{ $message }}</sup>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12">
                                        <div class="form-group">
                                            <label>Hobi</label>
                                            <input type="text" class="form-control @error('hobi') is-invalid @enderror"
                                                value="{{ old('hobi') ?? $mahasiswa->hobi }}" name="hobi">
                                            @error('hobi')
                                                <sup class="text-danger">{{ $message }}</sup>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-12">
                                        <div class="form-group">
                                            <label>Fakultas</label>
                                            <select class="form-control select2 @error('fakultas') is-invalid @enderror"
                                                name="fakultas" id="fakultas">
                                                <option disabled value="" {{ empty(old('fakultas', $mahasiswa->fakultas)) ? 'selected' : '' }}>-- Pilih Fakultas --</option>
                                                @foreach ($fakultas as $item)
                                                    <option value="{{ $item->name }}" {{ old('fakultas', $mahasiswa->fakultas) == $item->name ? 'selected' : '' }}>{{ $item->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('fakultas')
                                                <sup class="text-danger">{{ $message }}</sup>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-12">
                                        <div class="form-group">
                                            <label>Program Studi</label>
                                            <select class="form-control select2 @error('program_studi') is-invalid @enderror"
                                                name="program_studi" id="program_studi">
                                                <option disabled value="" {{ empty(old('program_studi', $mahasiswa->program_studi)) ? 'selected' : '' }}>-- Pilih Program Studi --</option>
                                                @foreach ($program_studi as $item)
                                                    <option value="{{ $item->name }}" {{ old('program_studi', $mahasiswa->program_studi) == $item->name ? 'selected' : '' }}>{{ $item->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('program_studi')
                                                <sup class="text-danger">{{ $message }}</sup>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-12">
                                        <div class="form-group">
                                            <label>Tahun Masuk</label>
                                            <input type="number" min="1900" max="2099" step="1"
                                                class="form-control @error('tahun_masuk') is-invalid @enderror"
                                                value="{{ old('tahun_masuk') ?? $mahasiswa->tahun_masuk }}"
                                                name="tahun_masuk">
                                            @error('tahun_masuk')
                                                <sup class="text-danger">{{ $message }}</sup>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-12">
                                        <div class="form-group">
                                            <label>Tahun Lulus</label>
                                            <input type="number" min="1900" max="2099" step="1"
                                                class="form-control @error('tahun_lulus') is-invalid @enderror"
                                                value="{{ old('tahun_lulus') ?? $mahasiswa->tahun_lulus }}"
                                                name="tahun_lulus">
                                            @error('tahun_lulus')
                                                <sup class="text-danger">{{ $message }}</sup>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-12 col-sm-12">
                                        <div class="form-group">
                                            <label>Email</label>
                                            <input type="text" class="form-control" value="{{ $mahasiswa->email }}"
                                                name="email" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12">
                                        <div class="form-group">
                                            <label>Pekerjaan Saat Ini</label>
                                            <input type="text"
                                                class="form-control @error('pekerjaan') is-invalid @enderror"
                                                value="{{ old('pekerjaan') ?? $mahasiswa->pekerjaan }}" name="pekerjaan">
                                            @error('pekerjaan')
                                                <sup class="text-danger">{{ $message }}</sup>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-12">
                                        <div class="form-group">
                                            <label>Jabatan</label>
                                            <input type="text"
                                                class="form-control @error('jabatan') is-invalid @enderror"
                                                value="{{ old('jabatan') ?? $mahasiswa->jabatan }}" name="jabatan">
                                            @error('jabatan')
                                                <sup class="text-danger">{{ $message }}</sup>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-5 col-sm-12">
                                        <div class="form-group">
                                            <label>Nama Perusahaan</label>
                                            <input type="text"
                                                class="form-control @error('nama_perusahaan') is-invalid @enderror"
                                                value="{{ old('nama_perusahaan') ?? $mahasiswa->nama_perusahaan }}"
                                                name="nama_perusahaan">
                                            @error('nama_perusahaan')
                                                <sup class="text-danger">{{ $message }}</sup>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-12">
                                        <div class="form-group">
                                            <label>No. Telp Perusahaan</label>
                                            <input type="text"
                                                class="form-control @error('telp_perusahaan') is-invalid @enderror"
                                                value="{{ old('telp_perusahaan') ?? $mahasiswa->telp_perusahaan }}"
                                                name="telp_perusahaan"
                                                oninput="this.value = this.value.replace(/[^0-9+]/g, '').replace(/(?!^\+.*)\+/g, '').replace(/^(\+628|0*(8))/, '+628').slice(0, 15);">
                                            @error('telp_perusahaan')
                                                <sup class="text-danger">{{ $message }}</sup>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-12">
                                        <div class="form-group">
                                            <label>Email Perusahaan</label>
                                            <input type="email"
                                                class="form-control @error('email_perusahaan') is-invalid @enderror"
                                                value="{{ old('email_perusahaan') ?? $mahasiswa->email_perusahaan }}"
                                                name="email_perusahaan">
                                            @error('email_perusahaan')
                                                <sup class="text-danger">{{ $message }}</sup>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group">
                                            <label>Alamat Perusahaan</label>
                                            <input type="text"
                                                class="form-control @error('alamat_perusahaan') is-invalid @enderror"
                                                value="{{ old('alamat_perusahaan') ?? $mahasiswa->alamat_perusahaan }}"
                                                name="alamat_perusahaan" placeholder="Contoh: Kampus Unand Limau Manis, RT 01/RW 02, Kel. Limau Manis, Kec. Pauh">
                                            @error('alamat_perusahaan')
                                                <sup class="text-danger">{{ $message }}</sup>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-12">
                                        <div class="form-group mt-2 mb-3">
                                            <label>Pas Poto</label>
                                            <input type="file" id="input-file-now-custom-1" class="dropify"
                                                name="foto" data-show-remove="false" data-height="230"
                                                data-default-file="{{ $mahasiswa->foto ? asset('upload/' . $mahasiswa->foto) : '' }}" />
                                            @error('foto')
                                                <sup class="text-danger">{{ $message }}</sup>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-9 col-sm-12">
                                        <div class="form-group mt-2 mb-3">
                                            <label>Ijazah & Transkrip Nilai</label>
                                            <input type="file" class="form-control" onchange="changeIjazah(this)"
                                                name="ijazah" accept="application/pdf">
                                            @if (!$mahasiswa->ijazah)
                                                <sup class="text-info">Ijazah & Transkrip Nilai belum di upload.
                                                    *Optional</sup>  
                                            <div>
                                                <sup>Satukan Ijazah & Transkrip Nilai dalam satu file PDF</sup>
                                            </div>
                                            @endif
                                            @error('ijazah')
                                                <sup class="text-danger">{{ $message }}</sup>
                                            @enderror
                                            <object
                                                data="{{ $mahasiswa->ijazah ? asset('upload/' . $mahasiswa->ijazah) : '' }}"
                                                type="application/pdf" id="ijazahPreview" width="100%" height="200px">
                                                <div class="text-center my-5">Tidak dapat menampilkan file PDF.</div>
                                            </object>
                                        </div>
                                        <script>
                                            function changeIjazah(imgInp) {
                                                const [file] = imgInp.files
                                                const ijazahPreview = document.getElementById('ijazahPreview');
                                                if (file) {
                                                    ijazahPreview.data = URL.createObjectURL(file)
                                                }
                                            }
                                        </script>
                                    </div>
                                    <div class="col-sm-12 mt-4">
                                        <div class="alert alert-info d-flex align-items-center" role="alert">
                                            <i class="fa fa-info-circle mr-2" style="font-size: 24px;"></i>
                                            <div>
                                                Pastikan data kamu di isi dengan lengkap dan benar. Mohon tunggu konfirmasi dari
                                                admin jika sudah selesai melengkapi data!
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 text-right">
                                        <span class="text-muted mr-3">
                                            Terakhir diajukan pada: {{ $mahasiswa->updated_at }}
                                        </span>
                                        <button type="submit" class="btn btn-primary btn-lg"><i class="fa fa-paper-plane mr-1"></i> Ajukan Verifikasi</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('assets/plugins/dropify/js/dropify.min.js') }}"></script>
    <script src="{{ asset('assets/js/custom/city-selector.js') }}?v=2"></script>
    <script>
        $(document).ready(function() {
            $('.dropify').dropify();
            
            $('#fakultas').val("{{ old('fakultas') ?? $mahasiswa->fakultas }}")
            $('#program_studi').val("{{ old('program_studi') ?? $mahasiswa->program_studi }}")

        });
    </script>
@endsection
