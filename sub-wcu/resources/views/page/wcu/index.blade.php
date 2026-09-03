@extends('template')

@section('title')
World Class University
@endsection

@section('content')

@section('nav')
<li class="breadcrumb-item text-sm text-white active" aria-current="page">Update World Class University</li>
</ol>
<h6 class="font-weight-bolder text-white mb-0">Update World Class University</h6>
@endsection

<div class="container-fluid py-4">
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header pb-0">
          <div class="row">
            <div class="col-10">
              <center><h6>Update World Class University</h6></center>
          </div>

      </div>


  </div>
  <div class="card-body px-0 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
    <form action="{{ route('editwcu',$wcu->wcu_id)}}" method="post" enctype='multipart/form-data'>
            @csrf
            
            <div class=" px-3 pt-0 pb-2">
              <label>Section 1</label>
             <textarea name="section_1" class="form-control" id="summernote" cols="30" rows="20"> {{$wcu->section_1}}</textarea>
            </div>
            <div class=" px-3 pt-0 pb-2">
              <label>Section 2</label>
              <textarea name="section_2" class="form-control" id="summernote1" cols="30" rows="20">{{$wcu->section_2}}</textarea>
            </div>
            <div class=" px-3 pt-0 pb-2">
              <label>Section 3</label>
              <textarea name="section_3" class="form-control" id="summernote2" cols="30" rows="20">{{$wcu->section_3}}</textarea>
            </div>
            <div class=" px-3 pt-0 pb-2">
              <div class="row">
                <div class="col-md-9">
                  <label>Thumbnail</label>
                  <input type="file" name="thumbnail"  placeholder="Thumbnail" class="form-control">    
                  <div class=" px-4 pt-4 pb-2">
                    <button  class="btn btn-success waves-effect waves-light" type="submit" >Update</button>
                    <a href="{{route('wcu',$wcu->wcu_id)}}" class="btn btn-secondary">Cancel</a>
                  </div>
                </div>
                <div class="col-md-3">
                  <img src="{{asset('/')}}gambar/wcu/{{$wcu->thumbnail}}" width="100%">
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