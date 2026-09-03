@extends('admin.layout.index')
@section('title','Berita')
@section('content')
<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center">
              <p class="mb-0">Data Berita</p>
              <a href="{{ route('newstambah') }}" class="btn btn-primary btn-sm ms-auto">Tambah</a>
            </div>
          </div>
          <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table align-items-center justify-content-center mb-0">
                    <thead>
                      <tr>
                        <th width="5px" class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" >#</th>
                        <th width="15%" class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Kategori</th>
                        <th width="15%" class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Tanggal</th>
                        <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Title</th>
                        <th width="10%" class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Dilihat</th>
                        <th width="20%"  class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Aksi</th>
                      </tr>
                    </thead>
                   <tbody>
                    @php
                        $no = 1;
                    @endphp
                    @foreach ( $news as $data )
                    <tr >
                        <td >{{ $no++ }}</td>
                        <td >{{ $data->nama_kategori }}</td>
                        <td>{{ date('d F Y', strtotime($data->tanggal)) }}</td>
                        <td >{{ $data->title }}</td>
                        <td align="center">{{ $data->dilihat }}
                        <td align="center">
                            <a href="{{ route('newsshow',$data->slug) }}" class="btn btn-link text-success text-gradient px-1 mb-0" ><i class="fa fa-eye me-2 "></i></a>
                            <a href="{{ route('newsedit',$data->id) }}" class="btn btn-link text-primary text-gradient px-1 mb-0" ><i class="fas fa-pencil-alt text-dark me-2"></i></a>
                            <a href="{{ route('newsdelete',$data->id) }}" onclick="return confirm('Yakin Menghapus Data?')" class="btn btn-link text-danger text-gradient px-1 mb-0" ><i class="far fa-trash-alt me-2"></i></a>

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
  <script>
    toast.success('sukses')
  </script>


@endsection
