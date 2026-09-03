@extends('app.layout')
{{-- 
    ADMIN - Donation Management (Legacy: "Wakaf")
    Display: "Donasi" | Internal: wakaf structure
    See AppController.php for detailed legacy documentation
--}}
@section('head')
    <link rel="stylesheet" href="{{ asset('assets') }}/plugins/datatable/dataTables.bootstrap4.min.css">
    <link rel="stylesheet"
        href="{{ asset('assets') }}/plugins/datatable/fixedeader/dataTables.fixedcolumns.bootstrap4.min.css">
    <link rel="stylesheet"
        href="{{ asset('assets') }}/plugins/datatable/fixedeader/dataTables.fixedheader.bootstrap4.min.css">
     
        @endsection
@section('content')
    <div class="page">
        @include('app.components.topbar')
        <!-- Start Page title and tab -->
        <div class="section-body">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center ">
                    <div class="header-action">
                        <h1 class="page-title">Manajemen Donasi</h1>
                        <ol class="breadcrumb page-breadcrumb">
                            <li class="breadcrumb-item"><a href="#">University</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Donasi</li>
                        </ol>
                    </div>
                </div>
               
                <div class="mt-3">
                    <a href="{{ route('app.tambahwakaf') }}" class="btn btn-primary"><i class="fa fa-plus"></i>
                        Tambah Donasi</a>
                </div>
            </div>
        </div>
        <div class="section-body mt-4">
            <div class="container-fluid">
                <div class="tab-content">
                    <div class="tab-pane active" id="Library-all">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table
                                        class="table table-hover js-basic-example dataTable table-striped table_custom border-style spacing5">
                                        <thead>
                                            <tr class="text-center">
                                                <th>#</th>
                                                <th>Foto</th>
                                                <th>Nama Alumni</th>
                                                <th>Instansi</th>
                                                <th>Nominal</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                            // Temukan wakaf dengan nominal terbesar
                                            $topWakaf = $wakafs->first();
                                        @endphp
                                        @foreach ($wakafs as $index => $wakaf)
                                        <tr class="text-center" style="{{ $wakaf->id === $topWakaf->id ? 'background-color: #50C878; font-size: 1.2em; font-weight: semibold; color: black;' : '' }}">
                                            <td>{{ $index + 1 }}</td>
                                            <td><img src="{{ asset('upload/wakaf_fotos/' . $wakaf->foto) }}" alt="Foto Wakaf" style="width: 50px; height: 50px;"></td>

                                            <td>{{ $wakaf->nama }}</td>
                                            <td>{{ $wakaf->instansi }}</td>
                                            <td>{{ number_format($wakaf->nominal_wakaf, 2, ',', '.') }}</td>
                                             <td class="flex ">
                                                <a href="{{ route('app.wakaf.edit', $wakaf->id)  }}" class="bg-primary text-dark p-2 rounded" >Edit</a>
                                                <form action="{{ route('app.wakaf.destroy', $wakaf->id) }}" method="post" style="display: inline;">
                                                    @csrf
                                                    
                                                    <button type="submit" style="background-color: rgb(211, 26, 26); color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer;">
                                                        Hapus
                                                    </button>
                                                </form>
                                                
                                            </td>
                                            <td></td>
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
        </div>
      
    </div>
@endsection
@section('script')
    
@endsection
