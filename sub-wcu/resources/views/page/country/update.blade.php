@extends('template')

@section('title')
UNAND Country
@endsection

@section('content')

@section('nav')
<li class="breadcrumb-item text-sm text-white active" aria-current="page">Update UNAND Country</li>
</ol>
<h6 class="font-weight-bolder text-white mb-0">Update UNAND Country</h6>
@endsection

<div class="container-fluid py-4">
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header pb-0">
          <div class="row">
            <div class="col-10">
              <center><h6>Update UNAND Country</h6></center>
          </div>

      </div>


  </div>
  <div class="card-body px-0 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
    <form action="{{ route('editcountry',$country->country_id)}}" method="post" enctype='multipart/form-data'>
            @csrf
            
            <div class=" px-3 pt-0 pb-2">
              <label>Title</label>
              <input type="text" name="title" id="title" value="{{$country->title}}" placeholder="Title" class="form-control">
            </div>
<div class=" px-3 pt-0 pb-2">
              <label>Link</label>
              <input type="text" name="link" id="link" value="{{$country->link}}" placeholder="Link" class="form-control">
            </div>
             <div class=" px-3 pt-0 pb-2">
              <div class="row">
                <div class="col-md-9">
                  <label>Thumbnail</label>
                  <input type="file" name="thumbnail"  placeholder="Thumbnail" class="form-control">    
                  <div class=" px-4 pt-4 pb-2">
                    <button  class="btn btn-success waves-effect waves-light" type="submit" >Update</button>
                    <a href="{{route('country')}}" class="btn btn-secondary">Cancel</a>
                  </div>
                </div>
                <div class="col-md-3">
                  <img src="{{asset('/')}}gambar/country/{{$country->thumbnail}}" width="100%">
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
