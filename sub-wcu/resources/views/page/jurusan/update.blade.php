@extends('template')

@section('title')
UNAND - Jurusan
@endsection

@section('content')

@section('nav')
<li class="breadcrumb-item text-sm text-white active" aria-current="page">Update Jurusan</li>
</ol>
<h6 class="font-weight-bolder text-white mb-0">Update Jurusan</h6>
@endsection

<div class="container-fluid pt-4">
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header pb-0">
          <div class="row">
            <div class="col-12 mb-5">
              <h6 class="text-center">Update Jurusan</h6>
            </div>

          </div>


        </div>
        <div class="card-body px-4 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
            <form action="{{ route('editjurusan', $jurusan->id)}}" method="post" enctype='multipart/form-data'>
              @csrf
              <div class=" px-3 pt-0 pb-2">
                  <label>Pilih Fakultas</label>
                    <select class="form-select" aria-label="Default select example" name="id_fakultas" id="id_fakultas">
                        <option value="" selected disabled>Pilih Fakultas</option>
                        @foreach ($fakultas as $data)
                        <option value="{{$data->id}}" {{ $data->id == $jurusan->id_fakultas ? 'selected' : '' }}>{{$data->nama_fakultas}}</option>
                        @endforeach
                    </select>
                  @error('id_fakultas')
                  <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                      {{$message}}
                  </div>
                  @enderror
                </div>
              <div class=" px-3 pt-0 pb-2">
                <label>Nama Jurusan</label>
                <input type="text" name="nama_jurusan" id="nama_jurusan" placeholder="Nama Jurusan" class="form-control" value="{{ $jurusan->nama_jurusan }}">
                @error('nama_jurusan')
                <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                    {{$message}}
                </div>
                @enderror
              </div>
              <div class=" px-4 pt-4 pb-2">
                <button  class="btn btn-success waves-effect waves-light" type="submit" >Simpan</button>
                <a href="{{route('jurusan')}}" class="btn btn-secondary">Cancel</a>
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
