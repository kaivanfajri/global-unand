

@extends('dosen.layout.template')

@section('title')
Dosen - Ganti Password
@endsection

@section('content')

@section('nav')
<li class="breadcrumb-item text-sm text-white active" aria-current="page">Profil</li>
</ol>
<h6 class="font-weight-bolder text-white mb-0">Ganti Password</h6>
@endsection
<div class="container-fluid pt-4">
    <div class="row">
      <div class="col-12">
        <div class="card mb-4">
          <div class="card-header pb-0">
            <div class="row">
              <div class="col-12">
               <h5 class="text-center">Ganti Password</h5>
              </div>
            </div>


          </div>
          <div class="card-body px-5 pt-5 pb-2" style="min-height: calc(100vh - 250px) ">

            <form action="{{ route('editpassword', Auth::guard('dosenapp')->user()->id)}}" method="post" enctype='multipart/form-data'>
                @csrf


              <div class=" px-3 pt-0 pb-2">
                  <label>New Password</label>
                  <input type="password" name="password" id="password" placeholder="Password" class="form-control" value="">
                  @error('password')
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
