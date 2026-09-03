@extends('template')

@section('title')
UNAND - Fakultas
@endsection

@section('content')

@section('nav')
<li class="breadcrumb-item text-sm text-white active" aria-current="page">Update Fakultas</li>
</ol>
<h6 class="font-weight-bolder text-white mb-0">Update Fakultas</h6>
@endsection

<div class="container-fluid pt-4">
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header pb-0">
          <div class="row">
            <div class="col-12 mb-5">
              <h6 class="text-center">Update Fakultas</h6>
            </div>

          </div>


        </div>
        <div class="card-body px-4 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
          <form action="{{ route('editfakultas', $fakultas->id)}}" method="post" enctype='multipart/form-data'>
            @csrf

            <div class=" px-3 pt-0 pb-2">
              <label>Nama Fakultas</label>
              <input type="text" name="nama_fakultas" id="nama_fakultas" placeholder="Nama Fakultas" class="form-control" value="{{ $fakultas->nama_fakultas }}">
              @error('nama_fakultas')
              <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                  {{$message}}
              </div>
              @enderror
            </div>
            <div class=" px-4 pt-4 pb-2">
              <button  class="btn btn-success waves-effect waves-light" type="submit" >Simpan</button>
              <a href="{{route('fakultas')}}" class="btn btn-secondary">Cancel</a>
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
