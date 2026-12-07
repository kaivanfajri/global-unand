@php
    $own = $user->id == auth()->user()->id;
    $isAdmin = $user->admin_id != 0;
@endphp
@extends('app.layout')
@section('head')
    <link rel="stylesheet" href="{{ asset('assets') }}/plugins/datatable/dataTables.bootstrap4.min.css">
    <link rel="stylesheet"
        href="{{ asset('assets') }}/plugins/datatable/fixedeader/dataTables.fixedcolumns.bootstrap4.min.css">
    <link rel="stylesheet"
        href="{{ asset('assets') }}/plugins/datatable/fixedeader/dataTables.fixedheader.bootstrap4.min.css">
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
                        <h1 class="page-title">Mahasiswa</h1>
                        <ol class="breadcrumb page-breadcrumb">
                            <li class="breadcrumb-item"><a href="#">University</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Mahasiswa</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="section-body mt-4">
            <div class="container-fluid">
                <div class="tab-content">
                    <div class="tab-pane active" id="Student-add">
                        <div class="row clearfix">
                            <div class="col-lg-8 col-md-12 col-sm-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Basic Information</h3>
                                        <div class="card-options ">
                                            <a href="#" class="card-options-collapse" data-toggle="card-collapse"><i
                                                    class="fe fe-chevron-up"></i></a>
                                            {{-- <a href="#" class="card-options-remove" data-toggle="card-remove"><i
                                                    class="fe fe-x"></i></a> --}}
                                        </div>
                                    </div>
                                    <form enctype="multipart/form-data"
                                        action="{{ route('app.mahasiswa.update', $profile->id) }}" method="post" class="city-selector-wrapper" data-current-city="{{ old('kota', $profile->kota ?? '') }}" data-regencies-url="{{ asset('data/regencies.json') }}">
                                        @csrf
                                        @method('patch')
                                        <div class="card-body">
                                        @if ($isAdmin)
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">Admin</label>
                                                <div class="col-md-9">
                                                    <input type="text" class="form-control" value="YA" disabled>
                                                </div>
                                            </div>
                                        @endif
                                        @if ($own || strlen($profile->nama_lengkap))
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">
                                                    Nama Lengkap
                                                    <i class="fe fe-info" data-toggle="tooltip" data-placement="right" 
                                                       title="Perubahan data ini memerlukan verifikasi admin"></i>
                                                </label>
                                                <div class="col-md-9">
                                                    <input type="text"
                                                        class="form-control  @error('nama_lengkap') is-invalid @enderror"
                                                        {{ $own ? '' : 'disabled' }} name="nama_lengkap"
                                                        value="{{ $profile->nama_lengkap }}">
                                                    @error('nama_lengkap')
                                                        <sup class="text-danger">{{ $message }}</sup>
                                                    @enderror
                                                </div>
                                            </div>
                                        @endif
                                        @if ($own || strlen($profile->nim))
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">
                                                    NIM
                                                    <i class="fe fe-info" data-toggle="tooltip" data-placement="right" 
                                                       title="Perubahan data ini memerlukan verifikasi admin"></i>
                                                </label>
                                                <div class="col-md-9">
                                                    <input type="text"
                                                        class="form-control  @error('nim') is-invalid @enderror"
                                                        {{ $own ? '' : 'disabled' }} name="nim"
                                                        value="{{ $profile->nim }}">
                                                    @error('nim')
                                                        <sup class="text-danger">{{ $message }}</sup>
                                                    @enderror
                                                </div>
                                            </div>
                                        @endif
                                        @if ($own)
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">Alamat</label>
                                                <div class="col-md-9">
                                                    <input type="text"
                                                        class="form-control  @error('alamat') is-invalid @enderror"
                                                        {{ $own ? '' : 'disabled' }} name="alamat"
                                                        value="{{ $profile->alamat }}" placeholder="Contoh: Kampus Unand Limau Manis, RT 01/RW 02, Kel. Limau Manis, Kec. Pauh">
                                                    @error('alamat')
                                                        <sup class="text-danger">{{ $message }}</sup>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">Tanggal Lahir</label>
                                                <div class="col-md-9">
                                                    <input type="date"
                                                        class="form-control  @error('tgl_lahir') is-invalid @enderror"
                                                        {{ $own ? '' : 'disabled' }} name="tgl_lahir"
                                                        value="{{ $profile->tgl_lahir }}">
                                                    @error('tgl_lahir')
                                                        <sup class="text-danger">{{ $message }}</sup>
                                                    @enderror
                                                </div>
                                            </div>
                                        @endif
                                        @if ($own)
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">Hobi</label>
                                                <div class="col-md-9">
                                                    <input type="text"
                                                        class="form-control  @error('hobi') is-invalid @enderror"
                                                        {{ $own ? '' : 'disabled' }} name="hobi"
                                                        value="{{ $profile->hobi }}">
                                                    @error('hobi')
                                                        <sup class="text-danger">{{ $message }}</sup>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">Negara</label>
                                                <div class="col-md-9">
                                                    <select class="form-control select2 @error('negara') is-invalid @enderror" name="negara" id="negara-select">
                                                        <option value="">Pilih Negara</option>
                                                        @foreach ($countries as $country)
                                                            <option value="{{ $country->name }}" {{ $country->name == old('negara', $profile->negara) ? 'selected' : '' }}>{{ $country->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('negara')
                                                        <sup class="text-danger">{{ $message }}</sup>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">Kota</label>
                                                <div class="col-md-9">
                                                    <div id="kota-api-container">
                                                        <select class="form-control select2 @error('kota') is-invalid @enderror" id="kota-select" name="kota">
                                                            <option value="">Pilih Kota/Kabupaten</option>
                                                        </select>
                                                    </div>
                                                    <div id="kota-manual-container" style="display: none;">
                                                        <input type="text" class="form-control @error('kota') is-invalid @enderror" id="kota-manual-input" placeholder="Ketik nama kota manual (contoh: Tokyo)" name="kota" value="{{ old('kota', $profile->kota) }}" disabled>
                                                    </div>
                                                    @error('kota')
                                                        <sup class="text-danger">{{ $message }}</sup>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">
                                                    Fakultas
                                                    <i class="fe fe-info" data-toggle="tooltip" data-placement="right" 
                                                       title="Perubahan data ini memerlukan verifikasi admin"></i>
                                                </label>
                                                <div class="col-md-9">
                                                    <input type="text"
                                                        class="form-control  @error('fakultas') is-invalid @enderror"
                                                        {{ $own ? '' : 'disabled' }} name="fakultas"
                                                        value="{{ $profile->fakultas }}">
                                                    @error('fakultas')
                                                        <sup class="text-danger">{{ $message }}</sup>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">
                                                    Program Studi
                                                    <i class="fe fe-info" data-toggle="tooltip" data-placement="right" 
                                                       title="Perubahan data ini memerlukan verifikasi admin"></i>
                                                </label>
                                                <div class="col-md-9">
                                                    <input type="text"
                                                        class="form-control  @error('program_studi') is-invalid @enderror"
                                                        {{ $own ? '' : 'disabled' }} name="program_studi"
                                                        value="{{ $profile->program_studi }}">
                                                    @error('program_studi')
                                                        <sup class="text-danger">{{ $message }}</sup>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">
                                                    Tahun Masuk
                                                    <i class="fe fe-info" data-toggle="tooltip" data-placement="right" 
                                                       title="Perubahan data ini memerlukan verifikasi admin"></i>
                                                </label>
                                                <div class="col-md-9">
                                                    <input type="number"
                                                        class="form-control  @error('tahun_masuk') is-invalid @enderror"
                                                        {{ $own ? '' : 'disabled' }} name="tahun_masuk" min="1900"
                                                        max="2099" step="1"
                                                        value="{{ $profile->tahun_masuk }}">
                                                    @error('tahun_masuk')
                                                        <sup class="text-danger">{{ $message }}</sup>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">
                                                    Tahun Lulus
                                                    <i class="fe fe-info" data-toggle="tooltip" data-placement="right" 
                                                       title="Perubahan data ini memerlukan verifikasi admin"></i>
                                                </label>
                                                <div class="col-md-9">
                                                    <input type="number"
                                                        class="form-control  @error('tahun_lulus') is-invalid @enderror"
                                                        {{ $own ? '' : 'disabled' }} name="tahun_lulus" min="1900"
                                                        max="2099" step="1"
                                                        value="{{ $profile->tahun_lulus }}">
                                                    @error('tahun_lulus')
                                                        <sup class="text-danger">{{ $message }}</sup>
                                                    @enderror
                                                </div>
                                            </div>
                                        @endif
                                        @if ($own)
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">No. HP</label>
                                                <div class="col-md-9">
                                                    <input type="text"
                                                        class="form-control  @error('telp') is-invalid @enderror"
                                                        {{ $own ? '' : 'disabled' }} name="telp"
                                                        value="{{ $profile->telp }}"
                                                        oninput="this.value = this.value.replace(/[^0-9+]/g, '').replace(/(?!^\+.*)\.+/g, '').replace(/^(\+628|0*(8))/, '+628').slice(0, 15);">
                                                    @error('telp')
                                                        <sup class="text-danger">{{ $message }}</sup>
                                                    @enderror
                                                </div>
                                            </div>
                                        @endif
                                        @if ($own)
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">Pekerjaan Saat Ini</label>
                                                <div class="col-md-9">
                                                    <input type="text"
                                                        class="form-control  @error('pekerjaan') is-invalid @enderror"
                                                        {{ $own ? '' : 'disabled' }} name="pekerjaan"
                                                        value="{{ $profile->pekerjaan }}">
                                                    @error('pekerjaan')
                                                        <sup class="text-danger">{{ $message }}</sup>
                                                    @enderror
                                                </div>
                                            </div>
                                        @endif
                                        @if ($own || strlen($profile->jabatan))
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">Jabatan</label>
                                                <div class="col-md-9">
                                                    <input type="text" {{ $own ? '' : 'disabled' }} name="jabatan"
                                                        class="form-control  @error('jabatan') is-invalid @enderror"
                                                        value="{{ $profile->jabatan }}">
                                                    @error('jabatan')
                                                        <sup class="text-danger">{{ $message }}</sup>
                                                    @enderror
                                                </div>
                                            </div>
                                        @endif
                                        @if ($own || strlen($profile->nama_perusahaan))
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">Nama Perusahaan</label>
                                                <div class="col-md-9">
                                                    <input type="text" {{ $own ? '' : 'disabled' }}
                                                        name="nama_perusahaan"
                                                        class="form-control  @error('nama_perusahaan') is-invalid @enderror"
                                                        value="{{ $profile->nama_perusahaan }}">
                                                    @error('nama_perusahaan')
                                                        <sup class="text-danger">{{ $message }}</sup>
                                                    @enderror
                                                </div>
                                            </div>
                                        @endif
                                        @if ($own || strlen($profile->telp_perusahaan))
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">No. Telp Perusahaan</label>
                                                <div class="col-md-9">
                                                    <input type="text" {{ $own ? '' : 'disabled' }}
                                                        name="telp_perusahaan" value="{{ $profile->telp_perusahaan }}"
                                                        class="form-control  @error('telp_perusahaan') is-invalid @enderror"
                                                        oninput="this.value = this.value.replace(/[^0-9+]/g, '').replace(/(?!^\+.*)\.+/g, '').replace(/^(\+628|0*(8))/, '+628').slice(0, 15);">
                                                    @error('telp_perusahaan')
                                                        <sup class="text-danger">{{ $message }}</sup>
                                                    @enderror
                                                </div>
                                            </div>
                                        @endif
                                        @if ($own || strlen($profile->email_perusahaan))
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">Email Perusahaan</label>
                                                <div class="col-md-9">
                                                    <input type="text" {{ $own ? '' : 'disabled' }}
                                                        name="email_perusahaan" value="{{ $profile->email_perusahaan }}"
                                                        class="form-control  @error('email_perusahaan') is-invalid @enderror">
                                                    @error('email_perusahaan')
                                                        <sup class="text-danger">{{ $message }}</sup>
                                                    @enderror
                                                </div>
                                            </div>
                                        @endif
                                        @if ($own || strlen($profile->alamat_perusahaan))
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">Alamat Perusahaan</label>
                                                <div class="col-md-9">
                                                    <input type="text" {{ $own ? '' : 'disabled' }}
                                                        name="alamat_perusahaan"
                                                        value="{{ $profile->alamat_perusahaan }}"
                                                        class="form-control  @error('alamat_perusahaan') is-invalid @enderror" placeholder="Contoh: Kampus Unand Limau Manis, RT 01/RW 02, Kel. Limau Manis, Kec. Pauh">
                                                    @error('alamat_perusahaan')
                                                        <sup class="text-danger">{{ $message }}</sup>
                                                    @enderror
                                                </div>
                                            </div>
                                        @endif
                                        @if ($own || strlen($profile->foto))
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">Pas Poto</label>
                                                <div class="col-md-9">
                                                    <input type="file" id="input-file-now-custom-1" class="dropify"
                                                        {{ $own ? '' : 'disabled' }} name="foto"
                                                        data-show-remove="false" data-height="230"
                                                        data-default-file="{{ $profile->foto ? asset('upload/' . $profile->foto) : '' }}" />
                                                    @error('foto')
                                                        <sup class="text-danger">{{ $message }}</sup>
                                                    @enderror
                                                </div>
                                            </div>
                                        @endif
                                        @if ($own)
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">
                                                    Ijazah & Transkrip Nilai
                                                    <i class="fe fe-info" data-toggle="tooltip" data-placement="right" 
                                                       title="Perubahan data ini memerlukan verifikasi admin"></i>
                                                </label>
                                                <div class="col-md-9">
                                                    <input type="file" class="form-control"
                                                        onchange="changeIjazah(this)" name="ijazah"
                                                        accept="application/pdf">
                                                    <object
                                                        data="{{ $profile->ijazah ? asset('upload/' . $profile->ijazah) : '' }}"
                                                        type="application/pdf" id="ijazahPreview" width="100%"
                                                        height="200px">
                                                        <div class="text-center my-5">Tidak dapat menampilkan file PDF.
                                                        </div>
                                                    </object>
                                                    @error('ijazah')
                                                        <sup class="text-danger">{{ $message }}</sup>
                                                    @enderror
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
                                            </div>
                                            <div class="form-group row mt-5">
                                                <label class="col-md-3 col-form-label"></label>
                                                <div class="col-md-9">
                                                    <div class="text-info mb-3">
                                                        <i class="fe fe-info"></i> 
                                                        Field dengan icon info memerlukan verifikasi admin. 
                                                        Data lainnya dapat diubah langsung tanpa verifikasi.
                                                    </div>
                                                    <input type="submit" class="btn btn-primary" value="Simpan">
                                                </div>
                                            </div>
                                        @endif
                                        </div> <!-- Close card-body -->
                                    </form>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-12 col-sm-12">
                                @if ($own)
                                    <div class="card">
                                        <div class="card-header">
                                            <h3 class="card-title">Account Information</h3>
                                            <div class="card-options ">
                                                <a href="#" class="card-options-collapse"
                                                    data-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                                            </div>
                                        </div>
                                        <form class="card-body" action="{{ route('app.user.update', $user->id) }}"
                                            method="post">
                                            @csrf
                                            @method('patch')
                                            <div class="row clearfix">
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label>Email</label>
                                                        <input type="text" name="email"
                                                            class="form-control @error('email') is-invalid @enderror"
                                                            value="{{ $user->email }}">
                                                        @error('email')
                                                            <sup class="text-danger">{{ $message }}</sup>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label>User Name</label>
                                                        <input type="text" name="username"
                                                            class="form-control @error('username') is-invalid @enderror"
                                                            value="{{ $user->username }}">
                                                        @error('username')
                                                            <sup class="text-danger">{{ $message }}</sup>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label>Password</label>
                                                        <input type="password" name="password"
                                                            class="form-control @error('password') is-invalid @enderror"
                                                            placeholder="Abaikan jika tidak ingin diganti">

                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label>Confirm Password</label>
                                                        <input type="password" name="repassword"
                                                            class="form-control @error('password') is-invalid @enderror"
                                                            placeholder="Abaikan jika tidak ingin diganti">
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    @error('password')
                                                        <sup class="password-danger">{{ $message }}</sup>
                                                    @enderror
                                                </div>
                                                <div class="col-sm-12">
                                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                                    {{-- <button type="submit" form="deleteForm"
                                                        class="btn btn-danger">Remove
                                                        Account</button> --}}
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                @endif
                                {{-- <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Account Information</h3>
                                        <div class="card-options ">
                                            <a href="#" class="card-options-collapse"
                                                data-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                                            <a href="#" class="card-options-remove" data-toggle="card-remove"><i
                                                    class="fe fe-x"></i></a>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label>Facebook</label>
                                            <input type="text" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Twitter</label>
                                            <input type="text" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>LinkedIN</label>
                                            <input type="text" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Behance</label>
                                            <input type="text" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>dribbble</label>
                                            <input type="text" class="form-control">
                                        </div>
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                        <button type="submit" class="btn btn-outline-secondary">Cancel</button>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('assets') }}/bundles/dataTables.bundle.js"></script>
    <script src="{{ asset('assets/plugins/dropify/js/dropify.min.js') }}"></script>
    <script src="{{ asset('assets/js/custom/city-selector.js') }}?v=2"></script>
    <script>
        $(function() {
            'use strict';
            $('.dropify').dropify();
            $('.js-basic-example').DataTable();
            {{-- $('#gender').val("{{ old('jenis_kelamin') ?? $profile->jenis_kelamin }}") --}}
            $('#verified').val("{{ old('verified') ?? $profile->verified }}")

            // Initialize Bootstrap 4 tooltips
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
@endsection
