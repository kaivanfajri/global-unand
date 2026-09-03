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
                        <h1 class="page-title">Email Blasting</h1>
                        <ol class="breadcrumb page-breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Admin</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Email Blasting</li>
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
                            @if ($mailchimpConfigured)
                            <div class="col-md-12 col-sm-12">
                                <div class="card">
                                    <div class="card-body d-flex justify-content-between align-items-center">
                                        <div>
                                            <i class="fa fa-cloud text-info mr-2"></i>
                                            <strong>Mailchimp</strong> — Sinkronisasi data alumni ke Mailchimp Audience
                                        </div>
                                        <form action="{{ route('app.admin.emailblasting.mailchimp.sync') }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-info btn-sm">
                                                <i class="fa fa-sync"></i> Sync ke Mailchimp
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endif
                            <div class="col-md-12 col-sm-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Pengiriman Email</h3>
                                        <div class="card-options ">
                                            <a href="#" class="card-options-collapse" data-toggle="card-collapse"><i
                                                    class="fe fe-chevron-up"></i></a>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table
                                                class="table table-hover table-vcenter table_custom text-nowrap spacing5 mb-0">
                                                <tbody id="queueParrentEl">
                                                    @foreach ($queue as $item)
                                                        <tr>
                                                            <td class="width45">
                                                                <div class="spinner-border spinner-border-sm"
                                                                    role="status"></div>
                                                            </td>
                                                            <td>
                                                                <span class="folder-name">{{ $item->total }} email
                                                                    remain</span>
                                                            </td>
                                                            <td>
                                                                <b>{{ $item->email_pengirim }}</b>: {{ $item->judul }}
                                                            </td>
                                                            <td class="width100 text-center">
                                                                <a class="text-danger"
                                                                    href="{{ route('app.admin.emailblasting.delete') }}/{{ $item->unique_id }}"><i
                                                                        class="fa fa-trash"></i></a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12">
                                <form class="card" action="{{ route('app.admin.emailblasting.send') }}" method="post"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="card-header">
                                        <h3 class="card-title">Email Baru</h3>
                                        <div class="card-options">
                                            <a href="#" class="card-options-collapse" data-toggle="card-collapse"><i
                                                    class="fe fe-chevron-up"></i></a>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Pengirim</label>
                                            <div class="col-md-9">
                                                <input type="text"
                                                    class="form-control  @error('pengirim') is-invalid @enderror"
                                                    name="pengirim"
                                                    value="{{ $admin->nama_lengkap }} ({{ $admin->email }})" disabled>
                                                @error('pengirim')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Tujuan</label>
                                            <div class="col-md-9">
                                                @php
                                                    $isSuperuser = auth()->user()->is_superadmin;
                                                @endphp
                                                <select class="form-control" name="tujuan">
                                                    @if ($isSuperuser)
                                                        <option value="all">
                                                            [{{ \App\Models\Mahasiswa::where('email', 'not like', '%@example.com')->count() }}
                                                            orang]
                                                            Semua mahasiswa</option>
                                                        <option value="notverified">
                                                            [{{ \App\Models\Mahasiswa::where('email', 'not like', '%@example.com')->where('verified', 0)->count() }}
                                                            orang]
                                                            Mahasiswa Belum Terverifikasi</option>
                                                        <option value="verified">
                                                            [{{ \App\Models\Mahasiswa::where('email', 'not like', '%@example.com')->where('verified', 1)->count() }}
                                                            orang]
                                                            Mahasiswa Terverifikasi</option>
                                                    @endif
                                                    @foreach (\App\Models\Fakultas::get() as $item)
                                                        @continue(!$isSuperuser && $admin->fakultas != $item->name)
                                                        <option value="fakultas_{{ $item->name }}">
                                                            [{{ \App\Models\Mahasiswa::where('email', 'not like', '%@example.com')->where('fakultas', $item->name)->count() }}
                                                            orang]
                                                            Fakultas {{ $item->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('tujuan')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Judul</label>
                                            <div class="col-md-9">
                                                <input type="text"
                                                    class="form-control  @error('judul') is-invalid @enderror"
                                                    name="judul" value="{{ old('judul') }}">
                                                @error('judul')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label">Konten</label>
                                            <div class="col-md-9">
                                                <textarea class="summernote" name="konten">
                                                    {{ old('konten') }}
                                                </textarea>
                                                @error('konten')
                                                    <sup class="text-danger">{{ $message }}</sup>
                                                @enderror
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
                                            <label class="col-md-3 col-form-label"> </label>
                                            <div class="col-md-9">
                                                <button type="submit" class="btn btn-primary mr-2"
                                                    formaction="{{ route('app.admin.emailblasting.send') }}">
                                                    <i class="fa fa-envelope"></i> Kirim via Server
                                                </button>
                                                @if ($mailchimpConfigured)
                                                <button type="submit" class="btn btn-info"
                                                    formaction="{{ route('app.admin.emailblasting.mailchimp.send') }}">
                                                    <i class="fa fa-paper-plane"></i> Kirim via Mailchimp
                                                </button>
                                                @endif
                                                <button type="button" class="btn btn-warning ml-2" id="btnTestEmail" onclick="prompTestEmail()">
                                                    <i class="fa fa-flask"></i> Test Email
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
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
                        const { url } = res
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
        });
    </script>
    <script>
        const el = $('#queueParrentEl')

        setInterval(() => {
            $.get("{{ route('app.app.emailblasting.queue') }}", function(result) {
                el.html("")

                for (let i = 0; i < result.data.length; i++) {
                    const item = result.data[i];
                    el.append(`

                        <tr>
                            <td class="width45">
                                <div class="spinner-border spinner-border-sm"
                                    role="status"></div>
                            </td>
                            <td>
                                <div class="folder-name">${item.total} email
                                    remain</div>
                                <div class="folder-name">${item.estimate}</div>
                            </td>
                            <td>
                                <b>${item.email_pengirim}</b>: ${item.judul}
                            </td>
                            <td class="width100 text-center">
                                <a class="text-danger" href="{{ route('app.admin.emailblasting.delete') }}/${item.unique_id}"><i
                                        class="fa fa-trash"></i></a>
                            </td>
                        </tr>

                    `)
                }
            })
        }, 5000)
    </script>
    <script>
        function prompTestEmail() {
            try {
                var judul = $('input[name="judul"]').val();
                
                // Ambil konten dari Summernote vs Textarea biasa
                var konten = '';
                try {
                    if (typeof $.fn.summernote !== 'undefined' && $('.summernote').length > 0) {
                        konten = $('.summernote').summernote('code');
                    } else {
                        konten = $('textarea[name="konten"]').val();
                    }
                } catch (e) {
                    konten = $('textarea[name="konten"]').val();
                }

                if (!judul || !konten || konten === '<p><br></p>' || konten.trim() === '') {
                    Swal.fire('Info', 'Mohon isi Judul dan Konten email terlebih dahulu sebelum melakukan test.', 'warning');
                    return;
                }

                Swal.fire({
                    title: 'Kirim Test Email',
                    text: 'Masukkan alamat email tujuan test:',
                    input: 'email',
                    inputPlaceholder: 'email@example.com',
                    showCancelButton: true,
                    confirmButtonText: 'Kirim',
                    showLoaderOnConfirm: true,
                    preConfirm: (email) => {
                        return $.ajax({
                            url: "{{ route('app.admin.emailblasting.mailchimp.test') }}",
                            type: "POST",
                            data: {
                                _token: "{{ csrf_token() }}",
                                email_test: email,
                                judul: judul,
                                konten: konten
                            },
                            dataType: 'json'
                        })
                        .then(response => {
                            if (!response.success) {
                                throw new Error(response.message || 'Gagal mengirim email');
                            }
                            return response;
                        })
                        .catch(error => {
                            Swal.showValidationMessage(
                                `Gagal: ${error.responseJSON ? error.responseJSON.message : (error.message || 'Unknown error')}`
                            )
                        })
                    },
                    allowOutsideClick: () => !Swal.isLoading()
                }).then((result) => {
                    if (result.isConfirmed && result.value) {
                        setTimeout(() => {
                            Swal.fire({
                                title: 'Berhasil Terkirim!',
                                text: result.value.message,
                                icon: 'success'
                            });
                        }, 150);
                    }
                });
            } catch (err) {
                alert('Terjadi kesalahan pada script: ' + err.message);
            }
        }
    </script>
@endsection
