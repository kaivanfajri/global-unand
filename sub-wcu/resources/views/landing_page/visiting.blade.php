  @extends('landing_page.welcome')

  @section('title')
  Equity Program
  @endsection

  @section('content')    
  <main>
    <div class="">
        <div class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-50 bg-[url({{asset('/')}}images/unand7.png)] object-cover bg-cover bg-center">
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-semibold flex items-center justify-center text-hijau-unand">{{$visiting->title}}</h1>

        </div>

        <div class="rounded-3xl mx-4 xl:mx-auto p-4 lg:p-10 my-10 xl:container bg-white shadow-md">


            <div class="flex flex-col gap-4 xl:gap-10 ">
                <div class="relative">
                    <h1 class="font-semibold text-3xl xl:text-4xl text-yellow relative z-10">{{$visiting->title}}</h1>
                    <div class="absolute w-20 xl:w-24 h-4 bg-lightgreen bottom-2 left-10 -ml-4 -mb-2 transform z-0"></div>
                </div>
                <div class="normal">
                    {!!$visiting->content!!}
                </div>
                <div class="font-bold">
                File Download
                    @php
						$files = $visiting->file 
							? json_decode($visiting->file)
							: [];
					@endphp
					@foreach($files as $i => $x)
						<a class="text-white bg-hijau-unand/90 hover:bg-hijau-unand focus:ring-4 focus:outline-none focus:ring-hijau-unand/30 font-medium rounded-lg text-sm px-5 py-2.5 text-center" href="{{ env('ASSET_URL') }}/file/equity/{{ $x->filename }}" width="20">{{ $x->title }}</a>
					@endforeach
                </div>
                <div class="font-bold">
                    <a class="text-white bg-hijau-unand/90 hover:bg-hijau-unand focus:ring-4 focus:outline-none focus:ring-hijau-unand/30 font-medium rounded-lg text-sm px-5 py-2.5 text-center" href="#" width="20" onclick="kirim()">Send File via Email</a>
                    @php
                 		 $email =  DB::table('tb_setting')->first()->email;
                    @endphp
                    <script>
                    	
                                          function kirim() {
                                            // Konfigurasi subjek dan isi email
                                            var subject = "{{$visiting->title}}";
                                            var body = "";

                                            // Membuat tautan "mailto" dengan subjek dan isi email
                                            var emailLink = "mailto:{{$email}}?subject=" + encodeURIComponent(subject) + "&body=" + encodeURIComponent(body);

                                            // Membuka aplikasi email
                                            window.open(emailLink, "_blank");
                                          }
                                        
                    </script>
            	</div>
            </div>

            <!-- Modal Button ------- -->

            <div class="flex flex-col gap-4 xl:gap-10 ">
                {{--<button data-modal-target="Modal" data-modal-toggle="Modal" class="block text-white bg-hijau-unand/90 hover:bg-hijau-unand focus:ring-4 focus:outline-none focus:ring-hijau-unand/30 font-medium rounded-lg text-sm px-5 py-2.5 text-center" type="button">
                    Upload Document
                </button>--}}
                <div id="Modal" data-modal-backdrop="static" tabindex="-1" aria-hidden="true" class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
                    <div class="relative w-full max-w-2xl max-h-full">
                        <div class="relative bg-white rounded-lg shadow">
                            <div class="flex items-start justify-between p-4 border-b rounded-t">
                                <h3 class="text-xl font-semibold text-gray-900">
                                   Persyaratan Dokumen
                               </h3>
                               <button type="button" class="text-slate-500 bg-transparent hover:bg-slate-900 hover:text-slate-300 rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center" data-modal-hide="Modal">
                                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                </svg>
                                <span class="sr-only">Close modal</span>
                            </button>
                        </div>
                        <div class="p-6 space-y-6 overflow-y-scroll max-h-96">
                            <!-- Form -->
                            <form action="{{ route('simpanvisiting')}}" method="post" enctype='multipart/form-data'>
                                @csrf

                                <div class=" px-3 pt-0 pb-2">
                                    <label>Nama Lengkap </label> <br>
                                    <input style="width: 590px" type="text" name="name" id="name" class="block rounded-lg text-sm text-center" placeholder="Nama Lengkap" >
                                    <br>
                                    <label>Surat Pengajuan Visiting Professor <span style="color: red">*Format .pdf atau .jpg</span></label> <br>
                                    <input type="file" name="pengajuan" id="pengajuan" >
                                    <br><br>
                                    <label>Bukti Peringkat Universitas Dosen Tamu <span style="color: red">*Format .pdf atau .jpg</span></label><br>
                                    <input type="file" name="peringkat" id="peringkat" >
                                    <br><br>

                                    <label>Proposal Program Visiting Professor <span style="color: red">*Format .pdf atau .jpg</span></label><br>
                                    <input type="file" name="proposal" id="proposal" >
                                    <br><br>

                                    <label>CV Dosen Tamu <span style="color: red">*Format .pdf atau .jpg</span></label><br>
                                    <input type="file" name="cv" id="cv" >
                                </div>


                                <div class=" px-4 pt-4 pb-2" style="float: right;">
                                  <button  class="block text-white bg-hijau-unand/90 hover:bg-hijau-unand focus:ring-4 focus:outline-none focus:ring-hijau-unand/30 font-medium rounded-lg text-sm px-5 py-2.5 text-center" type="submit" >Simpan</button>
                              </div>

                          </form>
                          <!-- End Form -->
                      </div>
                  </div>
              </div>
          </div>
      </div>
      <!-- Modal Button End ----- -->



  </div>
</div>
</main>
@endsection
