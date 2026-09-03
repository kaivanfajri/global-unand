@extends('template')

@section('title')
    Map Statistics
@endsection

@section('content')
@section('nav')
    <li class="breadcrumb-item text-sm text-white active" aria-current="page">Map Statistics</li>
    </ol>
    <h6 class="font-weight-bolder text-white mb-0">Map Statistics</h6>
@endsection

<div class="container-fluid pt-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <center>
                        <h6>Map Statistics</h6>
                    </center>
                </div>
                <div class="card-body px-0 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
                    <div class=" px-3 pt-0 pb-2">
                        <a href="{{ env('ASSET_URL') }}/data/template_populations.xlsx" class="btn btn-info waves-effect waves-light">Download
                            Template</a>
                    </div>
                    <form action="{{ route('mapstats.upload') }}" method="post" enctype='multipart/form-data'>
                        @csrf
                        <input type="hidden" class="form-control" name="type" value="International Student">
                        <div class=" px-3 pt-0 pb-2">
                            <label>International Student</label>
                            <input type="file" class="form-control" name="excel_file">
                        </div>
                        <div class=" px-3 pb-2">
                            <button class="btn btn-success waves-effect waves-light" type="submit">Upload & Apply
                                Changes</button>
                        </div>
                    </form>
                    <form action="{{ route('mapstats.upload') }}" method="post" enctype='multipart/form-data'>
                        @csrf
                        <input type="hidden" class="form-control" name="type" value="Visiting Professor">
                        <div class=" px-3 pt-0 pb-2">
                            <label>International Faculty</label>
                            <input type="file" class="form-control" name="excel_file">
                        </div>
                        <div class=" px-3 pb-2">
                            <button class="btn btn-success waves-effect waves-light" type="submit">Upload & Apply
                                Changes</button>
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
