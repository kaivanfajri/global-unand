@extends('app.layout')
{{-- Admin - Edit Donation Form (Legacy: wakaf) --}}
@section('head')
    <link rel="stylesheet" href="{{ asset('assets') }}/plugins/datatable/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/plugins/datatable/fixedeader/dataTables.fixedcolumns.bootstrap4.min.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/plugins/datatable/fixedeader/dataTables.fixedheader.bootstrap4.min.css">
    <link rel="stylesheet" href="{{ asset('assets/plugins/dropify/css/dropify.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/summernote/dist/summernote.css') }}" />
@endsection
@section('content')
    <div class="page">
        @include('app.components.topbar')
        <!-- Start Page title and tab -->
        <div class="section-body">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center ">
                    <div class="header-action">
                        <h1 class="page-title">Edit Donasi</h1>
                        <ol class="breadcrumb page-breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Admin</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('app.wakaf') }}">Donasi</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="section-body mt-4">
            <div class="container-fluid">
                <div class="tab-content">
                    <div class="tab-pane active" id="Wakaf-edit">
                        <form class="row clearfix" action="{{ route('app.wakaf.update', $wakaf->id) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('patch')
                            <div class="col-md-12 col-sm-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Form Edit Donasi</h3>
                                        <div class="card-options">
                                            <a href="#" class="card-options-collapse" data-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <!-- Nama -->
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Nama</label>
                                            <div class="col-md-9">
                                                <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama" value="{{ $wakaf->nama }}">
                                                @error('nama')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Instansi -->
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Instansi</label>
                                            <div class="col-md-9">
                                                <input type="text" class="form-control @error('instansi') is-invalid @enderror" name="instansi" value="{{ $wakaf->instansi }}">
                                                @error('instansi')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Nominal Wakaf -->
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Nominal Wakaf</label>
                                            <div class="col-md-9">
                                                <input type="number" class="form-control @error('nominal_wakaf') is-invalid @enderror" name="nominal_wakaf" value="{{ $wakaf->nominal_wakaf }}">
                                                @error('nominal_wakaf')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Foto -->
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Foto</label>
                                            <div class="col-md-9">
                                                <input type="file" id="input-file-now-custom-1" class="dropify" name="foto" data-show-remove="false" data-height="230" data-default-file="{{ asset('upload/wakaf_fotos/' . $wakaf->foto) }}" />
                                                @error('foto')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Submit Button -->
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">&nbsp;</label>
                                            <div class="col-md-9">
                                                <button type="submit" class="btn btn-primary">Simpan</button>
                                                <button type="submit" form="deleteForm" class="btn btn-danger">Hapus</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <form action="{{ route('app.wakaf.destroy', $wakaf->id) }}" method="post" id="deleteForm">
                            @csrf
                          
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('assets/bundles/dataTables.bundle.js') }}"></script>
    <script src="{{ asset('assets/plugins/dropify/js/dropify.min.js') }}"></script>
    <script src="{{ asset('assets/bundles/summernote.bundle.js') }}"></script>
    <script>
        $(function() {
            'use strict';
            $('.dropify').dropify();
            $('.js-basic-example').DataTable();

            $('.summernote').summernote({
                height: 200,
                focus: true,
                onpaste: function() {
                    alert('You have pasted something to the editor');
                }
            });
        });
    </script>
@endsection
