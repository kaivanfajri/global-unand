@extends('template')

@section('title')
    Slider
@endsection

@section('content')
@section('nav')
    <li class="breadcrumb-item text-sm text-white active" aria-current="page">Update Slider</li>
    </ol>
    <h6 class="font-weight-bolder text-white mb-0">Update Slider</h6>
@endsection

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-10">
                            <center>
                                <h6>Update Slider</h6>
                            </center>
                        </div>

                    </div>


                </div>
                <div class="card-body px-0 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
                    <form action="{{ route('editslider', $slider->slider_id) }}" method="post"
                        enctype='multipart/form-data'>
                        @csrf

                        <div class=" px-3 pt-0 pb-2">
                            <label>Title</label>
                            <input type="text" name="title" id="title" value="{{ $slider->title }}"
                                placeholder="Title" class="form-control">
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Button Url</label>
                            <input type="text" name="btn_url" id="btn_url" value="{{ $slider->btn_url }}"
                                placeholder="Button Url" class="form-control">
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Button Text</label>
                            <input type="text" name="btn_text" id="btn_text" value="{{ $slider->btn_text }}"
                                placeholder="Buntton Text" class="form-control">
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <div class="row">
                                <div class="col-md-9">
                                    <label>Thumbnail <span style="color: red">*ukuran 7680px X 3360px</span></label>
                                    <input type="file" name="thumbnail" placeholder="Thumbnail" class="form-control">
                                    <div class=" px-4 pt-4 pb-2">
                                        <button class="btn btn-success waves-effect waves-light"
                                            type="submit">Update</button>
                                        <a href="{{ route('slider') }}" class="btn btn-secondary">Cancel</a>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <img src="{{ asset('/') }}gambar/slider/{{ $slider->thumbnail }}" width="100%">
                                </div>
                            </div>
                        </div>


                    </form>

                </div>
            </div>
        </div>
    </div>


</div>
@endsection
