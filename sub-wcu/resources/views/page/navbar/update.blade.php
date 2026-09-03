@extends('template')

@section('title')
Menu
@endsection

@section('content')

@section('nav')
<li class="breadcrumb-item text-sm text-white active" aria-current="page">Update Menu</li>
</ol>
<h6 class="font-weight-bolder text-white mb-0">Update Menu</h6>
@endsection

<div class="container-fluid py-4">
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header pb-0">
          <div class="row">
            <div class="col-10">
              <center><h6>Update Menu</h6></center>
          </div>

      </div>


  </div>
  <div class="card-body px-0 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
    <form action="{{ route('editnavbar',$navbar->navbar_id)}}" method="post" enctype='multipart/form-data'>
            @csrf
            
            <div class=" px-3 pt-0 pb-2">
              <label>Title</label>
              <input type="text" name="title" id="title" value="{{$navbar->title}}" placeholder="Title" class="form-control">
            </div>
            <div class=" px-3 pt-0 pb-2">
              <label>In</label>
              <select name="parent_id" id="parent_id" class="form-control">
                <option value="" disable selected>-- SELECT -- </option>

                @foreach ($navbar_id as $item)
                <option value="{{$item->navbar_id}}" > {{$item->title}}</option>
                @endforeach
              </select>

              @error('navbar')
              <i class="text-danger">{{$message}}</i>
              @enderror

            </div>
             @if($navbar->url != "vm" && $navbar->url != "world_class" && $navbar->url != "frequently" && $navbar->url != "study" && $navbar->url != "download" && $navbar->url != "news" && $navbar->url != "visiting")
             <div class=" px-3 pt-0 pb-2">
              <label>Url <span style="color: red">* awali dengan / , tidak boleh sama dengan url lainnya</span></label>
              <input type="text" name="url" id="url" placeholder="Url" value="{{$navbar->url}}" class="form-control">
            </div>
            @endif
            <div class=" px-4 pt-4 pb-2">
              <button  class="btn btn-success waves-effect waves-light" type="submit" >Simpan</button>
              <a href="{{route('navbar')}}" class="btn btn-secondary">Cancel</a>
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