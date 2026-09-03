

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

            <form action="{{ route('editprofildosen', Auth::guard('dosenapp')->user()->id)}}" method="post" enctype='multipart/form-data'>
                @csrf

              <div class=" px-3 pt-0 pb-2">
                  <label>Foto</label><br>
                    <img class="border-radius-md  mb-3" style="width: 200px; height: 200px; object-fit: cover; object-position: center 20%;"  src="{{asset('/')}}gambar/dosen/{{Auth::guard('dosenapp')->user()->foto  }}" alt="Foto Belum diupload">
                  <input type="file" name="foto" id="foto" placeholder="Foto" class="form-control">
                  @error('foto')
                  <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                      {{$message}}
                  </div>
                  @enderror
              </div>
              <div class=" px-3 pt-0 pb-2">
                  <label>Nama</label>
                  <input type="text" name="nama" id="nama" placeholder="Nama" class="form-control" value="{{Auth::guard('dosenapp')->user()->nama}}">
                  @error('nama')
                  <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                      {{$message}}
                  </div>
                  @enderror
              </div>

              <div class=" px-3 pt-0 pb-2">
                  <label>NIDN</label>
                  <input type="text" name="nidn" id="nidn" placeholder="NIDN" class="form-control"  value="{{Auth::guard('dosenapp')->user()->nidn}}">
                  @error('nidn')
                  <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                      {{$message}}
                  </div>
                  @enderror
              </div>
              <div class=" px-3 pt-0 pb-2">
                  <label>Email</label>
                  <input type="email" name="email" id="email" placeholder="Email" class="form-control" value="{{Auth::guard('dosenapp')->user()->email ?? 'data tidak ada'}}">
                  @error('email')
                  <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                      {{$message}}
                  </div>
                  @enderror
              </div>
              <div class=" px-3 pt-0 pb-2">
                <label>Pilih Fakultas </label>
                  <select class="form-select" aria-label="Default select example" name="id_fakultas" id="fakultas">
                      <option value="" selected disabled>Pilih Fakultas</option>
                      @foreach ($fakultas as $data)
                      <option value="{{$data->id}}" {{ $data->id == $dosen->id_fakultas ? 'selected' : '' }}>{{$data->nama_fakultas}}</option>
                      @endforeach
                  </select>


                @error('id_fakultas')
                <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                    {{$message}}
                </div>
                @enderror
              </div>
              <div class=" px-3 pt-0 pb-2">
                <label>Pilih Jurusan </label>
                  <select class="form-select" aria-label="Default select example" name="id_jurusan" id="jurusan">
                      <option value="" selected disabled>Pilih Jurusan</option>
                      @foreach ($jurusan as $data)
                      <option value="{{ $data->id }}" {{ $data->id == Auth::guard('dosenapp')->user()->id_jurusan ? 'selected' : '' }}>{{ $data->nama_jurusan }}</option>
                      @endforeach

                  </select>
                @error('id_jurusan')
                <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                    {{$message}}
                </div>
                @enderror
              </div>

              <div class=" px-4 pt-4 pb-2">
                <button  class="btn btn-success waves-effect waves-light" type="submit" >Update</button>
                {{-- <a href="{{route('profil_dosen')}}" class="btn btn-secondary">Cancel</a> --}}
              </div>

            </form>
          </div>
        </div>
      </div>
    </div>


  </div>

@endsection

@section('script')
{{-- summernote --}}
<script>
  $('#summernote').summernote({
    height:200
  });
</script>
@endsection


    {{-- dropdown onchange fakultas-jurusan --}}
    <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
       <script>
            $(document).ready(function() {
            $('#fakultas').on('change', function() {
                var id_fakultas = $(this).val();
                const jurusan = $('#jurusan');
                $('#jurusan').empty();
                console.log(id_fakultas);
                jurusan.append('<option value="">Pilih Jurusan</option>');
                    $.ajax({
                        url: '/sub-wcu/dosen/jurusan/' + id_fakultas,
                        type: 'GET',
                        data: {
                            '_token': '{{ csrf_token() }}'
                        },
                        dataType: 'json',
                        success: function(data) {
                            console.log(data);
                            $.each(data, function(i, item){
                                jurusan.append(`<option value='${item.id}'>${item.nama_jurusan}</option>`);
                            })
                        }
                    });
            });
            });
        </script>
