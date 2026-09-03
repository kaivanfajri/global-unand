@extends('admin.layout.index')
@section('title','Download')
@section('content')
<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center">
              <p class="mb-0">Tambah Download</p>

            </div>
          </div>
          <div class="card-body">
            {{-- <form method="POST" action="{{ route('downloadinsert') }}" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-12">
                      <div class="form-group">
                        <label for="example-text-input" class="form-control-label ">Title</label>
                        <input class="form-control @error('title') is-invalid @enderror" name="title" type="input" placeholder="Title">
                        <div class="invalid-feedback">
                            @error('title')
                                {{ $message }}
                            @enderror
                        </div>
                    </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                          <label for="example-text-input" class="form-control-label">Dokumen</label>
                          <input class="form-control @error('dokumen') is-invalid @enderror" name="dokumen" type="file" value="">
                          <div class="invalid-feedback">
                            @error('dokumen')
                                {{ $message }}
                            @enderror
                        </div>
                        </div>
                      </div>
                </div>
                <a href="{{ route('download') }}" class="btn btn-dark btn-sm ms-auto ">Kembali</a>
                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
            </form> --}}
            <form action="{{ route('downloadinsert')}}" method="post" enctype='multipart/form-data'>
              @csrf
              
              <div class=" px-3 pt-0 pb-2">
                <label>Title</label>
                <input type="text" name="title" id="title" placeholder="Title" class="form-control">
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
                <input type="text" name="url" id="url" placeholder="Url" class="form-control">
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

  {{-- ubah tipe  --}}
  <script type="text/javascript">
  
    function ubahtype(el){
      $('#url').attr('type', el.value)
    }
  </script>

@endsection
