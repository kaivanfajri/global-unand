@extends('template')

@section('title')
    Pengajuan
@endsection

@section('content')
@section('nav')
    <li class="breadcrumb-item text-sm text-white active" aria-current="page">Master Pengajuan</li>
    </ol>
    <h6 class="font-weight-bolder text-white mb-0">Master Pengajuan</h6>
@endsection
<div class="container-fluid pt-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-10">
                            <h6>Master Pengajuan</h6>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
                    <div class="table-responsive p-3">
                        <table class=" example table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">No
                                    </th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Nomor Dokumen</th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Judul Kerjasama</th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Deskripsi</th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Tanggal Awal</th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Tanggal Berakhir</th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Instansi</th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Dokumen</th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Status</th>
                                    <th
                                        class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pengajuan as $i => $isi)
                                    <tr>
                                        <td class="co-name"> {{ $i + 1 }}</td>
                                        <td>{{ $isi->nomordokumen }}</td>
                                        <td>{{ $isi->judulkerjasama }}</td>
                                        <td>{{ $isi->deskripsi }}</td>
                                        <td>{{ $isi->tglawal }}</td>
                                        <td>{{ $isi->tglberakhir }}</td>
                                        <td>{{ $isi->instansi }}</td>
                                        <td>{{ $isi->dokumen }}</td>
                                        <td>{{ $isi->status }}</td>
                                        <td align="center">
                                            <a href="{{ route('downloadpengajuan', $isi->pengajuan_id) }}"
                                                role="button" class="ico-item"><i class="fa fa-download"></i></a>
                                            <a target="_blank"
                                                href="{{ route('editpengajuan', $isi->pengajuan_id) }}"><i
                                                    class="fa fa-edit"></i> </a>
                                            <a href="#" role="button" onclick="deletepengajuan('{{$isi->pengajuan_id}}')" class="ico-item"><i class="fa fa-trash"></i></a>
                                        </td>
                                    </tr>
                                    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                                    <script>
                                    function deletepengajuan(id) {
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
                                            url : 'deletepengajuan/'+id,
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
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


</div>
@endsection
