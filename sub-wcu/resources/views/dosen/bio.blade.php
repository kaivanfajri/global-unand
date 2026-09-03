
@extends('dosen.layout.template')

@section('title')
Dosen - Biografi
@endsection

@section('content')

@section('nav')
<li class="breadcrumb-item text-sm text-white active" aria-current="page">Biografi</li>
</ol>
<h6 class="font-weight-bolder text-white mb-0">Biografi</h6>
@endsection
<div class="container-fluid pt-4">
    <div class="row">
      <div class="col-12">
        <div class="card mb-4">
          <div class="card-header pb-0">
            <div class="row">
              <div class="col-12">
                <h5 class="text-center">Biografi</h5>
              </div>

            </div>

          </div>
          <div class="card-body px-4 pt-5 pb-2" style="min-height: calc(100vh - 250px) ">

            <form action="{{ route('editbiodosen', Auth::guard('dosenapp')->user()->id)}}" method="post" enctype='multipart/form-data'>
              @csrf

              <div class=" px-3 pt-0 mb-4 ">
                <h6 class="text-danger" style="text-transform:uppercase">⚠ Biografi wajib diisi dengan menggunakan Bahasa Inggris</h6>
              </div>
              <div class=" px-3 pt-0 mb-4">

              </div>
              <div class=" px-3 pt-0 mb-4">
                  <label>Paragraf 1 </label>
                  <textarea name="paragraf1" class="form-control" id="summernote" cols="30" rows="30">{{Auth::guard('dosenapp')->user()->paragraf1}}</textarea>
                  @error('paragraf1')
                      <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                          {{$message}}
                      </div>
                  @enderror
              </div>
              <div class=" px-3 pt-0 mb-4">
                  <label>Paragraf 2 </label>
                  <textarea name="paragraf2" class="form-control" id="summernote2" cols="30" rows="30">{{Auth::guard('dosenapp')->user()->paragraf2}}</textarea>
                  @error('paragraf2')
                  <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                      {{$message}}
                  </div>
                  @enderror
              </div>
              <div class=" px-3 pt-0 mb-4">
                  <label>Paragraf 3 </label>
                  <textarea name="paragraf3" class="form-control" id="summernote3" cols="30" rows="30">{{Auth::guard('dosenapp')->user()->paragraf3}}</textarea>
                  @error('paragraf3')
                  <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                      {{$message}}
                  </div>
                  @enderror
              </div>
              <div class=" px-3 pt-0 mb-4">
                  <label>Paragraf 4 </label>
                  <textarea name="paragraf4" class="form-control" id="summernote4" cols="30" rows="30">{{Auth::guard('dosenapp')->user()->paragraf4}}</textarea>
                  @error('paragraf4')
                  <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                      {{$message}}
                  </div>
                  @enderror
              </div>
              <div class=" px-4 pt-4 mb-4">
                <button  class="btn btn-success waves-effect waves-light" type="submit" >Update</button>
                {{-- <a href="{{route('biografi')}}" class="btn btn-secondary">Cancel</a> --}}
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
    placeholder:'Berisikan mengenai .....',
    height:200
  });
  $('#summernote2').summernote({
    placeholder:'Berisikan mengenai .....',
    height:200
  });
  $('#summernote3').summernote({
    placeholder:'Berisikan mengenai .....',
    height:200
  });
  $('#summernote4').summernote({
    placeholder:'Berisikan mengenai .....',
    height:200
  });
</script>
@endsection
