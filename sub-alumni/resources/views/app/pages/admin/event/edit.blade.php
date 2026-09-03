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
                        <h1 class="page-title">Event</h1>
                        <ol class="breadcrumb page-breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Admin</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Event</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="section-body mt-4">
            <div class="container-fluid">
                <div class="tab-content">
                    <div class="tab-pane active" id="Student-add">
                        <form class="row clearfix" action="{{ route('app.admin.event.update', $event->id) }}" method="post"
                            enctype="multipart/form-data">
                            @csrf
                            @method('patch')
                            <div class=" col-md-12 col-sm-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Ubah Event</h3>
                                        <div class="card-options ">
                                            <a href="#" class="card-options-collapse" data-toggle="card-collapse"><i
                                                    class="fe fe-chevron-up"></i></a>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Tanggal Dilaksanakan</label>
                                            <div class="col-md-9">
                                                <input type="datetime-local"
                                                    class="form-control  @error('tanggal_dilaksanakan') is-invalid @enderror"
                                                    name="tanggal_dilaksanakan"
                                                    value="{{ \Carbon\Carbon::parse($event->tanggal_dilaksanakan)->format('Y-m-d h:i:s') }}">
                                                @error('tanggal_dilaksanakan')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Judul</label>
                                            <div class="col-md-9">
                                                <input type="text"
                                                    class="form-control  @error('judul') is-invalid @enderror"
                                                    name="judul" value="{{ $event->judul }}">
                                                @error('judul')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Pelaksana</label>
                                            <div class="col-md-9">
                                                <input type="text"
                                                    class="form-control  @error('pelaksana') is-invalid @enderror"
                                                    name="pelaksana" value="{{ $event->pelaksana }}">
                                                @error('pelaksana')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Deskripsi</label>
                                            <div class="col-md-9">
                                                <textarea class="form-control  @error('deskripsi') is-invalid @enderror" name="deskripsi">{{ $event->deskripsi }}</textarea>
                                                @error('deskripsi')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Konten</label>
                                            <div class="col-md-9">
                                                <textarea class="summernote" name="konten">
                                                    {{ $event->konten }}
                                                </textarea>
                                                @error('konten')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Thumbnail</label>
                                            <div class="col-md-9">
                                                <input type="file" id="input-file-now-custom-1" class="dropify"
                                                    name="thumbnail" data-show-remove="false" data-height="230"
                                                    data-default-file="{{ asset('upload/' . $event->thumbnail) }}" />
                                                @error('thumbnail')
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
                        <form action="{{ route('app.admin.event.destroy', $event->id) }}" method="post" id="deleteForm">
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
