@php

    $admin = \App\Models\Admin::where('id', auth()->user()->admin_id)->first();

@endphp
@extends('app.layout')
@section('head')
    <link rel="stylesheet" href="{{ asset('assets') }}/plugins/datatable/dataTables.bootstrap4.min.css">
    <link rel="stylesheet"
        href="{{ asset('assets') }}/plugins/datatable/fixedeader/dataTables.fixedcolumns.bootstrap4.min.css">
    <link rel="stylesheet"
        href="{{ asset('assets') }}/plugins/datatable/fixedeader/dataTables.fixedheader.bootstrap4.min.css">
    <link rel="stylesheet" href="{{ asset('assets/plugins/dropify/css/dropify.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/summernote/dist/summernote.css') }}" />
@endsection
@section('content')
    <div class="page">
        @include('app.components.topbar')
        <!-- Start Page title and tab -->
        <div class="section-body">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center ">
                    <div class="header-action">
                        <h1 class="page-title">Birthday Card</h1>
                        <ol class="breadcrumb page-breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Admin</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Birthday Card</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="section-body mt-4">
            <div class="container-fluid">
                <div class="tab-content">
                    <div class="tab-pane active" id="Student-add">
                        <div class="row clearfix">
                            {{-- Template Email Card --}}
                            <div class="col-md-12 col-sm-12">
                                <form class="card" action="{{ route('app.admin.birthday.send') }}" method="post"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="card-header">
                                        <h3 class="card-title">Template Email</h3>
                                        <div class="card-options">
                                            <a href="#" class="card-options-collapse" data-toggle="card-collapse"><i
                                                    class="fe fe-chevron-up"></i></a>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Aktif</label>
                                            <div class="col-md-9">
                                                <input type="checkbox" @error('enabled') is-invalid @enderror"
                                                    name="enabled" value="1"
                                                    {{ old('enabled', $template->enabled) ? 'checked' : '' }}>
                                                @error('enabled')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Judul</label>
                                            <div class="col-md-9">
                                                <input type="text"
                                                    class="form-control  @error('judul') is-invalid @enderror"
                                                    name="judul" value="{{ old('judul', $template->judul) }}">
                                                @error('judul')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Konten</label>
                                            <div class="col-md-9">
                                                <textarea class="summernote" name="konten">
                                                    {{ old('konten', $template->konten) }}
                                                </textarea>
                                                @error('konten')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                                <div class="mt-2">
                                                    <table width="100%">
                                                        <tr>
                                                            <th>Variabel</th>
                                                            <th>Keterangan</th>
                                                        </tr>
                                                        <tr>
                                                            <td>+nama_lengkap+</td>
                                                            <td>Nama lengkap dari penerima kartu ucapan</td>
                                                        </tr>
                                                        <tr>
                                                            <td>+umur+</td>
                                                            <td>Umur dari penerima kartu ucapan</td>
                                                        </tr>
                                                        <tr>
                                                            <td>+nim+</td>
                                                            <td>NIM dari penerima kartu ucapan</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Attachment</label>
                                            <div class="col-md-9">
                                                <input type="file" id="input-file-now-custom-1" class="dropify"
                                                    name="attachment" data-show-remove="false" data-height="230" />
                                                @error('attachment')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div> --}}
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label"> </label>
                                            <div class="col-md-9">
                                                <button type="submit" class="btn btn-primary">Simpan</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            {{-- Today Birthday Card --}}
                            <div class="col-md-12 col-sm-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Today Birthday
                                            <span class="badge badge-primary">{{ count($mahasiswas_birth_today) }}</span>
                                        </h3>
                                        <div class="card-options">
                                            <a href="#" class="card-options-collapse" data-toggle="card-collapse">
                                                <i class="fe fe-chevron-up"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                                        <div class="table-responsive">
                                            <table
                                                class="table table-hover table-vcenter table_custom text-nowrap spacing5 mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>Status</th>
                                                        <th>NIM</th>
                                                        <th>Nama Lengkap</th>
                                                        <th>Umur</th>
                                                        <th>Email</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($mahasiswas_birth_today->take(10) as $item)
                                                        <tr>
                                                            <td>
                                                                @if ($item->sended)
                                                                    <span class="badge badge-success">Terkirim</span>
                                                                @else
                                                                    @if ($template->enabled)
                                                                        <div class="spinner-border spinner-border-sm" role="status"></div>
                                                                    @else
                                                                        <span class="badge badge-danger">Belum Terkirim</span>
                                                                    @endif
                                                                @endif
                                                            </td>
                                                            <td>{{ $item->nim }}</td>
                                                            <td>{{ $item->nama_lengkap }}</td>
                                                            <td>{{ $item->umur }} tahun</td>
                                                            <td>{{ $item->email }}</td>
                                                        </tr>
                                                    @endforeach
                                                    @if(count($mahasiswas_birth_today) > 10)
                                                        <tr>
                                                            <td colspan="5" class="text-center text-muted">
                                                                <i class="fe fe-more-horizontal"></i>
                                                                Menampilkan 10 dari {{ count($mahasiswas_birth_today) }} alumni
                                                            </td>
                                                        </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- Mailchimp Integration Card --}}
                            <div class="col-md-12 col-sm-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Mailchimp Integration (Fully Automated)</h3>
                                        <div class="card-options">
                                            <a href="#" class="card-options-collapse" data-toggle="card-collapse">
                                                <i class="fe fe-chevron-up"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        @if (app()->environment('local'))
                                            <div class="alert alert-info">
                                                <i class="fe fe-info"></i>
                                                <strong>LOCAL ENVIRONMENT</strong> - Terhubung ke audience Mailchimp untuk pengembangan
                                            </div>
                                        @endif

                                        {{-- Toggle & Status --}}
                                        <div class="row mb-4">
                                            <div class="col-md-6">
                                                <h5>Status Integration</h5>
                                                <form action="{{ route('app.admin.birthday.mailchimp.toggle') }}" method="post" id="mailchimp-toggle-form">
                                                    @csrf
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="enabled" value="1" class="custom-switch-input"
                                                            id="mailchimp-toggle"
                                                            onchange="document.getElementById('mailchimp-toggle-form').submit()">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description" id="toggle-label">Loading...</span>
                                                    </label>
                                                </form>
                                            </div>
                                            <div class="col-md-6 text-right">
                                                <span class="badge badge-secondary" id="status-badge">Loading...</span>
                                            </div>
                                        </div>

                                        {{-- Stats Dashboard --}}
                                        <div class="row mb-4">
                                            <div class="col-md-6">
                                                <div class="card bg-light">
                                                    <div class="card-body">
                                                        <h6 class="text-muted">Last Sync</h6>
                                                        <h3 id="sync-count" class="mb-0">-</h3>
                                                        <small id="sync-time" class="text-muted">Never</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="card bg-light">
                                                    <div class="card-body">
                                                        <h6 class="text-muted">Last Campaign</h6>
                                                        <h3 id="send-count" class="mb-0">-</h3>
                                                        <small id="send-time" class="text-muted">Never</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Manual Controls --}}
                                        <div class="row mb-4">
                                            <div class="col-md-12">
                                                <h5>Manual Controls</h5>
                                                <button onclick="manualSync()" class="btn btn-primary" id="sync-btn">
                                                    <i class="fe fe-refresh-cw"></i> Manual Sync Now
                                                </button>
                                                <button onclick="manualSend()" class="btn btn-success" id="send-btn">
                                                    <i class="fe fe-send"></i> Manual Send Now
                                                </button>
                                            </div>
                                        </div>

                                        {{-- Recent Activity Log --}}
                                        <div class="row">
                                            <div class="col-md-12">
                                                <h5>Recent Activity <span class="badge badge-secondary" id="log-auto-refresh">Auto-refresh: 30s</span></h5>
                                                <div class="table-responsive" style="max-height: 250px; overflow-y: auto;">
                                                    <table class="table table-sm table-hover mb-0" id="activity-log-table">
                                                        <thead>
                                                            <tr>
                                                                <th>Time</th>
                                                                <th>Type</th>
                                                                <th>Details</th>
                                                                <th>Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="activity-log-body">
                                                            <tr>
                                                                <td colspan="4" class="text-center">Loading...</td>
                                                            </tr>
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
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('assets') }}/bundles/dataTables.bundle.js"></script>
    <script src="{{ asset('assets/plugins/dropify/js/dropify.min.js') }}"></script>
    <script src="{{ asset('assets/bundles/summernote.bundle.js') }}"></script>
    <script>
        $(function() {
            'use strict';
            $('.dropify').dropify();
            $('.js-basic-example').DataTable();

            function sendFile(file) {
                let data = new FormData();
                data.append("file", file);
                data.append("_token", "{{ csrf_token() }}");
                $.ajax({
                    data: data,
                    type: "POST",
                    url: "{{ route('app.admin.emailblasting.image_upload') }}",
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function(res) {
                        const {
                            url
                        } = res
                        $('.summernote').summernote("insertImage", url);
                    }
                });
            }

            $('.summernote').summernote({
                height: 200,
                focus: true,
                onpaste: function() {
                    alert('You have pasted something to the editor');
                },
                callbacks: {
                    onImageUpload: function(files) {
                        sendFile(files[0]);
                    },
                }

            });

            // Mailchimp Integration JavaScript
            let autoRefreshTimer;

            // Load Mailchimp stats on page load
            loadMailchimpStats();

            // Auto-refresh every 30 seconds
            autoRefreshTimer = setInterval(loadMailchimpStats, 30000);

            // Load stats and logs
            function loadMailchimpStats() {
                $.ajax({
                    url: "{{ route('app.admin.birthday.mailchimp.stats') }}",
                    type: "GET",
                    success: function(response) {
                        if (response.success) {
                            updateUI(response.config, response.logs);
                        }
                    },
                    error: function() {
                        console.error('Failed to load Mailchimp stats');
                    }
                });
            }

            // Update UI with stats
            function updateUI(config, logs) {
                // Update toggle
                $('#mailchimp-toggle').prop('checked', config.enabled);
                $('#toggle-label').text(config.enabled ? 'Enabled (Automated)' : 'Disabled');
                $('#status-badge').removeClass().addClass('badge').addClass(config.enabled ? 'badge-success' : 'badge-secondary');
                $('#status-badge').text(config.enabled ? 'ACTIVE' : 'INACTIVE');

                // Update sync stats
                if (config.last_sync_at) {
                    $('#sync-count').text(config.last_sync_count + ' contacts');
                    $('#sync-time').text(new Date(config.last_sync_at).toLocaleString());
                } else {
                    $('#sync-count').text('-');
                    $('#sync-time').text('Never');
                }

                // Update send stats
                if (config.last_send_at) {
                    $('#send-count').text(config.last_send_count + ' emails');
                    $('#send-time').text(new Date(config.last_send_at).toLocaleString());
                } else {
                    $('#send-count').text('-');
                    $('#send-time').text('Never');
                }

                // Update activity log
                updateActivityLog(logs);
            }

            // Update activity log table
            function updateActivityLog(logs) {
                const tbody = $('#activity-log-body');
                tbody.empty();

                if (logs.length === 0) {
                    tbody.append('<tr><td colspan="4" class="text-center text-muted">No activity yet</td></tr>');
                    return;
                }

                logs.forEach(log => {
                    const time = new Date(log.created_at).toLocaleString();
                    const type = log.type === 'sync' ? '<span class="badge badge-info">SYNC</span>' : '<span class="badge badge-success">SEND</span>';

                    let details = '';
                    if (log.type === 'sync') {
                        details = `${log.synced_count || 0} synced`;
                        if (log.error_count > 0) {
                            details += `, ${log.error_count} errors`;
                        }
                    } else {
                        details = `${log.recipient_count || 0} recipients`;
                        if (log.campaign_id) {
                            details += ` (ID: ${log.campaign_id.substring(0, 8)}...)`;
                        }
                    }

                    const status = log.error_message ?
                        '<span class="badge badge-danger">ERROR</span>' :
                        '<span class="badge badge-success">OK</span>';

                    const row = `<tr>
                        <td>${time}</td>
                        <td>${type}</td>
                        <td>${details}</td>
                        <td>${status}</td>
                    </tr>`;

                    tbody.append(row);
                });
            }

            // Manual sync function
            window.manualSync = function() {
                if (!confirm('Are you sure you want to sync birthday alumni to Mailchimp now?')) {
                    return;
                }

                const btn = $('#sync-btn');
                btn.prop('disabled', true).html('<i class="fe fe-loader"></i> Syncing...');

                $.ajax({
                    url: "{{ route('app.admin.birthday.mailchimp.sync') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        if (response.success) {
                            alert('Sync completed successfully!');
                            loadMailchimpStats(); // Refresh stats
                        } else {
                            alert('Sync failed: ' + response.message);
                        }
                    },
                    error: function(xhr) {
                        alert('Sync failed: ' + (xhr.responseJSON?.message || 'Unknown error'));
                    },
                    complete: function() {
                        btn.prop('disabled', false).html('<i class="fe fe-refresh-cw"></i> Manual Sync Now');
                    }
                });
            };

            // Manual send function
            window.manualSend = function() {
                if (!confirm('Are you sure you want to send birthday campaign via Mailchimp now?')) {
                    return;
                }

                const btn = $('#send-btn');
                btn.prop('disabled', true).html('<i class="fe fe-loader"></i> Sending...');

                $.ajax({
                    url: "{{ route('app.admin.birthday.mailchimp.send') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        if (response.success) {
                            alert('Campaign sent successfully!');
                            loadMailchimpStats(); // Refresh stats
                        } else {
                            alert('Send failed: ' + response.message);
                        }
                    },
                    error: function(xhr) {
                        alert('Send failed: ' + (xhr.responseJSON?.message || 'Unknown error'));
                    },
                    complete: function() {
                        btn.prop('disabled', false).html('<i class="fe fe-send"></i> Manual Send Now');
                    }
                });
            };
        });
    </script>
@endsection
