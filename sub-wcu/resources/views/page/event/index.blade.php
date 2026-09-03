@extends('template')

@section('title')
Event
@endsection

@section('content')

@section('nav')
<li class="breadcrumb-item text-sm text-white active" aria-current="page">Master Event</li>
</ol>
<h6 class="font-weight-bolder text-white mb-0">Master Event</h6>
@endsection
<div class="container-fluid pt-4">
  <div class="row">
    <div class="col-12">
      <div class="card mb-4" >
        <div class="card-header pb-0">
          <div class="row"> 
            <div class="col-10">
              <h6>Master Event</h6>
            </div>
            <div class="col-2">
             <a  href="{{route('addevent')}}" class="btn btn-success" >Add</a>
           </div>
         </div>
         
         
       </div>
       <div class="card-body px-0 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
        <div class="table-responsive p-3">
          <table class="example table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">No</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Author</th>
                <th width="20%" class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Title</th>
                <!-- <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Content</th> -->
                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">View</th>
                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Thumbnail</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Date</th>
                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Action</th>
                
              </tr>
            </thead>
            <tbody>
              @foreach($event as $i => $isi)
              <tr>
               <td class="co-name"> {{$i+1}}</td>
               <td>{{$isi->nama_lengkap}}</td>
               <td>{{$isi->title}}</td>
               <!-- <td>{!!$isi->content!!}</td> -->
               <td align="center">{{$isi->view}}</td>
               <td align="center">
                <img src="{{asset('/')}}gambar/event/{{$isi->thumbnail}}" width="20%" >
              </td>
               <td>{{TglInd($isi->date)}}</td>
              
               <td align="center">
                <a target="_blank" href="{{ route('updateevent',$isi->event_id)}}" ><i
                  class="fa fa-edit"></i> </a>
                  <a href="#" role="button" onclick="deleteevent('{{$isi->event_id}}')" class="icon-item"><i class="fa fa-trash"></i></a>

                </td>

              </tr>
              <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
              <script>
                function deleteevent(id) {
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
                        url : 'deleteevent/'+id,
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