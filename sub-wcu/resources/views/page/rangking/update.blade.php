@extends('template')

@section('title')
Rangking
@endsection

@section('content')

@section('nav')
<li class="breadcrumb-item text-sm text-white active" aria-current="page">Update Rangking</li>
</ol>
<h6 class="font-weight-bolder text-white mb-0">Update Rangking</h6>
@endsection

<div class="container-fluid py-4">
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header pb-0">
          <div class="row">
            <div class="col-10">
              <center><h6>Update Rangking</h6></center>
          </div>

      </div>


  </div>
  <div class="card-body px-0 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
    <form action="{{ route('editrangking',$rangking->rangking_id)}}" method="post" enctype='multipart/form-data'>
            @csrf
            
            <div class=" px-3 pt-0 pb-2">
              <label>Title</label>
              <input type="text" name="title" id="title" value="{{$rangking->title}}" placeholder="Title" class="form-control">
            </div>
            <div class=" px-3 pt-0 pb-2">
              <label>Rangking</label>
              <input type="number" name="rangking" id="rangking" value="{{$rangking->rangking}}" placeholder="Rangking" class="form-control">
            </div>
             <div class=" px-3 pt-0 pb-2">
              <div class="row">
                <div class="col-md-9">
                  <label>Thumbnail</label>
                  <input type="file" name="thumbnail"  placeholder="Thumbnail" class="form-control">    
                  <div class=" px-4 pt-4 pb-2">
                    <button  class="btn btn-success waves-effect waves-light" type="submit" >Update</button>
                    <a href="{{route('rangking')}}" class="btn btn-secondary">Cancel</a>
                  </div>
                </div>
                <div class="col-md-3">
                  <img src="{{asset('/')}}gambar/rangking/{{$rangking->thumbnail}}" width="100%">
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
