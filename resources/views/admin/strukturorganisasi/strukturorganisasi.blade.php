@extends('admin.layout.index')
@section('title','Struktur Organisasi')
@section('content')
<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center">
              <p class="mb-0">Data Struktur Organisasi</p>
              <a href="{{ route('strukturorganisasitambah') }}" class="btn btn-primary btn-sm ms-auto">Tambah</a>
            </div>
          </div>
          <div class="card-body">
            <div class="table-responsive">
                @if($so)
                <table id="example" class="table align-items-center mb-0">
                    <thead>
                        <tr>
                            <th width="5%" class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">#</th>
                            <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Foto</th>

                            <th width="20%" class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody">
                        <tr>
                            <td >1</td>
                            <td align="center">
                                @if(isset($so->image) && !empty($so->image))
                                    <img src="{{ url('thumbnail/' . $so->image) }}" alt="Image" style="width: 50%;">
                                @else
                                    <span class="text-gray-500">Data belum ada</span>
                                @endif
                            </td>
                            <td align="center"">
                                <a href="{{ route('strukturorganisasiedit',$so->id) }}" class="btn btn-link text-primary text-gradient px-1 mb-0" ><i class="fas fa-pencil-alt text-dark me-2"></i></a>
                            <a href="{{ route('strukturorganisasidelete',$so->id) }}" onclick="return confirm('Yakin Menghapus Data?')" class="btn btn-link text-danger text-gradient px-1 mb-0" ><i class="far fa-trash-alt me-2"></i></a>
                            </td>
                        </tr>
                    </tbody>
                </table>
                @else
                    <p class="text-center text-gray-500">Tidak ada data yang tersedia.</p>
                @endif

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>


@endsection
