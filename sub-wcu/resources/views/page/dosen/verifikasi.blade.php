@extends('template')

@section('title')
UNAND - Dosen
@endsection

@section('content')

@section('nav')
<li class="breadcrumb-item text-sm text-white active" aria-current="page">Verifikasi Dosen </li>
</ol>
<h6 class="font-weight-bolder text-white mb-0">Verifikasi Dosen</h6>
@endsection
<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center">
              <p class="mb-0">Data Dosen yang belum diverifikasi</p>
              {{-- <a href="{{route('adddosen') }}" class="btn btn-primary btn-sm ms-auto">Tambah</a> --}}
            </div>
          </div>
          <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table align-items-center mb-0">
                    <thead>
                      <tr>
                        <th width="5%" class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">#</th>
                        <th width="15%" class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Nama Dosen</th>
                        <th width="15%" class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">NIDN</th>
                        <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Email</th>
                        <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Aksi</th>
                      </tr>
                    </thead>
                   <tbody>
                        @foreach($dosens as $dosen)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $dosen->nama }}</td>
                                <td>{{ $dosen->nidn }}</td>
                                <td>{{ $dosen->email }}</td>
                                <td align="center">
                                    <form action="{{ route('verifikasi_dosen_update', $dosen->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-primary"><span><i class="ri-verified-badge-line"></i></span> Verifikasi</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach

                        {{-- @foreach($dosen as $i => $isi)
                        <tr>
                            <td class="co-name text-center"> {{$i+1}}</td>
                            <td wid class="text-center"> {{$isi->nama}}</td>
                            <td class="text-center "> <img width="100px" src="{{ asset('/') }}gambar/dosen/{{$isi->foto}}" alt=""> </td>
                            <td class="text-center"> {{$isi->nama_fakultas}}</td>
                            <td class="text-center"> {{$isi->nama_jurusan}}</td>

                            <td align="center">


                            <a href="{{ route('admin_lihat_dosen',$isi->id)}}" ><i
                                class="fa fa-eye text-success px-1"></i> </a>

                            <a href="#" role="button" onclick="deletedosen('{{$isi->id}}')" class="ico-item"><i class="fa fa-trash text-danger px-1"></i></a>

                            </td>

                        </tr>
                        <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                        <script>
                        function deletedosen(id) {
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
                                url : 'deletedosen/'+id,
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
                        </script>
                        @endforeach --}}
                   </tbody>
                  </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    @if(session('berhasil'))
                Swal.fire({
                    title: 'Success!',
                    text: '{{ session('berhasil') }}',
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
        @endif
  </script>


@endsection
