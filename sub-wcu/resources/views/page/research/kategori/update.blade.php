@extends('template')

@section('title')
UNAND Research & Result
@endsection

@section('content')

@section('nav')
<li class="breadcrumb-item text-sm text-white active" aria-current="page">Update Kategori Research & Result</li>
</ol>
<h6 class="font-weight-bolder text-white mb-0">Update Kategori Research & Result</h6>
@endsection

<div class="container-fluid pt-4">
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header pb-0">
          <div class="row">
            <div class="col-10">
              <center><h6>Update Kategori Research & Result</h6></center>
            </div>
            
          </div>
          
          
        </div>
        <div class="card-body px-0 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
          <form action="{{ route('editkategori',$research->id)}}" method="post" enctype='multipart/form-data'>
            @csrf
            
            <div class=" px-3 pt-0 pb-2">
              <label>Nama Kategori</label>
              <input type="text" name="nama_kategori" id="nama_kategori" value="{{$research->nama_kategori}} " placeholder="Nama Kategori" class="form-control">
              @error('nama_kategori')
              <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                  {{$message}}
              </div>
              @enderror
            </div>
			      <div class=" px-3 pt-0 pb-2">
              <label>Gambar</label>
              <br>
              <img class="py-2 px-1" width="40%" src="{{asset('/')}}gambar/research/{{$research->gambar}}" alt="">
              <input type="file" name="gambar" id="gambar" placeholder="Gambar" class="form-control">
              @error('gambar')
              <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                  {{$message}}
              </div>
              @enderror
            </div>
            <div class=" px-3 pt-0 pb-2">
                <label>Deskripsi Singkat</label>
                <textarea name="deskripsi" class="form-control" maxlength="90" minlength="2" id="" cols="30" rows="2">{{$research->deskripsi}} </textarea>
                @error('deskripsi')
                <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                    {{$message}}
                </div>
                @enderror
              </div>
            <div class=" px-4 pt-4 pb-2">
              <button  class="btn btn-success waves-effect waves-light" type="submit" >Simpan</button>
              <a href="{{route('admin_research_kategori')}}" class="btn btn-secondary">Cancel</a>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>
  
  
</div>




@endsection

{{-- @section('script')
<script>
  $('#summernote').summernote({
    height:200
  });
</script>
@endsection --}}
