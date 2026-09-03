@extends('template')

@section('title')
Equity Program
@endsection

@section('content')

@section('nav')
<li class="breadcrumb-item text-sm text-white active" aria-current="page">Add Equity Program</li>
</ol>
<h6 class="font-weight-bolder text-white mb-0">Add Equity Program</h6>
@endsection

<div class="container-fluid pt-4">
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header pb-0">
          <div class="row">
            <div class="col-10">
              <center><h6>Add Equity Program</h6></center>
            </div>
            
          </div>
          
          
        </div>
        <div class="card-body px-0 pt-0 pb-2" style="min-height: calc(100vh - 250px)">
          <form action="{{ route('simpanequity')}}" method="post" enctype='multipart/form-data'>
            @csrf
            <div class=" px-3 pt-0 pb-2">
              <label>Title</label>
              <input type="text" class="form-control" name="title" >
            </div>
            <div class=" px-3 pt-0 pb-2">
              <label>Content</label>
              <textarea name="content" class="form-control" id="summernote" cols="30" rows="20"></textarea>
            </div>
            <div class=" px-3 pt-0 pb-2">
				<button role="button" class="btn btn-success waves-effect waves-light" type="button" onclick="addFileInput()">+ Tambah File</button>
			</div>
			<div id="filecol">
				
			</div>
			<script>
				const el = document.getElementById('filecol');
				
				fileCount = 0;
				function addFileInput() {
                	html = `
                	    <div class="px-3 pt-0 pb-2">
         					<label>File</label>
                    		<div>
                    			<input type="file" name="files[]" required >
         				    	<input type="text" placeholder="Nama File" name="names[]" required >
                    		</div>
         				</div>
                    `;
                
                	el.innerHTML += html
                }
			</script>
            
            <div class=" px-4 pt-4 pb-2">
              <button  class="btn btn-success waves-effect waves-light" type="submit" >Simpan</button>
              <a href="{{route('equity')}}" class="btn btn-secondary">Cancel</a>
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


