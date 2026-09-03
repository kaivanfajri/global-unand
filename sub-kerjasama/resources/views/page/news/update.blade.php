@extends('template')

@section('title')
News
@endsection

@section('content')

@section('nav')
<li class="breadcrumb-item text-sm text-white active" aria-current="page">Update News</li>
</ol>
<h6 class="font-weight-bolder text-white mb-0">Update News</h6>
@endsection

<div class="container-fluid py-4">
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header pb-0">
          <div class="row">
            <div class="col-10">
              <center><h6>Update News</h6></center>
          </div>

      </div>


  </div>
  <div class="card-body px-0 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
    <form action="{{ route('editnews',$news->news_id)}}" method="post" enctype='multipart/form-data'>
            @csrf
            
            <div class=" px-3 pt-0 pb-2">
              <label>Title</label>
              <input type="text" name="title" id="title" placeholder="Title" value="{{$news->title}}" class="form-control">
            </div>
            <div class=" px-3 pt-0 pb-2">
              <label>Content</label>
              <textarea name="content" class="form-control" id="summernote"  cols="30" rows="20">{{$news->content}}</textarea>
            </div>
            <div class=" px-3 pt-0 pb-2">
              <label>Date</label>
              <input type="datetime-local" name="date" id="date" value="{{$news->date}}" placeholder="Date" class="form-control">
            </div>
             <div class=" px-3 pt-0 pb-2">
              <label>Status</label>
              <select class="form-control" name="status">
              <option value= 1>Publish</option>
              <option value= 0>Unpublish</option>
              </select>
            </div>
             <div class=" px-3 pt-0 pb-2">
              <div class="row">
                <div class="col-md-9">
                  <label>Thumbnail</label>
                  <input type="file" name="thumbnail"  placeholder="Thumbnail" class="form-control">    
                  <div class=" px-4 pt-4 pb-2">
                    <button  class="btn btn-success waves-effect waves-light" type="submit" >Update</button>
                    <a href="{{route('news')}}" class="btn btn-secondary">Cancel</a>
                  </div>
                </div>
                <div class="col-md-3">
                  <img src="{{asset('/')}}gambar/news/{{$news->thumbnail}}" width="100%">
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
</script>
@endsection