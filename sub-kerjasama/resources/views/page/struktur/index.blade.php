@extends('template')

@section('title')
    Struktur
@endsection

@section('content')
@section('nav')
    <li class="breadcrumb-item text-sm text-white active" aria-current="page">Update Struktur</li>
    </ol>
    <h6 class="font-weight-bolder text-white mb-0">Update Struktur</h6>
@endsection

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-10">
                            <center>
                                <h6>Update Struktur</h6>
                            </center>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
                    <form action="{{ route('editstructure', $struktur->struktur_id) }}" method="post"
                        enctype='multipart/form-data'>
                        @csrf
                        <div class=" px-3 pt-0 pb-2">
                            <label>Gambar Struktur</label><br>
                            <img src="{{ asset('gambar/struktur/' . $struktur->thumbnail ) }}" alt="gambar struktur" class="mb-2" width="15%">
                            <input type="file" name="thumbnail" class="form-control">
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <button class="btn btn-success waves-effect waves-light" type="submit">Update</button>
                            <a href="{{ route('structure', $struktur->struktur_id) }}"
                                class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
