@extends('app.layout')
@section('head')
    <link rel="stylesheet" href="{{ asset('assets') }}/plugins/datatable/dataTables.bootstrap4.min.css">
    <link rel="stylesheet"
        href="{{ asset('assets') }}/plugins/datatable/fixedeader/dataTables.fixedcolumns.bootstrap4.min.css">
    <link rel="stylesheet"
        href="{{ asset('assets') }}/plugins/datatable/fixedeader/dataTables.fixedheader.bootstrap4.min.css">
    <link rel="stylesheet" href="{{ asset('assets/plugins/dropify/css/dropify.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/summernote/dist/summernote.css') }}" />

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endsection
@section('content')
    <div class="page">
        @include('app.components.topbar')
        <!-- Start Page title and tab -->
        <div class="section-body">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center ">
                    <div class="header-action">
                        <h1 class="page-title">Configuration</h1>
                        <ol class="breadcrumb page-breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Admin</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Configuration</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="section-body mt-4">
            <div class="container-fluid">
                <div class="tab-content">
                    <div class="tab-pane active" id="Student-add">
                        <form class="row clearfix" action="{{ route('app.admin.config.update', $config->id) }}"
                            method="post" enctype="multipart/form-data">
                            @csrf
                            @method('patch')
                            <div class=" col-md-12 col-sm-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Ubah Konfigurasi</h3>
                                        <div class="card-options ">
                                            <a href="#" class="card-options-collapse" data-toggle="card-collapse"><i
                                                    class="fe fe-chevron-up"></i></a>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">logo UNAND</label>
                                            <div class="col-md-9">
                                                <input type="file" id="input-file-now-custom-1" class="dropify"
                                                    name="logo" data-show-remove="false" data-height="230"
                                                    data-default-file="{{ asset('upload/' . $config->logo ) }}" />
                                                @error('logo')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">logo (Opsional)</label>
                                            <div class="col-md-9">
                                                <input type="file" id="input-file-now-custom-1" class="dropify"
                                                    name="logo2" data-show-remove="false" data-height="230"
                                                    data-default-file="{{ asset('upload/' . $config->logo2 ) }}" />
                                                @error('logo2')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Maintenance</label>
                                            <div class="col-md-9">
                                                <select class="form-control  @error('is_maintenance') is-invalid @enderror"
                                                    name="is_maintenance" id="is_maintenance">
                                                    <option value="" disabled selected>Select...</option>
                                                    <option value="1">YA</option>
                                                    <option value="0">TIDAK</option>
                                                </select>
                                                @error('is_maintenance')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Pinned News</label>
                                            <div class="col-md-9">
                                                <select class="form-control @error('pinned_news_id') is-invalid @enderror"
                                                    name="pinned_news_id" id="pinned_news_id">
                                                    <option value="" disabled selected>Select...</option>
                                                    @foreach ($berita as $item)
                                                        <option value="{{ $item->id }}"><b>{{ $item->penulis }}:</b>
                                                            {{ $item->judul }}</option>
                                                    @endforeach
                                                </select>
                                                @error('pinned_news_id')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Telp</label>
                                            <div class="col-md-3">
                                                <input type="text"
                                                    class="form-control  @error('view_telp') is-invalid @enderror"
                                                    name="view_telp" placeholder="Yang tampil"
                                                    value="{{ $config->view_telp }}">
                                                @error('view_telp')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <input type="text"
                                                    class="form-control  @error('url_telp') is-invalid @enderror"
                                                    name="url_telp" placeholder="Ketika di klik"
                                                    value="{{ $config->url_telp }}">
                                                @error('url_telp')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Website</label>
                                            <div class="col-md-3">
                                                <input type="text"
                                                    class="form-control  @error('view_website') is-invalid @enderror"
                                                    name="view_website" placeholder="Yang tampil"
                                                    value="{{ $config->view_website }}">
                                                @error('view_website')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <input type="text"
                                                    class="form-control  @error('url_website') is-invalid @enderror"
                                                    name="url_website" placeholder="Ketika di klik"
                                                    value="{{ $config->url_website }}">
                                                @error('url_website')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Alamat</label>
                                            <div class="col-md-3">
                                                <input type="text"
                                                    class="form-control  @error('view_alamat') is-invalid @enderror"
                                                    name="view_alamat" placeholder="Yang tampil"
                                                    value="{{ $config->view_alamat }}">
                                                @error('view_alamat')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <input type="text"
                                                    class="form-control  @error('url_alamat') is-invalid @enderror"
                                                    name="url_alamat" placeholder="Ketika di klik"
                                                    value="{{ $config->url_alamat }}">
                                                @error('url_alamat')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Facebook</label>
                                            <div class="col-md-9">
                                                <input type="text"
                                                    class="form-control  @error('url_facebook') is-invalid @enderror"
                                                    name="url_facebook" placeholder="Yang tampil"
                                                    value="{{ $config->url_facebook }}">
                                                @error('url_facebook')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Instagram</label>
                                            <div class="col-md-9">
                                                <input type="text"
                                                    class="form-control  @error('url_instagram') is-invalid @enderror"
                                                    name="url_instagram" placeholder="Yang tampil"
                                                    value="{{ $config->url_instagram }}">
                                                @error('url_instagram')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Twitter</label>
                                            <div class="col-md-9">
                                                <input type="text"
                                                    class="form-control  @error('url_twitter') is-invalid @enderror"
                                                    name="url_twitter" placeholder="Yang tampil"
                                                    value="{{ $config->url_twitter }}">
                                                @error('url_twitter')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">WhatsApp</label>
                                            <div class="col-md-9">
                                                <input type="text"
                                                    class="form-control  @error('url_whatsapp') is-invalid @enderror"
                                                    name="url_whatsapp" placeholder="Yang tampil"
                                                    value="{{ $config->url_whatsapp }}">
                                                @error('url_whatsapp')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Embed Map Google</label>
                                            <div class="col-md-9">
                                                <input type="text"
                                                    class="form-control  @error('embed_map') is-invalid @enderror"
                                                    name="embed_map" placeholder="Yang tampil"
                                                    value="{{ $config->embed_map }}">
                                                @error('embed_map')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">&nbsp;</label>
                                            <div class="col-md-9">
                                                <button type="submit" class="btn btn-primary">Simpan</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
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
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(function() {
            'use strict';
            $('.dropify').dropify();
            $('.js-basic-example').DataTable();

            $('#is_maintenance').val("{{ old('is_maintenance') ?? $config->is_maintenance }}")
            $('#pinned_news_id').val("{{ old('pinned_news_id') ?? $config->pinned_news_id }}")
            $('#pinned_news_id').select2()

        });
    </script>
@endsection
