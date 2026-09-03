@extends('template')

@section('title')
Enhanced Gold Profile 
@endsection

@section('content')

@section('nav')
<li class="breadcrumb-item text-sm text-white active" aria-current="page">Update Enhanced Gold Profile </li>
</ol>
<h6 class="font-weight-bolder text-white mb-0">Update Enhanced Gold Profile </h6>
@endsection

<div class="container-fluid py-4">
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header pb-0">
          <div class="row">
            <div class="col-10">
              <center><h6>Update Enhanced Gold Profile </h6></center>
          </div>

      </div>


  </div>
  <div class="card-body px-0 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
    <form action="{{ route('editegp',$egp->gold_profile_id)}}" method="post" enctype='multipart/form-data'>
            @csrf
            
            
            <div class=" px-3 pt-0 pb-2">
              <label>Description Text</label>
              <textarea name="description" class="form-control" id="summernote1" cols="30" rows="20">{{$egp->description}}</textarea>
            </div>
            <div class=" px-3 pt-0 pb-2">
              <label>Contact Detail</label>
              <textarea name="contact_detail" class="form-control" id="summernote2" cols="30" rows="20">{{$egp->contact_detail}}</textarea>
            </div>
            <div class=" px-3 pt-0 pb-2">
              <label>Social Media</label>
              <textarea name="social_media" class="form-control" id="summernote3" cols="30" rows="20">{{$egp->social_media}}</textarea>
            </div>
            <div class=" px-3 pt-0 pb-2">
              <label>Gallery</label>
              <input type="file" name="gallery"  placeholder="Gallery" class="form-control">  
              <br> 
              <div class="row">
                  @foreach($gallery as $i => $isi)
                <div class="col-md-4">
                    <img src="{{asset('/')}}gambar/egp/{{$isi->file}}" width="100%">
                     <a href="#" role="button" onclick="deletegallery('{{$isi->gallery_id}}')" class="icon-item btn btn-danger d-block w-100">Hapus</a>
                    <br>
                </div>
                  @endforeach
              </div>               
            </div>
            <div class=" px-4 pt-4 pb-2">
              <button  class="btn btn-success waves-effect waves-light" type="submit" >Update</button>
              <a href="{{route('egp',$egp->gold_profile_id)}}" class="btn btn-secondary">Cancel</a>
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
    height:200
  });
  $('#summernote1').summernote({
    height:200
  });
  $('#summernote2').summernote({
    height:200
  });
  $('#summernote3').summernote({
    height:200
  });
</script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
              <script>
                function deletegallery(id) {
                  Swal.fire({
                    title: 'Yakin Akan Dihapus?',
                    text: " ",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Delete'
                  }).then((result) => {
                    if (result.isConfirmed) {
                      $.ajax({
                        url : '{{ route("deletegallery") }}/'+id,
                        type:'post',
                        data: {"_token": "{{ csrf_token() }}"},
                        dataType:'JSON',
                        success:function(res)
                        {
                          window.location.reload()
                        }
                      })
                      
                    }
                  })
                }

              </script>
@endsection