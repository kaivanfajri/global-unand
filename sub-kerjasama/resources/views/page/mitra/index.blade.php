@extends('template')

@section('title')
    Mitra
@endsection

@section('content')
@section('nav')
    <li class="breadcrumb-item text-sm text-white active" aria-current="page">Master Mitra</li>
    </ol>
    <h6 class="font-weight-bolder text-white mb-0">Master Mitra</h6>
@endsection
<div class="container-fluid pt-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-6">
                            <h6>Master Mitra</h6>
                        </div>
                        <div class="col-6 d-flex justify-content-end gap-2">
                            {{-- <a href="{{ route('addmitra') }}" class="btn btn-success">Add</a> --}}
                            <a href="{{ route('sync_mitra') }}" class="btn btn-success">Sync to Sikerma</a>
                            <a href="{{ route('analytics_mitra') }}" class="btn btn-success">Re-Update Map</a>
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
                                        Nama</th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Alamat</th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Telp</th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Website</th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Kriteria Mitra</th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Negara</th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Email</th>
                                    <th
                                        class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Thumbnail</th>
                                    <th
                                        class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($mitra as $i => $isi)
                                    <tr>
                                        <td class="co-name"> {{ $i + 1 }}</td>
                                        <td>{{ $isi->nama }}</td>
                                        <td>{{ $isi->alamat }}</td>
                                        <td>{{ $isi->telp }}</td>
                                        <td>{{ $isi->website }}</td>
                                        <td>{{ $isi->klasifikasimitra }}</td>
                                        <td>{{ $isi->negara }}</td>
                                        <td>{{ $isi->email }}</td>
                                        <td align="center">
                                            @if ($isi->logo != '-')
                                                <img src="{{ asset('/') }}gambar/mitra/logo/{{ $isi->logo }}"
                                                    width="20%">
                                            @else
                                                <p>-</p>
                                            @endif
                                        </td>
                                        <td align="center">
                                            <a target="_blank" href="{{ route('updatemitra', $isi->id) }}"><i
                                                    class="fa fa-edit"></i> </a>

                                            <a href="#" role="button"
                                                onclick="deletemitra('{{ $isi->id }}')" class="ico-item"><i
                                                    class="fa fa-trash"></i></a>

                                        </td>

                                    </tr>
                                    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                                    <script>
                                        function deletemitra(id) {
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
                                                        url: 'deletemitra/' + id,
                                                        type: 'post',
                                                        data: {
                                                            "_token": "{{ csrf_token() }}"
                                                        },
                                                        dataType: 'JSON',
                                                        success: function(res) {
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
