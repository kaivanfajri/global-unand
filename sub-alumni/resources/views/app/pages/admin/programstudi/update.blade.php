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
                        <h1 class="page-title">Program Studi</h1>
                        <ol class="breadcrumb page-breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Admin</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Program Studi</li>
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
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Data</h3>
                                        <div class="card-options ">
                                            <a href="#" class="card-options-collapse" data-toggle="card-collapse"><i
                                                    class="fe fe-chevron-up"></i></a>
                                        </div>
                                    </div>
                                    <form class="card-body"
                                        action="{{ route('app.admin.programstudi.update', $programstudi->id) }}"
                                        method="post">
                                        @csrf
                                        <div class="row clearfix">
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label>Program Studi</label>
                                                    <input type="text" name="name"
                                                        class="form-control @error('name') is-invalid @enderror"
                                                        value="{{ $programstudi->name }}" value="{{ old('name') }}">
                                                    @error('name')
                                                        <sup class="text-danger">{{ $message }}</sup>
                                                    @enderror
                                                </div>
                                                @if (auth()->user()->is_superadmin)
                                                    <div class="form-group">
                                                        <label>Fakultas</label>

                                                        <select name="fakultas_id" id="fakultas_id" class="form-control">
                                                            <option value="" disable selected>-- SELECT -- </option>

                                                            @foreach ($fakultas as $item)
                                                                <option value="{{ $item->id }}"> {{ $item->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>

                                                        @error('fakultas_id')
                                                            <i class="text-danger">{{ $message }}</i>
                                                        @enderror
                                                    </div>
                                                @else
                                                    @php
                                                        $user = auth()->user();
                                                        $admin = \App\Models\Admin::where(
                                                            'id',
                                                            $user->admin_id,
                                                        )->first();
                                                        $fakultas = \App\Models\Fakultas::where(
                                                            'name',
                                                            $admin->fakultas,
                                                        )->first();
                                                    @endphp
                                                    <input type="hidden" name="fakultas_id" value="{{ $fakultas->id }}">
                                                @endif
                                            </div>
                                            <div class="col-sm-12">
                                                <button type="submit" class="btn btn-primary">Simpan</button>
                                            </div>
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
            $('#fakultas_id').val("{{ $programstudi->fakultas_id }}")

        });
    </script>
@endsection
