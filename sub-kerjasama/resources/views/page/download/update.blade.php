@extends('template')

@section('title')
    Download
@endsection

@section('content')
@section('nav')
    <li class="breadcrumb-item text-sm text-white active" aria-current="page">Update Area Download</li>
    </ol>
    <h6 class="font-weight-bolder text-white mb-0">Update Area Download</h6>
@endsection

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-10">
                            <center>
                                <h6>Update Area Download</h6>
                            </center>
                        </div>

                    </div>


                </div>
                <div class="card-body px-0 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
                    <form action="{{ route('editdownload', $download->download_id) }}" method="post"
                        enctype='multipart/form-data'>
                        @csrf

                        <div class=" px-3 pt-0 pb-2">
                            <label>Title</label>
                            <input type="text" name="title" id="title" placeholder="Title"
                                value="{{ $download->title }}" class="form-control">
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Type</label>
                            <select class="form-control" onchange="ubahtype(this)">
                                <option value="url">Url</option>
                                <option value="file">File</option>
                            </select>

                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Url/File</label>
                            <input type="text" name="url" id="url" placeholder="Url"
                                value="{{ $download->url }}" class="form-control">
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Thumbnail <span style="color: red">*ukuran 1080px X 1920px / resolusi
                                    9:16</span></label>
                            <input type="file" name="thumbnail" id="thumbnail" placeholder="Thumbnail"
                                class="form-control">
                        </div>
                        <div class=" px-4 pt-4 pb-2">
                            <button class="btn btn-success waves-effect waves-light" type="submit">Simpan</button>
                            <a href="{{ route('download') }}" class="btn btn-secondary">Cancel</a>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>


</div>
<script type="text/javascript">
    function ubahtype(el) {
        $('#url').attr('type', el.value)
    }
</script>
@endsection
@section('script')
<script>
    $('#summernote').summernote({
        height: 200
    });
</script>
@endsection
