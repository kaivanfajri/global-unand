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
                        <h1 class="page-title">Admin</h1>
                        <ol class="breadcrumb page-breadcrumb">
                            <li class="breadcrumb-item"><a href="#">University</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Admin</li>
                        </ol>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('app.admin.admin.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i>
                        Tambah</a>
                </div>
            </div>
        </div>
        <div class="section-body mt-4">
            <div class="container-fluid">
                <div class="tab-content">
                    <div class="tab-pane active" id="Student-all">
                        <div class="table-responsive">
                            <table
                                class="table table-hover js-basic-example dataTable table-striped table_custom border-style spacing5">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>Nama Lengkap</th>
                                        <th>Telepon</th>
                                        <th>Email</th>
                                        <th>Fakultas</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($admin as $item)
                                        <tr>
                                            <td class="w60">
                                                <img class="avatar"
                                                    src="{{ $item->foto ? asset('upload/' . $item->foto) : 'https://ui-avatars.com/api/?name=' . urlencode($item->nama_lengkap) . '&background=random' }}"
                                                    alt="">
                                            </td>
                                            <td><span class="font-16">
                                                    {{ $item->nama_lengkap }}
                                                </span></td>
                                            <td>{{ $item->telp }}</td>
                                            <td>
                                                {{ $item->email }}
                                            </td>
                                            <td>
                                                {{ $item->fakultas }}
                                            </td>
                                            <td>
                                                <a href="{{ route('app.admin.admin.show', $item->id) }}"
                                                    class="btn btn-icon btn-sm" title="View"><i class="fa fa-eye"></i></a>
                                                @if(auth()->user()->is_superadmin && $item->user && !$item->user->is_superadmin && $item->user->id != auth()->id())
                                                    <button type="button" class="btn btn-icon btn-sm btn-primary btn-impersonate" 
                                                            data-toggle="modal" 
                                                            data-target="#impersonateModal"
                                                            data-user-id="{{ $item->user->id }}"
                                                            data-user-name="{{ $item->user->username }}"
                                                            data-admin-name="{{ $item->nama_lengkap }}"
                                                            title="Samar sebagai {{ $item->user->username ?? $item->nama_lengkap }}">
                                                        <i class="fa fa-user-secret"></i>
                                                    </button>
                                                @endif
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

    {{-- Modal: Impersonate Reason --}}
    @if(auth()->user()->is_superadmin)
    <div class="modal fade" id="impersonateModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa fa-user-secret"></i> Konfirmasi Penyamaran</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <form id="impersonateForm" method="POST" action="{{ route('app.admin.impersonate.start') }}">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="user_id" id="impersonateUserId">
                        
                        <div class="alert alert-warning">
                            <i class="fa fa-exclamation-triangle"></i>
                            <strong>Perhatian!</strong>
                            <br>
                            Anda akan menyamar sebagai <strong id="impersonateUserName"></strong> 
                            (<span id="impersonateAdminName"></span>). 
                            Semua aksi yang dilakukan akan dicatat dalam audit log.
                        </div>
                        
                        <div class="form-group">
                            <label for="impersonateReason">Alasan Penyamaran (Opsional)</label>
                            <textarea class="form-control" id="impersonateReason" name="reason" rows="3" 
                                      placeholder="Misalnya: Debugging masalah, user support, verifikasi tampilan, dsb."></textarea>
                            <small class="text-muted">Alasan ini akan dicatat dalam audit log.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fa fa-user-secret"></i> Lanjutkan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
@endsection
@section('script')
    <script src="{{ asset('assets') }}/bundles/dataTables.bundle.js"></script>
    <script>
        $(function() {
            'use strict';
            $('.js-basic-example').DataTable();

            // Handle impersonate button click
            $('.btn-impersonate').on('click', function() {
                var userId = $(this).data('user-id');
                var userName = $(this).data('user-name');
                var adminName = $(this).data('admin-name');
                
                console.log('Button clicked, userId:', userId); // Debug
                $('#impersonateUserId').val(userId);
                $('#impersonateUserName').text(userName);
                $('#impersonateAdminName').text(adminName);
                $('#impersonateReason').val('');
            });
        });
    </script>
@endsection
