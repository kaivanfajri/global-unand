@extends('template')

@section('title')
    Setting
@endsection

@section('content')
@section('nav')
    <li class="breadcrumb-item text-sm text-white active" aria-current="page">Update Setting</li>
    </ol>
    <h6 class="font-weight-bolder text-white mb-0">Update Setting</h6>
@endsection

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-10">
                            <center>
                                <h6>Update Setting</h6>
                            </center>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
                    <form action="{{ route('editsetting', $setting->setting_id) }}" method="post"
                        enctype='multipart/form-data'>
                        @csrf
                        <div class=" px-3 pt-0 pb-2">
                            <label>Logo</label><br>
                            <img src="{{ asset('images/'. $setting->logo) }}" width="10%" class="mb-2" alt="logo">
                            <input type="file" name="logo" id="logo" value="{{$setting->logo}}"  class="form-control">
                          </div>
                          <div class=" px-3 pt-0 pb-2">
                              <label>Logo (Opsional)</label><br>
                              <img src="{{ asset('images/'. $setting->logo2) }}" width="15%" class="mb-2" alt="logo">
                              <input type="file" name="logo2" id="logo2" value="{{$setting->logo2}}"  class="form-control">
                          </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Alamat</label>
                            <input type="text" name="alamat" id="alamat" value="{{ $setting->alamat }}"
                                class="form-control">
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Map</label>
                            <input type="text" name="map" id="map" value="{{ $setting->map }}"
                                class="form-control">
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Phone</label>
                            <input type="text" name="phone" id="phone" value="{{ $setting->phone }}"
                                class="form-control">
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Email</label>
                            <input type="text" name="email" id="email" value="{{ $setting->email }}"
                                class="form-control">
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Intagram</label>
                            <input type="text" name="intagram" id="intagram" value="{{ $setting->intagram }}"
                                class="form-control">
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Facebook</label>
                            <input type="text" name="facebook" id="facebook" value="{{ $setting->facebook }}"
                                class="form-control">
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Whatsapp <span style="color: red">*Awali dengan 62 (contoh :
                                    628123456)</span></label>
                            <input type="text" name="whatsapp" id="whatsapp" value="{{ $setting->whatsapp }}"
                                class="form-control">
                        </div>
                        <div class=" px-3 pt-0 pb-2">
                            <label>Youtube</label>
                            <input type="text" name="youtube" id="youtube" value="{{ $setting->youtube }}"
                                class="form-control">
                        </div>
                        <div class=" px-4 pt-4 pb-2">
                            <button class="btn btn-success waves-effect waves-light" type="submit">Update</button>
                            <a href="{{ route('setting', $setting->setting_id) }}" class="btn btn-secondary">Cancel</a>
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
</script>
@endsection
