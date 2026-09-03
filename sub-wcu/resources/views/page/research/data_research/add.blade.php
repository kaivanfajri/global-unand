@extends('template')

@section('title')
    UNAND Research & Result
@endsection

@section('content')
@section('nav')
    <li class="breadcrumb-item text-sm text-white active" aria-current="page">Add Research & Result</li>
    </ol>
    <h6 class="font-weight-bolder text-white mb-0">Add Research & Result</h6>
@endsection

<div class="container-fluid pt-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-10">
                            <center>
                                <h6>Add Research & Result</h6>
                            </center>
                        </div>

                    </div>


                </div>
                <div class="card-body px-0 pt-5 pb-2" style="min-height: calc(100vh - 250px)">
                    <form action="{{ route('simpanresearch') }}" method="post" enctype='multipart/form-data'>
                        @csrf

                        <div class="px-3 pt-0 pb-2">
                            <label for="author">Pilih Peneliti</label>
                            <select class="form-select" aria-label="Default select example" name="author" id="author">
                                <option value="" selected disabled>Pilih Peneliti</option>
                                @foreach ($dosen as $data)
                                    <option value="{{ $data->nama }}">{{ $data->nama }}</option>
                                @endforeach
                            </select>
                            @error('author')
                                <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>


                        <div class=" px-3 pt-0 pb-2">
                            <label>Tanggal</label>
                            <input class="form-control @error('tanggal') is-invalid @enderror" name="tanggal"
                                type="datetime-local">
                            @error('tanggal')
                                <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Judul</label>
                            <input type="text" name="title" id="title" placeholder="Judul"
                                class="form-control">
                            @error('title')
                                <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Pilih Kategori</label>
                            <select class="form-select" aria-label="Default select example" name="id_kategori"
                                id="id_kategori">
                                <option value="" selected disabled>Pilih Kategori</option>
                                @foreach ($kategori as $data)
                                    <option value="{{ $data->id }}">{{ $data->nama_kategori }}</option>
                                @endforeach
                            </select>
                            @error('id_kategori')
                                <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class=" px-3 pt-0 pb-2" id="tags_field">
                            <div class="form-group">
                                <label for="example-text-input" class="form-control-label ">Tags</label>
                                <select class="form-control select2" name="tags[]" multiple="multiple" id="tags_select">
                                </select>
                                @error('tags')
                                <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                                    {{ $message }}
                                </div>
                            @enderror
                            </div>
                            <script>
                                document.addEventListener('DOMContentLoaded', async function() {
                                    let html = ``

                                    const res = await fetch('/api/berita_tags.php');

                                    const {data} = await res.json();

                                    data.forEach(tag => {
                                        html += `<option value="${tag}">${tag}</option>`
                                    })

                                    $('#tags_select').html(html);
                                })
                            </script>
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Gambar</label>
                            <input type="file" name="gambar" id="gambar" placeholder="Gambar"
                                class="form-control">
                            @error('gambar')
                                <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Content</label>
                            <textarea name="content" class="form-control" id="summernote" cols="30" rows="30"></textarea>
                            @error('content')
                                <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class=" px-4 pt-4 pb-2">
                            <button class="btn btn-success waves-effect waves-light" type="submit">Simpan</button>
                            <a href="{{ route('admin_research') }}" class="btn btn-secondary">Cancel</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>


</div>
@endsection

@section('script')
<script>
    $('#summernote').summernote({
        height: 200
    });

    $(document).ready(function() {
        $('#author').select2({
            placeholder: "Pilih Peneliti",
            allowClear: true
        });
    });
</script>


@endsection
