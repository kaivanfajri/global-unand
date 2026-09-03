

@extends('dosen.layout.template')

@section('title')
Dosen - Dashboard
@endsection

@section('content')

@section('nav')
<li class="breadcrumb-item text-sm text-white active" aria-current="page">Dashboard</li>
</ol>
<h6 class="font-weight-bolder text-white mb-0">Dashboard</h6>
@endsection

<div class="container-fluid py-4" style="">
  <div class="row">
    <div class="col-md-12">
      <div class="card ">
        <div class="card-header pb-0" style="text-align: center">
          <div class="d-flex align-items-left">
            <p class="mb-0 fw-bold fs-5">Welcome,<span class="text-success" style="text-transform: uppercase"> {{ strtoupper(Auth::guard('dosenapp')->user()->nama ?? "tidak ada data") }}</span></p>
          </div>
        </div>
        <div class="card-body">
            <div class="row pt-4 px-2 ">
                <div class="col-lg-3">
                    <img class="border-radius-md  mb-3" style="width: 200px; height: 200px; object-fit: cover; object-position: center 20%;"  src="{{asset('/')}}gambar/dosen/{{Auth::guard('dosenapp')->user()->foto  }}" alt="Foto Belum diupload">
                  </div>

              <div class="col  d-flex flex-column">
               <table style="font-size: 16px; color:black; font-size:17px">
                 <tr>
                   <td style="width:80px">Nama</td>
                   <td>:</td>
                   <td>{{Auth::guard('dosenapp')->user()->nama ?? "Nama tidak ada"}}</td>
                  </tr>
                 <tr>
                   <td style="width:80px">NIDN</td>
                   <td>:</td>
                   <td>{{Auth::guard('dosenapp')->user()->nidn ?? "NIDN tidak ada"}}</td>
                  </tr>
                 <tr>
                   <td style="width:80px">Email</td>
                   <td>:</td>
                   <td>{{Auth::guard('dosenapp')->user()->email ?? "Email tidak ada"}}</td>
                  </tr>
                 <tr>
                   <td style="width:80px">Fakultas</td>
                   <td>:</td>
                   <td>{{ $fakultas->nama_fakultas }}</td>
                  </tr>
                 <tr>
                   <td style="width:80px">Jurusan</td>
                   <td>:</td>
                   <td>{{ $jurusan->nama_jurusan }}</td>
                  </tr>
                </table>
              </div>
            </div>

            <div class="row px-2 text-justify mb-3" >
              <span style="font-size: 16px;"><span>{!!auth::guard('dosenapp')->user()->paragraf1!!}</span></span>
            </div>
            <div class="row px-2 text-justify mb-3" >
              <span style="font-size: 16px"><span>{!!auth::guard('dosenapp')->user()->paragraf2!!}</span></span>
            </div>
            <div class="row px-2 text-justify mb-3" >
              <span style="font-size: 16px"><span>{!!auth::guard('dosenapp')->user()->paragraf3!!}</span></span>
            </div>
            <div class="row px-2 text-justify mb-3" >
              <span style="font-size: 16px"><span>{!!auth::guard('dosenapp')->user()->paragraf4!!}</span></span>
            </div>

        </div>
      </div>
    </div>
  </div>

</div>

<script>
     @if(session('login'))
                Swal.fire({
                    title: 'Selamat!',
                    text: '{{ session('login') }}',
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
        @endif

</script>

@endsection
