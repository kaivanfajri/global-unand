@extends('app.layout')
@section('head')
    <link rel="stylesheet" href="{{ asset('assets') }}/plugins/datatable/dataTables.bootstrap4.min.css">
    <link rel="stylesheet"
        href="{{ asset('assets') }}/plugins/datatable/fixedeader/dataTables.fixedcolumns.bootstrap4.min.css">
    <link rel="stylesheet"
        href="{{ asset('assets') }}/plugins/datatable/fixedeader/dataTables.fixedheader.bootstrap4.min.css">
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
                        <h1 class="page-title">Story Success</h1>
                        <ol class="breadcrumb page-breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Admin</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Story Success</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="section-body mt-4">
            <div class="container-fluid">
                <div class="tab-content">
                    <div class="tab-pane active" id="Student-add">
                        <form class="row clearfix" action="{{ route('app.admin.storysuccess.update', $berita->id) }}"
                            method="post" enctype="multipart/form-data">
                            @csrf
                            @method('patch')
                            <div class=" col-md-12 col-sm-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Ubah Berita</h3>
                                        <div class="card-options ">
                                            <a href="#" class="card-options-collapse" data-toggle="card-collapse"><i
                                                    class="fe fe-chevron-up"></i></a>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Tanggal Publish</label>
                                            <div class="col-md-9">
                                                <input type="date"
                                                    class="form-control  @error('tanggal_publish') is-invalid @enderror"
                                                    name="tanggal_publish"
                                                    value="{{ \Carbon\Carbon::parse($berita->tanggal_publish)->format('Y-m-d') }}">
                                                @error('tanggal_publish')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Judul</label>
                                            <div class="col-md-9">
                                                <input type="text"
                                                    class="form-control  @error('judul') is-invalid @enderror"
                                                    name="judul" value="{{ $berita->judul }}">
                                                @error('judul')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Penulis</label>
                                            <div class="col-md-9">
                                                <input type="text"
                                                    class="form-control  @error('penulis') is-invalid @enderror"
                                                    name="penulis" value="{{ $berita->penulis }}">
                                                @error('penulis')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Konten</label>
                                            <div class="col-md-9">
                                                <textarea class="summernote" name="konten">
                                                    {{ $berita->konten }}
                                                </textarea>
                                                @error('konten')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Image</label>
                                            <div class="col-md-9">
                                                <input type="file" id="input-file-now-custom-1" class="dropify"
                                                    name="image" data-show-remove="false" data-height="230"
                                                    data-default-file="{{ asset('upload/' . $berita->image) }}" />
                                                @error('image')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">&nbsp;</label>
                                            <div class="col-md-9">
                                                <button type="submit" class="btn btn-primary">Simpan</button>
                                                <button type="submit" form="deleteForm"
                                                    class="btn btn-danger">Hapus</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <form action="{{ route('app.admin.storysuccess.destroy', $berita->id) }}" method="post"
                            id="deleteForm">
                            @csrf
                            @method('delete')
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('assets') }}/bundles/dataTables.bundle.js"></script>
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
