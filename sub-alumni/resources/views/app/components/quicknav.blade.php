<div id="header_top" class="header_top">
    <div class="container">
        <div class="hleft">
            <a class="header-brand" href="index.html">
                <img
                    src="https://upload.wikimedia.org/wikipedia/commons/thumb/0/01/Logo_Unand.svg/1200px-Logo_Unand.svg.png">
            </a>
            <div class="dropdown">
                <a href="javascript:void(0)" class="nav-link icon menu_toggle"><i class="fe fe-align-center"></i></a>
                {{-- <a href="page-search.html" class="nav-link icon"><i class="fe fe-search" data-toggle="tooltip"
                        data-placement="right" title="Search..."></i></a> --}}
                {{-- <a href="app-email.html" class="nav-link icon app_inbox"><i class="fe fe-inbox" data-toggle="tooltip"
                        data-placement="right" title="Inbox"></i></a>
                <a href="app-filemanager.html" class="nav-link icon app_file xs-hide"><i class="fe fe-folder"
                        data-toggle="tooltip" data-placement="right" title="File Manager"></i></a>
                <a href="app-social.html" class="nav-link icon xs-hide"><i class="fe fe-share-2" data-toggle="tooltip"
                        data-placement="right" title="Social Media"></i></a>
                <a href="javascript:void(0)" class="nav-link icon theme_btn"><i class="fe fe-feather"></i></a> --}}
                <a href="javascript:void(0)" class="nav-link icon settingbar"><i class="fe fe-settings"></i></a>
            </div>
        </div>
        <div class="hright">
            <a href="javascript:void(0)" class="nav-link icon right_tab"><i class="fe fe-align-right"></i></a>
            <a href="javascript:logout()" class="nav-link icon"><i class="fe fe-power"></i></a>
        </div>
    </div>
</div>
<script>
	function logout() {
Swal.fire({
  title: "Keluar?",
  icon: "warning",
  showCancelButton: true,
  confirmButtonColor: "#3085d6",
  cancelButtonColor: "#d33",
  confirmButtonText: "Yes!"
}).then((result) => {
  if (result.isConfirmed) {
    window.location.href = "{{ route('app.logout.action') }}"
  }
});   
	}                
</script>