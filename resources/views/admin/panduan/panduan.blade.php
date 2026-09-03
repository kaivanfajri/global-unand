@extends('admin.layout.index')
@section('title','Panduan')
@section('content')
<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center">
              <p class="mb-0">Data Panduan</p>
              <a href="{{ route('panduantambah') }}" class="btn btn-primary btn-sm ms-auto">Tambah</a>
            </div>
          </div>
          <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table align-items-center mb-0">
                    <thead>
                      <tr>
                        <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">#</th>
                        <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Title</th>
                        <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Dokumen</th>
                        <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Aksi</th>
                      </tr>
                    </thead>
                   <tbody>
                    @php
                        $no =1;
                    @endphp
                    @foreach ( $panduan as $data )
                    <tr>
                        <td align="center">{{ $no++ }}</td>
                        <td align="center">Panduan Website</td>
                        <td align="center"><i class="fas fa-file-pdf text-lg me-1"></i></td>

                        <td align="center">
                           <a href="{{ route('panduanshow',$data->panduan) }}" target="_blank" class="btn btn-link text-success text-gradient px-1 mb-0" ><i class="fa fa-eye me-2 "></i></a>
                           <a href="{{ route('panduanedit',$data->id) }}" class="btn btn-link text-primary text-gradient px-1 mb-0" ><i class="fas fa-pencil-alt text-dark me-2"></i></a>
                            <a href="{{ route('panduandelete',$data->id) }}" onclick="return confirm('Yakin Menghapus Data?')" class="btn btn-link text-danger text-gradient px-1 mb-0" ><i class="far fa-trash-alt me-2"></i></a>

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


@endsection
