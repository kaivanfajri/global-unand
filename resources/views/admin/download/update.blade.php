@extends('admin.layout.index')
@section('title','Download')
@section('content')
<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center">
              <p class="mb-0">Edit Download</p>

            </div>
          </div>
          <div class="card-body">
            <form action="{{ route('downloadupdate',$download->download_id)}}" method="post" enctype='multipart/form-data'>
              @csrf
              
              <div class=" px-3 pt-0 pb-2">
                <label>Title</label>
                <input type="text" name="title" id="title" placeholder="Title" value="{{$download->title}}" class="form-control">
                @error('title')
                  <div class="text-danger" style="font-size: 13px">
                      {{$message}}
                  </div>
                @enderror
              </div>
               <div class=" px-3 pt-0 pb-2">
                <label>Type</label>
                <select class="form-control" onchange="ubahtype(this)">
                  <option value="url">Url</option>
                  <option value="file">File</option>
                </select>
  
              </div>
              <div class=" px-3 pt-0 pb-2">
                <label>Url/File</label>
                <input type="text" name="url" id="url" placeholder="Url" value="{{$download->url}}" class="form-control">
                @error('url')
                  <div class="text-danger" style="font-size: 13px">
                      {{$message}}
                  </div>
                @enderror
              </div>
  
             
              
              <div class=" px-4 pt-4 pb-2">
                <button  class="btn btn-success waves-effect waves-light" type="submit" >Simpan</button>
                <a href="{{route('download')}}" class="btn btn-secondary">Cancel</a>
              </div>
  
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script type="text/javascript">
  
    function ubahtype(el){
      $('#url').attr('type', el.value)
    }
  </script>

@endsection
