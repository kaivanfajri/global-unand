@extends('admin.layout.index')
@section('title','Kerjasama')
@section('content')
<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center">
              <p class="mb-0">Data Kerjasama</p>
              <a href="{{ route('kerjasamatambah') }}" class="btn btn-primary btn-sm ms-auto">Tambah</a>
            </div>
          </div>
          <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table align-items-center mb-0">
                    <thead>
                      <tr>
                        <th width="5%" class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">#</th>
                        <th  class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Judul</th>
                        <th width="15%" class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Tanggal</th>
                        <th width="15%" class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Dilihat</th>
                        <th width="20%"  class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Aksi</th>
                      </tr>
                    </thead>
                   <tbody>
                    @php
                        $no = 1;
                    @endphp
                    @foreach ( $kerjasama as $data )
                    <tr>
                        <td align="center">{{ $no++ }}</td>
                        <td align="center">{{ $data->judul }}</td>
                        <td>{{ date('d F Y', strtotime($data->tanggal)) }}</td>
                        <td align="center">{{ $data->dilihat }}
                        <td align="center">
                            <a href="{{ route('kerjasamashow',$data->id) }}" class="btn btn-link text-success text-gradient px-1 mb-0" ><i class="fa fa-eye me-2 "></i></a>
                            <a href="{{ route('kerjasamaedit',$data->id) }}" class="btn btn-link text-primary text-gradient px-1 mb-0" ><i class="fas fa-pencil-alt text-dark me-2"></i></a>
                            <a href="{{ route('kerjasamadelete',$data->id) }}" onclick="return confirm('Yakin Menghapus Data?')" class="btn btn-link text-danger text-gradient px-1 mb-0" ><i class="far fa-trash-alt me-2"></i></a>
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
