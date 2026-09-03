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
                        @php
                            function renderTitle($code)
                            {
                                if (!$code) return '';

                                $code = explode('-', $code);

                                // Kode filter kota atau negara
                                if (count($code) > 2) {
                                    if ($code[0] == 'city') return "yang berada di ". ucwords(str_replace('_', ' ', $code[2])) . ", ". ucwords(str_replace('_', ' ', $code[3]));
                                    return "yang berada di ". ucwords(str_replace('_', ' ', $code[2]));
                                }

                                // Kode filter status
                                if (count($code) > 1) return ucwords(str_replace('_', ' ', $code[1]));

                                return ucwords(str_replace('_', ' ', $code[0]));
                            }
                        @endphp
                        <h1 class="page-title">Mahasiswa {{ renderTitle($filter ?? false) }}</h1>
                        <ol class="breadcrumb page-breadcrumb">
                            <li class="breadcrumb-item"><a href="#">University</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Mahasiswa</li>
                        </ol>
                    </div>
                </div>
                <div class="mt-3 d-flex justify-content-between">
                    <div>
                        <button class="btn btn-primary" data-toggle="modal" data-target="#importModal"><i
                                class="fa fa-download"></i> Import</button>
                        <button class="btn btn-secondary" data-toggle="modal" data-target="#exportModal"><i
                                class="fa fa-upload"></i> Export</button>
                    </div>
                    <div>
                        <button class="btn btn-info" onclick="download()"><i class="fa fa-upload"></i> Download All</button>
                        <script>
                            function download() {
                                if (confirm('Are you sure?')) {
                                    window.location.href = "{{ route('app.admin.mahasiswa.download') }}";
                                }
                            }
                        </script>
                    </div>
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
                                        <a href="{{ asset('template_import_mahasiswa.xlsx') }}">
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
                                    <div id="filter-container">

                                    </div>
                                    <div class="m-2">
                                        <button type="button" class="btn btn-primary" id="add-filter"><i
                                                class="fa fa-plus"></i> Add Filter</button>
                                    </div>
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
                        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" />
                        <div class="table-responsive">
                            <table id="mahasiswassp"
                                class="table table-hove table-striped table_custom border-style spacing5">
                                <thead>
                                    <tr>
                                        <th>NIM</th>
                                        <th class="w60"></th>
                                        <th>Nama Lengkap</th>
                                        <th>Program Studi</th>
                                        <th></th>
                                        <th>Tahun</th>
                                        <th></th>
                                        <th>Telepon</th>
                                        <th>Pekerjaan</th>
                                        <th></th>
                                        <th>Verifies</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
                    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
                    <script src="{{ asset('assets') }}/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
                    <script>
                        // Wait for all libraries to load before initializing DataTable
                        $(document).ready(function() {
                            new DataTable('#mahasiswassp', {
                                ajax: '/sub-alumni/?mahasiswa_list_ajax{!! isset($filter) ? '&hard_filter=' . $filter : '' !!}',
                                processing: true,
                                serverSide: true,
                                stateSave: true,
                                columnDefs: [{
                                    visible: false,
                                    targets: [4, 6, 9]
                                }]
                            });

                            $('#importModal, #exportModal').on('hidden.bs.modal', function () {
                                $('.modal-backdrop').remove();
                                $('body').removeClass('modal-open');
                                $('body').css({
                                    'padding-right': '',
                                    'overflow': ''
                                });
                            });

                            $(document).on('click', '[data-dismiss="modal"]', function() {
                                setTimeout(function() {
                                    $('.modal-backdrop').remove();
                                    $('body').removeClass('modal-open');
                                    $('body').css({
                                        'padding-right': '',
                                        'overflow': ''
                                    });
                                }, 300);
                            });
                        });
                    </script>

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
        });

        const filterContainer = $('#filter-container')

        @php
            $fakultas = DB::table('fakultas')->select('name')->orderBy('name')->get()->pluck('name');
        @endphp

        const fakultas = JSON.parse(`{!! json_encode($fakultas) !!}`)
        fakultas.unshift('__TANPA_FAKULTAS__')

        const inputField = {
            "tahun_masuk": `<input name="value[{uniqueId}]" type="number" class="form-control" min="1900" max="2099" step="1" value="{{ date('Y') - 4 }}">`,
            "fakultas": `<select name="value[{uniqueId}]" id="select-{uniqueId}" class="form-control" type="text" placeholder="Ketik Fakultas di sini"></select>`,
            "tahun_lulus": `<input name="value[{uniqueId}]" type="number" class="form-control" min="1900" max="2099" step="1" value="{{ date('Y') }}">`,
            "jabatan": `<input name="value[{uniqueId}]" class="form-control" type="text" placeholder="Ketik Jabatan di sini">`,
            "nama_perusahaan": `<input name="value[{uniqueId}]" class="form-control" type="text" placeholder="Ketik Instansi di sini">`,
        }

        $('#add-filter').click(function() {
            addFilter()
        })

        function addFilter() {
            const uniqueId = Math.random().toString(36).substr(2, 9);
            const html = `  <div class="d-flex">
                                <select name="filter[${uniqueId}]" class="form-control mb-1 w-25" id="filter-${uniqueId}">
                                    <option value="" disabled selected>-- Filter --</option>
                                    <option value="tahun_masuk">Tahun Masuk</option>
                                    <option value="tahun_lulus">Tahun Lulus</option>
                                    <option value="fakultas">Fakultas</option>
                                    <option value="jabatan">Jabatan</option>
                                    <option value="nama_perusahaan">Instansi</option>
                                </select>
                                <div id="value-${uniqueId}" class="w-75 flex-grow-1"></div>
                            </div>`;

            const filterComponent = filterContainer.append(html)

            $('#filter-' + uniqueId).change(function(item) {
                $('#value-' + uniqueId).html(inputField[item.target.value].replaceAll('{uniqueId}', uniqueId))

                if (item.target.value == 'fakultas') {
                    fakultas.forEach(item => {
                        const label = item === '__TANPA_FAKULTAS__' ? 'Alumni Tanpa Fakultas' : item;
                        $('#select-' + uniqueId).append(`<option value="${item}">${label}</option>`)
                    });
                }
            })
        }
    </script>
@endsection
