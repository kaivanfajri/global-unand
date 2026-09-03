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
                        <h1 class="page-title">Audit Log - Riwayat Penyamaran</h1>
                        <ol class="breadcrumb page-breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Admin</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('app.admin.impersonate.index') }}">Impersonate</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Logs</li>
                        </ol>
                    </div>
                    <div>
                        <a href="{{ route('app.admin.impersonate.index') }}" class="btn btn-outline-primary">
                            <i class="fa fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>

                {{-- Filter Form --}}
                <div class="card mt-3">
                    <div class="card-body">
                        <form action="{{ route('app.admin.impersonate.logs') }}" method="GET" class="form-inline">
                            <div class="form-group mr-3">
                                <label class="mr-2">Admin:</label>
                                <select name="admin_id" class="form-control select2" style="width: 150px;">
                                    <option value="">Semua</option>
                                    @foreach($admins as $admin)
                                        <option value="{{ $admin->id }}" {{ request('admin_id') == $admin->id ? 'selected' : '' }}>
                                            {{ $admin->username }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group mr-3">
                                <label class="mr-2">Dari:</label>
                                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                            </div>
                            <div class="form-group mr-3">
                                <label class="mr-2">Sampai:</label>
                                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-filter"></i> Filter
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="section-body mt-4">
            <div class="container-fluid">
                <div class="tab-content">
                    <div class="tab-pane active" id="Logs-all">
                        <div class="table-responsive">
                            <table
                                class="table table-hover js-basic-example dataTable table-striped table_custom border-style spacing5">
                                <thead>
                                    <tr>
                                        <th>Waktu</th>
                                        <th>Admin</th>
                                        <th>User (Disamar)</th>
                                        <th>Durasi</th>
                                        <th>IP Address</th>
                                        <th>Alasan</th>
                                        <th>Status</th>
                                        <th>Detail</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($logs as $log)
                                        <tr>
                                            <td>
                                                {{ $log->started_at ? $log->started_at->format('d M Y') : '-' }}
                                                <br>
                                                <small class="text-muted">{{ $log->started_at ? $log->started_at->format('H:i:s') : '' }}</small>
                                            </td>
                                            <td>
                                                <strong>{{ $log->admin->username ?? 'Unknown' }}</strong>
                                                @if($log->admin && $log->admin->admin)
                                                    <br><small class="text-muted">{{ $log->admin->admin->nama_lengkap ?? '' }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                {{ $log->impersonatedUser->username ?? 'Unknown' }}
                                                @if($log->impersonatedUser)
                                                    <br>
                                                    <small class="text-muted">
                                                        @if($log->impersonatedUser->admin)
                                                            {{ $log->impersonatedUser->admin->nama_lengkap ?? '' }}
                                                        @elseif($log->impersonatedUser->mahasiswa)
                                                            {{ $log->impersonatedUser->mahasiswa->nama_lengkap ?? '' }}
                                                        @endif
                                                    </small>
                                                @endif
                                            </td>
                                            <td>
                                                @if($log->duration_minutes)
                                                    {{ $log->duration_minutes }} menit
                                                @elseif($log->action == 'started' && !$log->ended_at)
                                                    <span class="badge badge-warning">Aktif</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <code>{{ $log->ip_address ?? '-' }}</code>
                                            </td>
                                            <td>
                                                @if($log->reason)
                                                    {{ Str::limit($log->reason, 30) }}
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($log->result === 'success' && $log->action === 'ended')
                                                    <span class="badge badge-success">Selesai</span>
                                                @elseif($log->result === 'success' && $log->action === 'started')
                                                    <span class="badge badge-info">Aktif</span>
                                                @elseif($log->result === 'timeout')
                                                    <span class="badge badge-warning">Timeout</span>
                                                @elseif($log->action === 'error')
                                                    <span class="badge badge-danger">Error</span>
                                                @else
                                                    <span class="badge badge-secondary">{{ $log->result }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <button class="btn btn-icon btn-sm btn-info" 
                                                        data-toggle="modal" 
                                                        data-target="#detailModal{{ $log->id }}"
                                                        title="Lihat Detail">
                                                    <i class="fa fa-eye"></i>
                                                </button>
                                            </td>
                                        </tr>

                                        {{-- Detail Modal --}}
                                        <div class="modal fade" id="detailModal{{ $log->id }}" tabindex="-1" role="dialog">
                                            <div class="modal-dialog modal-lg" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title"><i class="fa fa-info-circle"></i> Detail Penyamaran</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <p><strong>Admin:</strong> {{ $log->admin->username ?? 'Unknown' }}</p>
                                                                <p><strong>User Disamar:</strong> {{ $log->impersonatedUser->username ?? 'Unknown' }}</p>
                                                                <p><strong>Durasi:</strong> {{ $log->duration_minutes ?? '-' }} menit</p>
                                                                <p><strong>Log ID:</strong> <code>#{{ $log->id }}</code></p>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <p><strong>IP Address:</strong> <code>{{ $log->ip_address ?? '-' }}</code></p>
                                                                <p><strong>Action:</strong> <span class="badge badge-info">{{ $log->action }}</span></p>
                                                                <p><strong>Result:</strong> <span class="badge badge-{{ $log->result == 'success' ? 'success' : 'danger' }}">{{ $log->result }}</span></p>
                                                                <p><strong>Waktu Mulai:</strong> {{ $log->started_at ? $log->started_at->format('d M Y H:i:s') : '-' }}</p>
                                                                <p><strong>Waktu Selesai:</strong> {{ $log->ended_at ? $log->ended_at->format('d M Y H:i:s') : '-' }}</p>
                                                            </div>
                                                        </div>
                                                        
                                                        @if($log->reason)
                                                        <hr>
                                                        <p><strong>Alasan:</strong></p>
                                                        <p class="pl-3">{{ $log->reason }}</p>
                                                        @endif

                                                        @if($log->error_message)
                                                        <hr>
                                                        <p><strong>Error Message:</strong></p>
                                                        <p class="text-danger pl-3">{{ $log->error_message }}</p>
                                                        @endif

                                                        <hr>
                                                        <p><strong>User Agent:</strong></p>
                                                        <small class="text-muted pl-3">{{ $log->user_agent ?? '-' }}</small>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted py-4">
                                                <i class="fa fa-history fa-2x mb-2 d-block"></i>
                                                Tidak ada log impersonate
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        {{-- Pagination --}}
                        <div class="d-flex justify-content-center mt-4">
                            {{ $logs->links() }}
                        </div>
                    </div>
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
            $('.js-basic-example').DataTable({
                "searching": false,
            });
        });
    </script>
@endsection
