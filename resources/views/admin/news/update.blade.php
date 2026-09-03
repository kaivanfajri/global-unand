@extends('admin.layout.index')
@section('title', 'Berita')
@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header pb-0">
                        <div class="d-flex align-items-center">
                            <p class="mb-0">Edit Berita</p>

                        </div>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('newsupdate', $news->id) }}" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label ">Tanggal</label>
                                        <input class="form-control @error('tanggal') is-invalid @enderror" name="tanggal"
                                            type="datetime-local" value="{{ $news->tanggal }}">
                                        <div class="invalid-feedback">
                                            @error('tanggal')
                                                {{ $message }}
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Tumbail</label>
                                        <input class="form-control " name="thumbnail" type="file" value="">
                                        <div class="invalid-feedback">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label ">Title Berita</label>
                                        <input class="form-control" name="title" type="text" placeholder="Title Berita"
                                            value="{{ $news->title }}">
                                        @error('title')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label ">Kategori Berita</label>
                                        <select class="form-select" aria-label="Default select example" name="id_kategori" id="id_kategori">
                                            @foreach ($kategori as $data)
                                                <option value="{{ $data->id }}"
                                                    {{ $data->id == $news->id_kategori ? 'selected' : '' }}>
                                                    {{ $data->nama_kategori }}</option>
                                            @endforeach
                                        </select>
                                        @error('title')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <script>
                                        let category = JSON.parse('{!! json_encode($kategori) !!}');

                                        $('#id_kategori').on('change', function() {
                                            let value = this.value;
                                            category.forEach(category => {
                                                if (category.id == value) {
                                                    value = category.nama_kategori;
                                                }
                                            })

                                            let field = $('#tags_field');

                                            if (value == 'SDGs') {
                                                // Show tags field
                                                field.show();
                                            } else {
                                                // Hide and empty tags field
                                                field.hide();
                                            }
                                        })
                                    </script>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label ">Link Vidio</label>
                                        <input class="form-control" name="link" type="text"
                                            value="{{ $news->link }}" placeholder="Link Vidio">
                                    </div>
                                </div>
                                <div class="col-md-6" id="tags_field">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label ">Tags</label>
                                        <select class="form-control" name="tags[]" multiple="multiple"
                                            id="tags_select"></select>
                                    </div>
                                    <script>
                                        $(document).ready(async function() {
                                            $('#tags_select').select2();

                                            let value = $('#id_kategori').val();
                                            category.forEach(category => {
                                                if (category.id == value) {
                                                    value = category.nama_kategori;
                                                }
                                            })

                                            if(value != 'SDGs') {
                                                $('#tags_field').hide();
                                            }

                                            const selected_tags = JSON.parse('{!! $news->tags !!}');

                                            let html = ``

                                            const res = await fetch('/api/berita_tags.php');

                                            const {
                                                data
                                            } = await res.json();

                                            data.forEach(tag => {
                                                html += `<option value="${tag}" ${selected_tags.includes(tag) ? 'selected' : ''}>${tag}</option>`
                                            })

                                            $('#tags_select').append(html);
                                        });
                                    </script>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Konten Berita</label>
                                        <textarea id="summernote" class="form-control summernote @error('kontent') is-invalid @enderror" name="kontent"
                                            id="" cols="30" rows="5" placeholder="Konten Berita"> {{ $news->kontent }}</textarea>
                                        <div class="invalid-feedback">
                                            @error('kontent')
                                                {{ $message }}
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('news') }}" class="btn btn-dark btn-sm ms-auto ">Kembali</a>
                            <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
