@extends('template')

@section('title')
    Slider
@endsection

@section('content')
@section('nav')
    <li class="breadcrumb-item text-sm text-white active" aria-current="page">Add Slider</li>
    </ol>
    <h6 class="font-weight-bolder text-white mb-0">Add Slider</h6>
@endsection

<div class="container-fluid pt-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-10">
                            <center>
                                <h6>Add Slider</h6>
                            </center>
                        </div>

                    </div>


                </div>
                <div class="card-body px-0 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
                    <form action="{{ route('simpanslider') }}" method="post" enctype='multipart/form-data'>
                        @csrf

                        <div class=" px-3 pt-0 pb-2">
                            <label>Title</label>
                            <input type="text" name="title" id="title" placeholder="Title"
                                class="form-control">
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Thumbnail <span style="color: red">*ukuran 7680px X 3360px</span></label>
                            <input type="file" name="thumbnail" id="thumbnail" placeholder="Thumbnail"
                                class="form-control">
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Button Url</label>
                            <input type="text" name="btn_url" id="btn_url" placeholder="Button Url"
                                class="form-control">
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Button Text</label>
                            <input type="text" name="btn_text" id="btn_text" placeholder="Buntton Text"
                                class="form-control">
                        </div>
                        <div class=" px-4 pt-4 pb-2">
                            <button class="btn btn-success waves-effect waves-light" type="submit">Simpan</button>
                            <a href="{{ route('slider') }}" class="btn btn-secondary">Cancel</a>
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
</script>
@endsection
