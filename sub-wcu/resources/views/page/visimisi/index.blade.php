@extends('template')

@section('title')
Vision and Mission
@endsection

@section('content')

@section('nav')
<li class="breadcrumb-item text-sm text-white active" aria-current="page">Update Vision and Mission</li>
</ol>
<h6 class="font-weight-bolder text-white mb-0">Update Vision and Mission</h6>
@endsection

<div class="container-fluid py-4">
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header pb-0">
          <div class="row">
            <div class="col-10">
              <center><h6>Update Vision and Mission</h6></center>
          </div>

      </div>


  </div>
  <div class="card-body px-0 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
    <form action="{{ route('editvm',$vm->vm_id)}}" method="post" enctype='multipart/form-data'>
            @csrf
            
            <div class=" px-3 pt-0 pb-2">
              <label>Vision</label>
             <textarea name="visi" class="form-control" id="summernote" cols="30" rows="20"> {{$vm->visi}}</textarea>
            </div>
            <div class=" px-3 pt-0 pb-2">
              <label>Mission</label>
              <textarea name="misi" class="form-control" id="summernote1" cols="30" rows="20">{{$vm->misi}}</textarea>
            </div>
            <div class=" px-3 pt-0 pb-2">
              <label>Responsibilities</label>
              <textarea name="respon" class="form-control" id="summernote2" cols="30" rows="20">{{$vm->respon}}</textarea>
            </div>
           <div class=" px-3 pt-0 pb-2">
              <div class="row">
                <div class="col-md-9">
                  <label>Thumbnail</label>
                  <input type="file" name="thumbnail"  placeholder="Thumbnail" class="form-control">    
                  <div class=" px-4 pt-4 pb-2">
                   <button  class="btn btn-success waves-effect waves-light" type="submit" >Update</button>
                   <a href="{{route('vm',$vm->vm_id)}}" class="btn btn-secondary">Cancel</a>
                  </div>
                </div>
                <div class="col-md-3">
                  <img src="{{asset('/')}}gambar/vm/{{$vm->thumbnail}}" width="100%">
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
@section('script')
<script>
  $('#summernote').summernote({
    height:200
  });
  $('#summernote1').summernote({
    height:200
  });
  $('#summernote2').summernote({
    height:200
  });
</script>
@endsection