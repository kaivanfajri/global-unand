@extends('template')

@section('title')
    Profil
@endsection

@section('content')
@section('nav')
    <li class="breadcrumb-item text-sm text-white active" aria-current="page">Profil</li>
    </ol>
    <h6 class="font-weight-bolder text-white mb-0">Profil</h6>
@endsection

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header pb-0">
                    <div class="d-flex align-items-center">
                        <p class="mb-0"> Profile</p>
                    </div>
                </div>
                <div class="card-body">
                    <p class="text-uppercase text-sm">User Information</p>
                    <form action="{{ route('editprofil', Auth::user()->id) }}" method="post"
                        enctype='multipart/form-data'>
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label">Nama Lengkap</label>
                                    <input class="form-control" type="text" name="nama_lengkap"
                                        value="{{ Auth::user()->nama_lengkap }}">
                                </div>
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label">Username</label>
                                    <input class="form-control" type="text" name="username"
                                        value="{{ Auth::user()->username }}">
                                </div>
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label">No Telp</label>

                                    <input class="form-control" type="text" name="no_telp"
                                        value="{{ Auth::user()->no_telp }}">
                                </div>
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label">New Password</label>
                                    <input class="form-control" name="password" type="text">
                                </div>
                                <div class=" px-4 pt-4 pb-2">
                                    <button class="btn btn-success waves-effect waves-light"
                                        type="submit">Update</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endsection
