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
                        <h1 class="page-title">Impersonate User</h1>
                        <ol class="breadcrumb page-breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Admin</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Impersonate</li>
                        </ol>
                    </div>
                    <div>
                        <a href="{{ route('app.admin.impersonate.logs') }}" class="btn btn-outline-primary">
                            <i class="fa fa-history"></i> Audit Log
                        </a>
                    </div>
                </div>

                {{-- Flash Messages --}}
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                @endif
                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                @endif

                {{-- Search Form --}}
                <div class="mt-3">
                    <form action="{{ route('app.admin.impersonate.index') }}" method="GET" class="form-inline">
                        <input type="text" name="search" class="form-control mr-2" 
                               placeholder="Cari username atau email..." value="{{ request('search') }}" style="width: 300px;">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-search"></i> Cari
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="section-body mt-4">
            <div class="container-fluid">
                <div class="tab-content">
                    <div class="tab-pane active" id="User-all">
                        <div class="table-responsive">
                            <table
                                class="table table-hover js-basic-example dataTable table-striped table_custom border-style spacing5">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Tipe</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($users as $user)
                                        <tr>
                                            <td class="w60">
                                                @if($user->admin && $user->admin->foto)
                                                    <img class="avatar" src="{{ asset('upload/' . $user->admin->foto) }}" alt="">
                                                @elseif($user->mahasiswa && $user->mahasiswa->foto)
                                                    <img class="avatar" src="{{ asset('upload/' . $user->mahasiswa->foto) }}" alt="">
                                                @else
                                                    <img class="avatar" src="https://ui-avatars.com/api/?name={{ urlencode($user->username) }}&background=random" alt="">
                                                @endif
                                            </td>
                                            <td>
                                                <span class="font-16">{{ $user->username }}</span>
                                                @if($user->admin)
                                                    <br><small class="text-muted">{{ $user->admin->nama_lengkap }}</small>
                                                @elseif($user->mahasiswa)
                                                    <br><small class="text-muted">{{ $user->mahasiswa->nama_lengkap }}</small>
                                                @endif
                                            </td>
                                            <td>{{ $user->email }}</td>
                                            <td>
                                                <span class="badge badge-{{ $user->roles == 'admin' ? 'primary' : 'success' }}">
                                                    {{ ucfirst($user->roles) }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($user->admin_id)
                                                    <span class="badge badge-info">Admin</span>
                                                @elseif($user->mahasiswa_id)
                                                    <span class="badge badge-secondary">Mahasiswa</span>
                                                @else
                                                    <span class="badge badge-dark">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-icon btn-sm btn-primary btn-impersonate" 
                                                        data-toggle="modal" 
                                                        data-target="#reasonModal" 
                                                        data-user-id="{{ $user->id }}" 
                                                        data-user-name="{{ $user->username }}"
                                                        title="Samar sebagai {{ $user->username }}">
                                                    <i class="fa fa-user-secret"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">
                                                <i class="fa fa-users fa-2x mb-2 d-block"></i>
                                                Tidak ada user yang tersedia untuk di-impersonate
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        {{-- Pagination --}}
                        <div class="d-flex justify-content-center mt-4">
                            {{ $users->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal: Enter Reason --}}
    <div class="modal fade" id="reasonModal" tabindex="-1" role="dialog" aria-labelledby="reasonModalLabel" aria-describedby="reasonModalDesc">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="reasonModalLabel"><i class="fa fa-user-secret"></i> Konfirmasi Penyamaran</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <form id="impersonateForm" method="POST" action="{{ route('app.admin.impersonate.start') }}">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="user_id" id="userId">
                        
                        <div class="alert alert-warning" id="reasonModalDesc" role="alert">
                            <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                            <strong>Perhatian!</strong>
                            <br>
                            Anda akan menyamar sebagai <strong id="userName"></strong>. 
                            Semua aksi yang dilakukan akan dicatat dalam audit log.
                        </div>
                        
                        <div class="form-group">
                            <label for="reason">Alasan Penyamaran (Opsional)</label>
                            <textarea class="form-control" id="reason" name="reason" rows="3" 
                                      placeholder="Misalnya: Debugging masalah login, user support, verifikasi tampilan, dsb."
                                      aria-describedby="reasonHelp"></textarea>
                            <small id="reasonHelp" class="text-muted">Alasan ini akan dicatat dalam audit log untuk keperluan compliance.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger" id="btnSubmitImpersonate">
                            <i class="fa fa-user-secret" aria-hidden="true"></i> 
                            <span class="btn-text">Lanjutkan Penyamaran</span>
                            <span class="btn-loading d-none">
                                <i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Memproses...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('assets') }}/bundles/dataTables.bundle.js"></script>
    <script>
        $(function() {
            'use strict';
            $('.js-basic-example').DataTable({
                "searching": false, // Disabled karena sudah ada form search custom
            });

            // Handle impersonate button click
            $('.btn-impersonate').on('click', function() {
                var userId = $(this).data('user-id');
                var userName = $(this).data('user-name');
                
                console.log('Button clicked, userId:', userId); // Debug
                $('#userId').val(userId);
                $('#userName').text(userName);
                $('#reason').val('');
                
                // Reset button state
                $('#btnSubmitImpersonate').prop('disabled', false);
                $('#btnSubmitImpersonate .btn-text').removeClass('d-none');
                $('#btnSubmitImpersonate .btn-loading').addClass('d-none');
            });

            // Handle form submit with loading state
            $('#impersonateForm').on('submit', function() {
                var $btn = $('#btnSubmitImpersonate');
                $btn.prop('disabled', true);
                $btn.find('.btn-text').addClass('d-none');
                $btn.find('.btn-loading').removeClass('d-none');
            });
        });
    </script>
@endsection

