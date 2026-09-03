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
                        <h1 class="page-title">Lowongan Kerja</h1>
                        <ol class="breadcrumb page-breadcrumb">
                            <li class="breadcrumb-item"><a href="#">University</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Lowongan Kerja</li>
                        </ol>
                    </div>
                    {{-- <ul class="nav nav-tabs page-header-tab">
                        <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#Library-all">List View</a>
                        </li>
                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#Library-add">Add</a></li>
                        <li class="nav-item"><a class="nav-link" id="Library-tab-Boot" data-toggle="tab"
                                href="#Library-add-Boot">Add Bootstrap Style</a></li>
                    </ul> --}}
                </div>
            </div>
        </div>
        <div class="section-body mt-4">
            <div class="container-fluid">
                <div class="tab-content">
                    <div class="tab-pane active" id="Courses-all">
                        <div class="row row-deck">
                			@foreach($loker as $item)
                            <div class="col-xl-4 col-lg-4 col-md-6">
                                <div class="card">
                                    <a href="{{ route('app.loker.view', $item->id) }}"><img class="card-img-top" src="{{ asset('upload/' . $item->image) }}" alt=""></a>
                                    <div class="card-body d-flex flex-column">
                                        <h5><a href="{{ route('app.loker.view', $item->id) }}">{{ $item->perusahaan }}</a></h5>
                                        <div class="text-muted">{!! Str::limit(strip_tags($item->deskripsi), 100) !!}</div>


                                    </div>
                                </div>
                            </div>
                            @endforeach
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
