

@extends('template')


@section('title')
UNAND - Dosen
@endsection

@section('content')

@section('nav')
<li class="breadcrumb-item text-sm text-white active" aria-current="page">Master Data Dosen</li>
</ol>
<h6 class="font-weight-bolder text-white mb-0">Lihat Dosen</h6>
@endsection

<div class="container-fluid py-4" style="">
  <div class="row">
    <div class="col-md-12">
      <div class="card ">
        <div class="card-header pb-0" style="text-align: center">

        </div>
        <div class="card-body">
            <div class="row pt-4 px-2 ">
                <div class="col-lg-3">
                    <img class="border-radius-md  mb-3" style="width: 200px; height: 200px; object-fit: cover; object-position: center 20%;"  src="{{asset('/')}}gambar/dosen/{{$dosen->foto  }}" alt="Foto Belum diupload">
                  </div>

              <div class="col  d-flex flex-column">
               <table style="font-size: 16px; color:black; font-size:17px">
                 <tr>
                   <td style="width:80px">Nama</td>
                   <td>:</td>
                   <td>{{ $dosen->nama }}</td>
                  </tr>
                 <tr>
                   <td style="width:80px">NIDN</td>
                   <td>:</td>
                   <td>{{ $dosen->nidn }}</td>
                  </tr>
                 <tr>
                   <td style="width:80px">Email</td>
                   <td>:</td>
                   <td>{{ $dosen->email }}</td>
                  </tr>
                 <tr>
                   <td style="width:80px">Fakultas</td>
                   <td>:</td>
                   <td>{{ $dosen->nama_fakultas }}</td>
                  </tr>
                 <tr>
                   <td style="width:80px">Jurusan</td>
                   <td>:</td>
                   <td>{{ $dosen->nama_jurusan }}</td>
                  </tr>
                </table>
              </div>
            </div>

            <div class="row px-2 text-justify mb-3" >
              <span style="font-size: 16px;"><span>{!! $dosen->paragraf1 !!}</span></span>
            </div>
            <div class="row px-2 text-justify mb-3" >
              <span style="font-size: 16px"><span>{!! $dosen->paragraf2 !!}</span></span>
            </div>
            <div class="row px-2 text-justify mb-3" >
              <span style="font-size: 16px"><span>{!! $dosen->paragraf3 !!}</span></span>
            </div>
            <div class="row px-2 text-justify mb-3" >
              <span style="font-size: 16px"><span>{!! $dosen->paragraf4 !!}</span></span>
            </div>

        </div>
      </div>
    </div>
  </div>

</div>


@endsection
