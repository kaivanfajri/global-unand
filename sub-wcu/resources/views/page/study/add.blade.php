@extends('template')

@section('title')
Study
@endsection

@section('content')

@section('nav')
<li class="breadcrumb-item text-sm text-white active" aria-current="page">Add Study</li>
</ol>
<h6 class="font-weight-bolder text-white mb-0">Add Study</h6>
@endsection

<div class="container-fluid pt-4">
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header pb-0">
          <div class="row">
            <div class="col-10">
              <center><h6>Add Study</h6></center>
            </div>
            
          </div>
          
          
        </div>
        <div class="card-body px-0 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
          <form action="{{ route('simpanstudy')}}" method="post" enctype='multipart/form-data'>
            @csrf
            
            <div class=" px-3 pt-0 pb-2">
              <label>Title</label>
              <input type="text" name="title" id="title" placeholder="Title" class="form-control">
            </div>
            <div class=" px-3 pt-0 pb-2">
              <label>Thumbnail</label>
              <input type="file" name="thumbnail" id="thumbnail" placeholder="Thumbnail" class="form-control">
            </div>
            <div class=" px-3 pt-0 pb-2">
              <label>Information</label>
              <input type="text" name="information" id="information" placeholder="Information" class="form-control">
            </div>
<div class=" px-3 pt-0 pb-2">
              <label>Link</label>
              <input type="text" name="link" id="link" placeholder="Link" class="form-control">
            </div>
          
            
            <div class=" px-4 pt-4 pb-2">
              <button  class="btn btn-success waves-effect waves-light" type="submit" >Simpan</button>
              <a href="{{route('study')}}" class="btn btn-secondary">Cancel</a>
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
    height:200
  });
</script>
@endsection
