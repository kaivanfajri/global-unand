@extends('template')

@section('title')
    UNAND Pengajuan
@endsection

@section('content')
@section('nav')
    <li class="breadcrumb-item text-sm text-white active" aria-current="page">Update UNAND Pengajuan</li>
    </ol>
    <h6 class="font-weight-bolder text-white mb-0">Update UNAND Pengajuan</h6>
@endsection

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-10">
                            <center>
                                <h6>Update UNAND Pengajuan</h6>
                            </center>
                        </div>

                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
                    <form action="{{ route('updatepengajuan', $pengajuan->pengajuan_id) }}" method="post"
                        enctype='multipart/form-data'>
                        @csrf
                        <div class=" px-3 pt-0 pb-2">
                            <label>Nomor Dokumen</label>
                            <input type="text" name="nomordokumen" id="nomordokumen"
                                value="{{ $pengajuan->nomordokumen }}" placeholder="Nomor Dokumen" class="form-control">
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Judul Kerjasama</label>
                            <input type="text" name="judulkerjasama" id="judulkerjasama"
                                value="{{ $pengajuan->judulkerjasama }}" placeholder="Judul Kerjasama"
                                class="form-control">
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" id="deskripsi" placeholder="Deskripsi" class="form-control">{{ $pengajuan->deskripsi }}</textarea>
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Tanggal Awal</label>
                            <input type="date" name="tglawal" id="tglawal" value="{{ $pengajuan->tglawal }}"
                                placeholder="Tanggal Awal" class="form-control">
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Tanggal Akhir</label>
                            <input type="date" name="tglberakhir" id="tglberakhir"
                                value="{{ $pengajuan->tglberakhir }}" placeholder="Tanggal Akhir" class="form-control">
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Instansi</label>
                            <input type="text" name="instansi" id="instansi" value="{{ $pengajuan->instansi }}"
                                placeholder="Instansi" class="form-control">
                        </div>
                        <div class="px-3 pt-0 pb-2">
                            <label>Dokumen</label>
                            <input type="file" name="dokumen" id="dokumen" value="{{ $pengajuan->dokumen }}"
                                placeholder="Dokumen" class="form-control">
                        </div>

                        <div class="px-3 pt-0 pb-2">
                            <label>Status</label>
                            <select type="text" name="status" id="status" placeholder="Status"
                                class="form-control">
                                @foreach ($status as $s)
                                    <option value="{{ $s->statuskerjasama_id }}"
                                        {{ $s->statuskerjasama_id == $pengajuan->status ? 'selected' : '' }}>
                                        {{ $s->status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="px-3 pt-0 pb-2">
                            <button class="btn btn-success waves-effect waves-light" type="submit">Update</button>
                            <a href="{{ route('pengajuan') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
