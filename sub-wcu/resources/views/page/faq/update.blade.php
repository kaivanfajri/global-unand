@extends('template')

@section('title')
Faq
@endsection

@section('content')

@section('nav')
<li class="breadcrumb-item text-sm text-white active" aria-current="page">Update Faq</li>
</ol>
<h6 class="font-weight-bolder text-white mb-0">Update Faq</h6>
@endsection

<div class="container-fluid py-4">
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header pb-0">
          <div class="row">
            <div class="col-10">
              <center><h6>Update Faq</h6></center>
          </div>

      </div>


  </div>
  <div class="card-body px-0 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
    <form action="{{ route('editfaq',$faq->faq_id)}}" method="post" enctype='multipart/form-data'>
            @csrf
            
            <div class=" px-3 pt-0 pb-2">
              <label>Pertanyaan</label>
              <input type="text" name="pertanyaan" id="pertanyaan" value="{{$faq->pertanyaan}}" placeholder="Pertanyaan" class="form-control">
            </div>

            <div class=" px-3 pt-0 pb-2">
              <label>Jawaban</label>
              <input type="text" name="jawaban" id="jawaban" placeholder="Jawaban" value="{{$faq->jawaban}}" class="form-control">
            </div>
            <div class=" px-3 pt-0 pb-2">
              <label>Language</label>
              <select  name="lang" id="lang" class="form-control">
                <option value="eng">English</option>
                <option value="id">Indonesia</option>
              </select>
            </div>
            <div class=" px-4 pt-4 pb-2">
              <button  class="btn btn-success waves-effect waves-light" type="submit" >Simpan</button>
              <a href="{{route('faq')}}" class="btn btn-secondary">Cancel</a>
            </div>

          </form>
 
</div>
</div>
</div>
</div>


</div>
<script type="text/javascript">
  
  function ubahtype(el){
    $('#url').attr('type', el.value)
  }
</script>


@endsection
@section('script')
<script>
  $('#summernote').summernote({
    height:200
  });
</script>
@endsection