@extends('app.layout')
@section('content')
    <div class="page">
        @include('app.components.topbar')
        <div class="section-body">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center ">
                    <div class="header-action">
                        <h1 class="page-title">Admin Permission</h1>
                        <ol class="breadcrumb page-breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Admin</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Admin Permission</li>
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
                            <div class="col-md-12 col-sm-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Admin Permission</h3>
                                        <div class="card-options ">
                                            <a href="#" class="card-options-collapse" data-toggle="card-collapse"><i
                                                    class="fe fe-chevron-up"></i></a>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <form action="{{ route('app.admin.admin_permission.update') }}" method="post">
                                            @csrf
                                            @method('patch')
                                            <div class="row">
                                                @foreach ($permissions as $key => $permission)
                                                    <div class="col-lg-4 col-md-6 col-12">
                                                        <div>
                                                            <input type="checkbox" id="{{ $key }}" name="{{ $permission->id }}" {{ $permission->enabled == 1 ? 'checked' : '' }}>
                                                            <label for="{{ $key }}">{{ ucwords(str_replace('_', ' ', $permission->permissions_name)) }}</label>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <div class="row mt-2">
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
    </div>
@endsection
@section('script')
    <script src="{{ asset('assets') }}/bundles/dataTables.bundle.js"></script>
    <script src="{{ asset('assets/plugins/dropify/js/dropify.min.js') }}"></script>
    <script src="{{ asset('assets/bundles/summernote.bundle.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endsection
