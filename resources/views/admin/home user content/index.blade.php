@extends('admin.layout.index')
@section('title','Home User Content')
@section('content')
<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center">
              <p class="mb-0">Data Content Home User</p>
              <a href="{{ route('home_content_tambah') }}" class="btn btn-primary btn-sm ms-auto">Tambah</a>
            </div>
          </div>
          <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table align-items-center mb-0">
                    <thead>
                      <tr>
                        <th width="5%" class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">#</th>
                        <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Isi Content</th>
                        <th width="25%" class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Aksi</th>
                      </tr>
                    </thead>
                   <tbody>
                    @php
                        $no=1;
                    @endphp
                    @foreach ( $content as $data )
                    <tr>
                        <td align="center"> {{ $no++ }}</td>
                        <td> {!! $data->content !!}</td>
                        <td align="center">
                            <a href="{{ route('home_content_edit',$data->id) }}" class="btn btn-link text-primary text-gradient px-1 mb-0" ><i class="fas fa-pencil-alt text-dark me-2"></i></a>
                            <a href="{{ route('delete_home_content',$data->id) }}" onclick="return confirm('Yakin Menghapus Data?')" class="btn btn-link text-danger text-gradient px-1 mb-0" ><i class="far fa-trash-alt me-2"></i></a>

                        </td>
                    </tr>
                    @endforeach
                   </tbody>
                  </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script> --}}
  {{-- <script>
    function delete_home_content(id) {
        Swal.fire({
        title: 'Yakin Akan Dihapus?',
        text: " ",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Delete'
        }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
            url : 'delete_home_content/'+id,
            type:'post',
            data: {"_token": "{{ csrf_token() }}"},
            dataType:'JSON',
            success:function(res)
            {
                window.location.reload()
            }
            })

        }
        })
    }

    </script> --}}

@endsection
