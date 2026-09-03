@extends('template')

@section('title')
    Tentang Kami
@endsection

@section('content')
@section('nav')
    <li class="breadcrumb-item text-sm text-white active" aria-current="page">Update Tentang Kami</li>
    </ol>
    <h6 class="font-weight-bolder text-white mb-0">Update Tentang Kami</h6>
@endsection

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-10">
                            <center>
                                <h6>Update Tentang Kami</h6>
                            </center>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
                    <form action="{{ route('edittentangkami', $tentangkami->tentangkami_id) }}" method="post"
                        enctype='multipart/form-data'>
                        @csrf
                        <div class=" px-3 pt-0 pb-2">
                            <label>BKSDM</label>
                            <textarea name="bksdm" class="form-control" id="summernote" cols="30" rows="20"> {{ $tentangkami->bksdm }}</textarea>
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>SK Rektor</label>
                            <textarea name="skrektor" class="form-control" id="summernote1" cols="30" rows="20">{{ $tentangkami->skrektor }}</textarea>
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Tujuan</label>
                            <textarea name="tujuan" class="form-control" id="summernote2" cols="30" rows="20">{{ $tentangkami->tujuan }}</textarea>
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <button class="btn btn-success waves-effect waves-light" type="submit">Update</button>
                            <a href="{{ route('tentangkami', $tentangkami->tentangkami_id) }}"
                                class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
@section('script')
<script>
    $('#summernote').summernote({
        height: 200
    });
    $('#summernote1').summernote({
        height: 200
    });
    $('#summernote2').summernote({
        height: 200
    });
</script>
@endsection
