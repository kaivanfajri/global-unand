@extends('admin.layout.index')
@section('title','Program')
@section('content')
<div class="container-fluid pt-4">
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header pb-0">
          <div class="row">
            <div class="col-10">
              <center><h6>Edit Program</h6></center>
            </div>
            
          </div>
          
          
        </div>
        <div class="card-body px-0 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
          <form action="{{ route('programupdate',$program->id_programs) }}" method="post" enctype='multipart/form-data'>
            @csrf
            <div class=" px-3 pt-0 pb-2">
              <label>Title</label>
              <input type="text" class="form-control" name="title" value="{{ $program->title}}">
              @error('title')
              <div class="text-danger ml-1" style="font-size: 13px">
                  {{$message}}
              </div>
              @enderror
            </div>
            <div class=" px-3 pt-0 pb-2">
              <label>Content</label>
              <textarea name="content" class="form-control" id="summernote" cols="30" rows="20">{{ $program->content}}</textarea>
              @error('content')
              <div class="text-danger ml-1" style="font-size: 13px">
                  {{$message}}
              </div>
              @enderror
            </div>
            
				
			</div>
            
            <div class=" px-4 pt-4 pb-2">
              <button  class="btn btn-success waves-effect waves-light" type="submit" >Simpan</button>
              <a href="{{ route('program')}}" class="btn btn-secondary">Cancel</a>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>
  
  
</div>



@endsection
