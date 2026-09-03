@extends('app.layout')
@section('head')
    <link rel="stylesheet" href="{{ asset('assets') }}/plugins/datatable/dataTables.bootstrap4.min.css">
    <link rel="stylesheet"
        href="{{ asset('assets') }}/plugins/datatable/fixedeader/dataTables.fixedcolumns.bootstrap4.min.css">
    <link rel="stylesheet"
        href="{{ asset('assets') }}/plugins/datatable/fixedeader/dataTables.fixedheader.bootstrap4.min.css">
@endsection
@section('content')
    <div class="page">
        @include('app.components.topbar')
        <!-- Start Page title and tab -->
        <div class="section-body">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center ">
                    <div class="header-action">
                        <h1 class="page-title">Program Study</h1>
                        <ol class="breadcrumb page-breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Admin</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Program Study</li>
                        </ol>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('app.admin.programstudi.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i>
                        Tambah</a>
                </div>
            </div>
        </div>
        <div class="section-body mt-4">
            <div class="container-fluid">
                <div class="tab-content">
                    <div class="tab-pane active" id="Student-all">
                        <div class="table-responsive">
                            <table
                                class="table table-hover js-basic-example dataTable table-striped table_custom border-style spacing5">
                                <thead>
                                    <tr>
                                        <th>NO</th>
                                        <th>Program Study</th>
                                        <th>Fakultas</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $no = 1;
                                    @endphp
                                    @foreach ($programstudi as $i => $item)
                                        <tr>
                                            <td><span class="font-16">
                                                    {{ $no++ }}
                                                </span></td>

                                            <td><span class="font-16">
                                                    {{ $item->name }}
                                                </span></td>
                                                <td><span class="font-16">
                                                    {{ $item->fakultas->name ?? '' }}
                                                </span></td>

                                            <td>
                                                <a href="{{ route('app.admin.programstudi.detail', $item->id) }}"
                                                    class="btn btn-icon btn-sm" title="Update"><i class="fa fa-edit"></i></a>
                                                    <a href="{{ route('app.admin.programstudi.destroy', $item->id) }}"
                                                    class="btn btn-icon btn-sm" title="Delete"><i class="fa fa-trash"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('assets') }}/bundles/dataTables.bundle.js"></script>
    <script>
        $(function() {
            'use strict';
            $('.js-basic-example').DataTable();
        });
    </script>
@endsection
