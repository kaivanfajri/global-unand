

@extends('dosen.layout.template')

@section('title')
Dosen - Profil
@endsection

@section('content')

@section('nav')
<li class="breadcrumb-item text-sm text-white active" aria-current="page">Profil</li>
</ol>
<h6 class="font-weight-bolder text-white mb-0">Profil</h6>
@endsection
<div class="container-fluid pt-4">
    <div class="row">
      <div class="col-12">
        <div class="card mb-4">
          <div class="card-header pb-0">
            <div class="row">
              <div class="col-12">
               <h5 class="text-center">Profil</h5>
              </div>

            </div>


          </div>
          <div class="card-body px-5 pt-5 pb-2" style="min-height: calc(100vh - 250px) ">
            <form action="" method="post" enctype='multipart/form-data'>
              @csrf

              <div class=" px-3 pt-0 pb-2">
                  <a href="" class="btn btn-dark btn-sm ms-auto mt-2">Edit Profil</a>
              </div>
              <div class=" px-3 pt-0 pb-2">
                  <label>Nama</label>
                  <input type="text" name="nama" id="nama" placeholder="Nama" class="form-control">
                  {{-- @error('nama')
                  <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                      {{$message}}
                  </div>
                  @enderror --}}
              </div>
              <div class=" px-3 pt-0 pb-2">
                <label>Foto</label>
                <input type="file" name="foto" id="foto" placeholder="Foto" class="form-control">
                {{-- @error('foto')
                <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                    {{$message}}
                </div>
                @enderror --}}
              </div>
              <div class=" px-3 pt-0 pb-2">
                  <label>NIDN</label>
                  <input type="number" name="nidn" id="nidn" placeholder="NIDN" class="form-control">
                  {{-- @error('nama')
                  <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                      {{$message}}
                  </div>
                  @enderror --}}
              </div>
              <div class=" px-3 pt-0 pb-2">
                  <label>Email</label>
                  <input type="email" name="email" id="email" placeholder="Email" class="form-control">
                  {{-- @error('nama')
                  <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                      {{$message}}
                  </div>
                  @enderror --}}
              </div>
              <div class=" px-3 pt-0 pb-2">
                <label>Pilih Fakultas </label>
                  <select class="form-select" aria-label="Default select example" name="id_fakultas" id="id_fakultas">
                      <option value="" selected disabled>Pilih Fakultas</option>
                      {{-- @foreach ($kategori as $data)
                      <option value="{{$data->id}}">{{$data->nama_kategori}}</option>
                      @endforeach --}}
                  </select>
                {{-- @error('id_kategori')
                <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                    {{$message}}
                </div>
                @enderror --}}
              </div>
              <div class=" px-3 pt-0 pb-2">
                <label>Pilih Jurusan </label>
                  <select class="form-select" aria-label="Default select example" name="id_jurusan" id="id_jurusan">
                      <option value="" selected disabled>Pilih Jurusan</option>
                      {{-- @foreach ($kategori as $data)
                      <option value="{{$data->id}}">{{$data->nama_kategori}}</option>
                      @endforeach --}}
                  </select>
                {{-- @error('id_kategori')
                <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                    {{$message}}
                </div>
                @enderror --}}
              </div>

              {{-- <div class=" px-3 pt-0 pb-2">
                  <label>Content</label>
                  <textarea name="content" class="form-control" id="summernote" cols="30" rows="30"></textarea>
                  @error('content')
                  <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                      {{$message}}
                  </div>
                  @enderror
                </div> --}}
              <div class=" px-4 pt-4 pb-2">
                <button  class="btn btn-success waves-effect waves-light" type="submit" >Simpan</button>
                <a href="{{route('admin_research')}}" class="btn btn-secondary">Cancel</a>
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
