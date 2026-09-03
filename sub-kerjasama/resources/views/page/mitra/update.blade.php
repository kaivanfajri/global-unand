@extends('template')

@section('title')
    Mitra
@endsection

@section('content')
@section('nav')
    <li class="breadcrumb-item text-sm text-white active" aria-current="page">Update Mitra</li>
    </ol>
    <h6 class="font-weight-bolder text-white mb-0">Update Mitra</h6>
@endsection

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-10">
                            <center>
                                <h6>Update Mitra</h6>
                            </center>
                        </div>

                    </div>


                </div>
                <div class="card-body px-0 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
                    <form action="{{ route('editmitra', $mitra->id) }}" method="post" enctype='multipart/form-data'>
                        @csrf

                        <div class=" px-3 pt-0 pb-2">
                            <label>Nama</label>
                            <input type="text" name="nama" id="nama" value="{{ $mitra->nama }}"
                                placeholder="Nama" class="form-control">
                            @error('nama')
                            <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                                {{$message}}
                            </div>
                            @enderror
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Alamat</label>
                            <input type="text" name="alamat" id="alamat" value="{{ $mitra->alamat }}"
                                placeholder="Alamat" class="form-control">
                                @error('alamat')
                                <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                                    {{$message}}
                                </div>
                                @enderror
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Telp</label>
                            <input type="text" name="telp" id="telp" value="{{ $mitra->telp }}"
                                placeholder="Telp" class="form-control">
                                @error('telp')
                                <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                                    {{$message}}
                                </div>
                                @enderror
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Website</label>
                            <input type="text" name="website" id="website" value="{{ $mitra->website }}"
                                placeholder="Website" class="form-control">
                                @error('website')
                                <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                                    {{$message}}
                                </div>
                                @enderror
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Kriteria Mitra</label>
                            <select name="kriteriamitra_id" id="kriteriamitra_id" class="form-control">
                                @foreach ($kriteriamitra as $k)
                                    <option value="{{ $k->id }}"
                                        {{ $k->id == $mitra->kriteriamitra_id ? 'selected' : '' }}>
                                        {{ $k->klasifikasimitra }}</option>
                                    {{-- <option value="{{ $k->id }}">{{ $k->klasifikasimitra }}</option> --}}
                                @endforeach
                            </select>
                            @error('kriteriamitra_id')
                            <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                                {{$message}}
                            </div>
                            @enderror
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Negara</label>
                            <select name="negara_id" id="negara_id" class="form-control">
                                @foreach ($negara as $n)
                                    <option value="{{ $n->id }}"
                                        {{ $n->id == $mitra->negara_id ? 'selected' : '' }}>
                                        {{ $n->negara }}</option>
                                    {{-- <option value="{{ $n->id }}">{{ $n->negara }}</option> --}}
                                @endforeach
                            </select>
                            @error('negara_id')
                            <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                                {{$message}}
                            </div>
                            @enderror
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Email</label>
                            <input type="text" name="email" id="email" value="{{ $mitra->email }}"
                                placeholder="Email" class="form-control">
                                @error('email')
                                <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                                    {{$message}}
                                </div>
                                @enderror
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <div class="row">
                                <div class="col-md-9">
                                    <label>Logo</label>
                                    <div class="col-md-3">
                                        <img src="{{ asset('/') }}gambar/mitra/logo/{{ $mitra->logo }}" class="my-3" width="50%">
                                    </div>
                                    <input type="file" name="logo" placeholder="Logo" class="form-control">
                                    @error('logo')
                                    <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                                        {{$message}}
                                    </div>
                                    @enderror
                                    <div class=" px-4 pt-4 pb-2">
                                        <button class="btn btn-success waves-effect waves-light"
                                            type="submit">Update</button>
                                        <a href="{{ route('mitra') }}" class="btn btn-secondary">Cancel</a>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </form>

                </div>
            </div>
        </div>
    </div>


</div>
@endsection
