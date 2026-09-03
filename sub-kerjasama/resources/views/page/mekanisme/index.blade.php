@extends('template')

@section('title')
    Mekanisme
@endsection

@section('content')
@section('nav')
    <li class="breadcrumb-item text-sm text-white active" aria-current="page">Update Mekanisme</li>
    </ol>
    <h6 class="font-weight-bolder text-white mb-0">Update Mekanisme</h6>
@endsection

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-10">
                            <center>
                                <h6>Update Mekanisme</h6>
                            </center>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
                    <form action="{{ route('editmechanism', $mekanisme->mekanisme_id) }}" method="post"
                        enctype='multipart/form-data'>
                        @csrf
                        <div class=" px-3 pt-0 pb-2">
                            <label>Mekanisme Pengajuan</label>
                            <textarea name="pengajuan" class="form-control" id="summernote" cols="30" rows="20"> {{ $mekanisme->pengajuan }}</textarea>
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Memorandum of Understanding (MoU)</label>
                            <textarea name="mou" class="form-control" id="summernote1" cols="30" rows="20">{{ $mekanisme->mou }}</textarea>
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Memorandum of Agreement (MoA)</label>
                            <textarea name="moa" class="form-control" id="summernote2" cols="30" rows="20">{{ $mekanisme->moa }}</textarea>
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <button class="btn btn-success waves-effect waves-light" type="submit">Update</button>
                            <a href="{{ route('mechanism', $mekanisme->mekanisme_id) }}"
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
