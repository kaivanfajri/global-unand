@extends('template')

@section('title')
Document
@endsection

@section('content')

@section('nav')
<li class="breadcrumb-item text-sm text-white active" aria-current="page">Document Visiting Professor</li>
</ol>
<h6 class="font-weight-bolder text-white mb-0">Document Visiting Professor</h6>
@endsection
<div class="container-fluid pt-4">
  <div class="row">
    <div class="col-12">
      <div class="card mb-4" >
        <div class="card-header pb-0">
          <div class="row"> 
            <div class="col-10">
              <h6>Document Visiting Professor</h6>
            </div>
           
         </div>
         
         
       </div>
       <div class="card-body px-0 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
        <div class="table-responsive p-3">
          
             <table class="example table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">No</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Date</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Nama Legkap</th>
                <th width="20%" class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Surat Pengajuan Visiting Professor </th>
                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Bukti Peringkat Universitas Dosen Tamu</th>
                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Proposal Program Visiting Professor</th>
                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">CV Dosen Tamu</th>
                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Action</th>
                
              </tr>
            </thead>
            <tbody>
              @foreach($document as $i => $isi)
              <tr>
               <td class="co-name"> {{$i+1}}</td>
               <td>{{TglInd($isi->created_at)}}</td>
               <td>{{$isi->name}}</td>
               <td><a target="_blank" href="{{asset('/')}}document/{{$isi->name}}/{{$isi->pengajuan}}">{{$isi->pengajuan}}</a></td>
               <td><a target="_blank" href="{{asset('/')}}document/{{$isi->name}}/{{$isi->peringkat}}">{{$isi->peringkat}}</a></td>
               <td><a target="_blank" href="{{asset('/')}}document/{{$isi->name}}/{{$isi->proposal}}">{{$isi->proposal}}</a></td>
               <td ><a target="_blank" href="{{asset('/')}}document/{{$isi->name}}/{{$isi->cv}}">{{$isi->cv}}</a></td>
               <td align="center">
                  <a href="#" role="button" onclick="deletedocument('{{$isi->document_id}}')" class="icon-item"><i class="fa fa-trash"></i></a>

                </td>

              </tr>
              <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
              <script>
                function deletedocument(id) {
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
                        url : 'deletedocument/'+id,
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