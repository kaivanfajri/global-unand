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
                        <h1 class="page-title">Admin</h1>
                        <ol class="breadcrumb page-breadcrumb">
                            <li class="breadcrumb-item"><a href="#">University</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Admin</li>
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
                            <div class="col-lg-4 col-md-12 col-sm-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Account Information</h3>
                                        <div class="card-options ">
                                            <a href="#" class="card-options-collapse" data-toggle="card-collapse"><i
                                                    class="fe fe-chevron-up"></i></a>
                                        </div>
                                    </div>
                                    <form class="card-body" action="{{ route('app.admin.user.update', $user->id) }}"
                                        method="post">
                                        @csrf
                                        <div class="row clearfix">
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label>Email</label>
                                                    <input type="text" name="email"
                                                        class="form-control @error('email') is-invalid @enderror"
                                                        value="{{ $user->email }}" value="{{ old('email') }}">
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
                                                        value="{{ $user->username }}" value="{{ old('username') }}">
                                                    @error('username')
                                                        <sup class="text-danger">{{ $message }}</sup>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label>Password</label>
                                                    <input type="password" name="password"
                                                        placeholder="Abaikan jika tidak ingin diganti"
                                                        class="form-control @error('password') is-invalid @enderror">
                                                    @error('password')
                                                        <sup class="text-danger">{{ $message }}</sup>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label>Confirm Password</label>
                                                    <input type="password" name="repassword"
                                                        placeholder="Abaikan jika tidak ingin diganti"
                                                        class="form-control @error('password') is-invalid @enderror">
                                                    @error('repassword')
                                                        <sup class="text-danger">{{ $message }}</sup>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <button type="submit" class="btn btn-primary">Simpan</button>
                                                @if (auth()->user()->id != $user->id)
                                                    <button type="submit" form="deleteForm" class="btn btn-danger">Remove
                                                        Account</button>
                                                @endif
                                            </div>
                                        </div>
                                    </form>
                                    <form action="{{ route('app.admin.admin.destroy', $user->id) }}" method="post"
                                        id="deleteForm">
                                        @csrf
                                        @method('delete')
                                    </form>
                                </div>
                            </div>
                            <div class="col-lg-8 col-md-12 col-sm-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Basic Information</h3>
                                        <div class="card-options ">
                                            <a href="#" class="card-options-collapse" data-toggle="card-collapse"><i
                                                    class="fe fe-chevron-up"></i></a>
                                        </div>
                                    </div>
                                    <form class="card-body" action="{{ route('app.admin.admin.update', $admin->id) }}"
                                        method="post" enctype="multipart/form-data">
                                        @csrf
                                        @method('patch')
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Nama Lengkap</label>
                                            <div class="col-md-9">
                                                <input type="text"
                                                    class="form-control  @error('nama_lengkap') is-invalid @enderror"
                                                    name="nama_lengkap"
                                                    value="{{ old('nama_lengkap') ?? $admin->nama_lengkap }}">
                                                @error('nama_lengkap')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Jenis Kelamin</label>
                                            <div class="col-md-9">
                                                <select class="form-control  @error('jenis_kelamin') is-invalid @enderror"
                                                    name="jenis_kelamin" id="jenis_kelamin">
                                                    <option value="" disabled selected>Select...</option>
                                                    <option value="Laki-laki">Laki-laki</option>
                                                    <option value="Perempuan">Perempuan</option>
                                                </select>
                                                @error('jenis_kelamin')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Telp</label>
                                            <div class="col-md-9">
                                                <input type="text"
                                                    class="form-control  @error('telp') is-invalid @enderror"
                                                    name="telp" value="{{ old('telp') ?? $admin->telp }}">
                                                @error('telp')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Fakultas</label>
                                            <div class="col-md-9">
                                                <select class="form-control  @error('fakultas') is-invalid @enderror"
                                                    name="fakultas" id="fakultas">
                                                    <option value="" disabled selected>Select...</option>
                                                    @foreach ($fakultas as $item)
                                                        <option>{{ $item->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('fakultas')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Pas Poto</label>
                                            <div class="col-md-9">
                                                <input type="file" id="input-file-now-custom-1" class="dropify"
                                                    name="foto" data-show-remove="false" data-height="230"
                                                    data-default-file="{{ $admin->foto ? asset('upload/' . $admin->foto) : '' }}" />
                                                @error('foto')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <label class="col-md-3 col-form-label">&nbsp;</label>
                                            <button type="submit" class="btn btn-primary">Simpan</button>
                                        </div>
                                    </form>
                                </div>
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
    <script>
        $(function() {
            'use strict';
            $('.dropify').dropify();
            $('.js-basic-example').DataTable();
            $('#jenis_kelamin').val("{{ old('jenis_kelamin') ?? $admin->jenis_kelamin }}")
            $('#fakultas').val("{{ old('fakultas') ?? $admin->fakultas }}")

        });
    </script>
@endsection
