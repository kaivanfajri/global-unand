@extends('app.layout')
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
                        <h1 class="page-title">Mahasiswa</h1>
                        <ol class="breadcrumb page-breadcrumb">
                            <li class="breadcrumb-item"><a href="#">University</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Mahasiswa</li>
                        </ol>
                    </div>
                </div>
                <div class="mt-3">
                    <button class="btn btn-primary" data-toggle="modal" data-target="#importModal"><i
                            class="fa fa-download"></i> Import</button>
                    <button class="btn btn-secondary" data-toggle="modal" data-target="#exportModal"><i
                            class="fa fa-upload"></i> Export</button>
                </div>
                <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <form action="{{ route('app.admin.mahasiswa.import') }}" method="post"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="importModalLabel">Import</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        Download Format
                                        <a href="">
                                            <i class="fa fa-file-excel-o"></i> Excel
                                        </a>
                                    </div>
                                    <div class="form-group mb-3">
                                        <input type="file" class="form-control" name="excel_file"
                                            accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Import</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <form class="modal-content" action="{{ route('app.admin.mahasiswa.export') }}" method="get">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exportModalLabel">Export</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span></button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group mb-3">
                                    <label>Type</label>
                                    <select name="type" class="form-control">
                                        <option value="excel">Excel</option>
                                        <option value="print">Print</option>
                                    </select>
                                </div>
                                <div class="form-group mb-3">
                                    <label>Filter</label>
                                    <select name="filter" class="form-control mb-1" id="filter">
                                        <option value="" disabled selected>-- Filter --</option>
                                        <option value="tahun_masuk">Tahun Masuk</option>
                                        <option value="fakultas">Fakultas</option>
                                        <option value="tahun_lulus">Tahun Lulus</option>
                                        <option value="jabatan">Jabatan</option>
                                        <option value="instansi">Instansi</option>
                                    </select>
                                    <div id="value"></div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Export</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="section-body mt-4">
            <div class="container-fluid">
                <div class="tab-content">
                    <div class="tab-pane active" id="Student-all">
                        {{-- <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-2 col-md-4 col-sm-6">
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Roll No.">
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6">
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Name">
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6">
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Department">
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6">
                                        <div class="input-group">
                                            <input data-provide="datepicker" data-date-autoclose="true" class="form-control"
                                                placeholder="Admission Date">
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6">
                                        <a href="javascript:void(0);" class="btn btn-sm btn-primary btn-block"
                                            title="">Search</a>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                        <div class="table-responsive">
                            <table
                                class="table table-hover js-basic-example dataTable table-striped table_custom border-style spacing5">
                                <thead>
                                    <tr>
                                        <th>NIM</th>
                                        <th></th>
                                        <th>Nama Lengkap</th>
                                        <th>Program Studi</th>
                                        <th>Tahun</th>
                                        <th>Telepon</th>
                                        <th>Pekerjaan</th>
                                        <th>Verifies</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($mahasiswa as $item)
                                        <tr>
                                            <td>{{ $item->nim }}</td>
                                            <td class="w60">
                                                <img class="avatar"
                                                    src="{{ $item->foto ? asset('upload/' . $item->foto) : 'https://ui-avatars.com/api/?name=' . urlencode($item->nama_lengkap) . '&background=random' }}"
                                                    alt="">
                                            </td>
                                            <td><span class="font-16">
                                                    {{ $item->nama_lengkap }}
                                                </span></td>
                                            <td>{{ $item->program_studi }} ({{ $item->fakultas }})</td>
                                            <td>{{ $item->tahun_masuk }} - {{ $item->tahun_lulus }}</td>
                                            <td>{{ $item->telp }}</td>
                                            <td><b>{{ $item->pekerjaan }}</b> <br>
                                                <div style="font-size: 12px;line-height: 1;">{{ $item->nama_perusahaan }}
                                                </div>
                                            </td>
                                            <td>
                                                @if ($item->verified)
                                                    <span class="badge badge-success">Verified</span>
                                                @else
                                                    <span class="badge badge-danger">Unverified</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('app.admin.mahasiswa.detail', $item->id) }}"
                                                    class="btn btn-icon btn-sm" title="View"><i
                                                        class="fa fa-eye"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- <div class="tab-pane" id="Student-add">
                        <div class="row clearfix">
                            <div class="col-lg-8 col-md-12 col-sm-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Basic Information</h3>
                                        <div class="card-options ">
                                            <a href="#" class="card-options-collapse" data-toggle="card-collapse"><i
                                                    class="fe fe-chevron-up"></i></a>
                                            <a href="#" class="card-options-remove" data-toggle="card-remove"><i
                                                    class="fe fe-x"></i></a>
                                        </div>
                                    </div>
                                    <form class="card-body">
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">First Name <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-md-9">
                                                <input type="text" class="form-control" placeholder="Enter First name">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Last Name <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-md-9">
                                                <input type="text" class="form-control" placeholder="Enter Last name">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Roll No <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-md-9">
                                                <input type="text" class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Email</label>
                                            <div class="col-md-9">
                                                <input type="text" class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Registration Date <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-md-9">
                                                <input data-provide="datepicker" data-date-autoclose="true"
                                                    class="form-control" placeholder="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Class <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-md-9">
                                                <select class="form-control input-height" name="department">
                                                    <option value="">Select...</option>
                                                    <option value="Category 1">Computer</option>
                                                    <option value="Category 2">Mechanical</option>
                                                    <option value="Category 3">Mathematics</option>
                                                    <option value="Category 3">Commerce</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Gender <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-md-9">
                                                <select class="form-control input-height" name="gender">
                                                    <option value="">Select...</option>
                                                    <option value="Category 1">Male</option>
                                                    <option value="Category 2">Female</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Mobile No. <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-md-9">
                                                <input type="text" class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Parents Name <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-md-9">
                                                <input type="text" class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Parents Mobile No. <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-md-9">
                                                <input type="text" class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Date Of Birth <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-md-9">
                                                <input type="text" class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Address <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-md-9">
                                                <input type="text" class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Profile Picture</label>
                                            <div class="col-md-9">
                                                <input type="file" class="dropify">
                                                <small id="fileHelp" class="form-text text-muted">This is some
                                                    placeholder block-level help text for the above input. It's a bit
                                                    lighter and easily wraps to a new line.</small>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-12 col-sm-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Account Information</h3>
                                        <div class="card-options ">
                                            <a href="#" class="card-options-collapse"
                                                data-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                                            <a href="#" class="card-options-remove" data-toggle="card-remove"><i
                                                    class="fe fe-x"></i></a>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row clearfix">
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label>User Name</label>
                                                    <input type="text" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label>Password</label>
                                                    <input type="text" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label>Confirm Password</label>
                                                    <input type="text" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <button type="submit" class="btn btn-primary">Submit</button>
                                                <button type="submit" class="btn btn-outline-secondary">Cancel</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Account Information</h3>
                                        <div class="card-options ">
                                            <a href="#" class="card-options-collapse"
                                                data-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                                            <a href="#" class="card-options-remove" data-toggle="card-remove"><i
                                                    class="fe fe-x"></i></a>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label>Facebook</label>
                                            <input type="text" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Twitter</label>
                                            <input type="text" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>LinkedIN</label>
                                            <input type="text" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Behance</label>
                                            <input type="text" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>dribbble</label>
                                            <input type="text" class="form-control">
                                        </div>
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                        <button type="submit" class="btn btn-outline-secondary">Cancel</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('assets') }}/bundles/dataTables.bundle.js"></script>
    <script>
        $(function() {
            'use strict';
            $('.js-basic-example').DataTable();

            // CATATAN: Let Bootstrap handle modals natively
            // $('[data-toggle="modal"]').on('click', function(e) {
            //     e.preventDefault();
            //     var target = $(this).attr('data-target');
            //     $(target).modal('show');
            // });
            // $('[data-dismiss="modal"]').on('click', function() {
            //     $(this).closest('.modal').modal('hide');
            // });
        });

        const inputField = {
            "tahun_masuk": `<input name="value" type="number" class="form-control" min="1900" max="2099" step="1" value="{{ date('Y') }}">`,
            "fakultas": `<select name="value" class="form-control">
                            <option value="" disabled selected>-- Fakultas --</option>
                            @foreach (\App\Models\Mahasiswa::select('fakultas', DB::raw('count(id)'))->groupBy('fakultas')->get() as $item)
                                <option value="{{ $item->fakultas }}">{{ $item->fakultas }}</option>
                            @endforeach
                        </select>`,
            "tahun_lulus": `<input name="value" type="number" class="form-control" min="1900" max="2099" step="1" value="{{ date('Y') }}">`,
            "jabatan": `<select name="value" class="form-control">
                            <option value="" disabled selected>-- Jabatan --</option>
                            @foreach (\App\Models\Mahasiswa::select('jabatan', DB::raw('count(id)'))->groupBy('jabatan')->get() as $item)
                                <option value="{{ $item->jabatan }}">{{ $item->jabatan }}</option>
                            @endforeach
                        </select>`,
            "instansi": `<select name="value" class="form-control">
                            <option value="" disabled selected>-- Instansi --</option>
                            @foreach (\App\Models\Mahasiswa::select('nama_perusahaan', DB::raw('count(id)'))->groupBy('nama_perusahaan')->get() as $item)
                                <option value="{{ $item->nama_perusahaan }}">{{ $item->nama_perusahaan }}</option>
                            @endforeach
                        </select>`,
        }

        $('#filter').change(function(item) {
            $('#value').html(inputField[item.target.value])
        })
    </script>
@endsection
