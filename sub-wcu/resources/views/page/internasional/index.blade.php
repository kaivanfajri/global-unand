@extends('template')

@section('title')
International Student
@endsection

@section('content')

@section('nav')
<li class="breadcrumb-item text-sm text-white active" aria-current="page">Master International Student</li>
</ol>
<h6 class="font-weight-bolder text-white mb-0">Master International Student</h6>
@endsection
<div class="container-fluid pt-4">
  <div class="row">
    <div class="col-12">
      <div class="card mb-4" >
        <div class="card-header pb-0">
          <div class="row"> 
            <div class="col-10">
              <h6>Master International Student</h6>
            </div>
            <div class="col-2">
             <a  href="{{route('addinternasional')}}" class="btn btn-success" >Add</a>
           </div>
         </div>
         
         
       </div>
       <div class="card-body px-0 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
        <div class="table-responsive p-3">
          <table class=" example table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">No</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Title</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Link</th>
                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Thumbnail</th>
                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Action</th>
                
              </tr>
            </thead>
            <tbody>
              @foreach($internasional as $i => $isi)
              <tr>
               <td class="co-name"> {{$i+1}}</td>
               <td>{{$isi->title}}</td>
               <td>{{$isi->link}}</td>
               <td align="center">
                @if($isi->thumbnail !='-')
                <img src="{{asset('/')}}gambar/internasional/{{$isi->thumbnail}}" width="20%" >
                @else
                <p>-</p>
                @endif
              </td>
               <td align="center">
                <a target="_blank" href="{{ route('updateinternasional',$isi->internasional_id)}}" ><i
                  class="fa fa-edit"></i> </a>

                  <a href="#" role="button" onclick="deleteinternasional('{{$isi->internasional_id}}')" class="ico-item"><i class="fa fa-trash"></i></a>

                </td>

              </tr>
              <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
              <script>
                function deleteinternasional(id) {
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
                        url : 'deleteinternasional/'+id,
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
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>


</div>



@endsection