<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    @if (Session::has('success'))
        Swal.fire(
            "Success!",
            "{{ Session::get('success') }}",
            "success"
        )
    @endif
    @if (Session::has('error'))
        Swal.fire(
            "Error!",
            "{{ Session::get('error') }}",
            "error"
        )
    @endif
    @if ($errors->any())
        Swal.fire(
            "Error!",
            "{{ $errors->first() }}",
            "error"
        )
    @endif
    @if (Session::has('import_result'))
        @php
            $result = Session::get('import_result');
            $errorList = collect($result['errors'])->map(fn($e) => '<li style="text-align:left;margin-bottom:4px;">' . e($e) . '</li>')->implode('');
        @endphp
        Swal.fire({
            title: "Hasil Import",
            html: '<div style="text-align:left;">' +
                  '<p><b>{{ $result["success"] }}</b> data berhasil diimport</p>' +
                  '<p><b>{{ count($result["errors"]) }}</b> data gagal:</p>' +
                  '<div style="max-height:250px;overflow-y:auto;border:1px solid #eee;padding:8px;border-radius:4px;">' +
                  '<ol style="padding-left:20px;margin:0;">{!! $errorList !!}</ol>' +
                  '</div></div>',
            icon: "warning",
            allowOutsideClick: false,
            allowEscapeKey: false,
            confirmButtonText: "Saya Sudah Membaca",
            confirmButtonColor: "#3085d6",
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: "Konfirmasi",
                    text: "Apakah Anda sudah mencatat data yang gagal diimport?",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonText: "Ya, sudah",
                    cancelButtonText: "Lihat lagi",
                    confirmButtonColor: "#28a745",
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                }).then((confirm) => {
                    if (!confirm.isConfirmed) {
                        location.reload();
                    }
                });
            }
        });
    @endif

    $(function() {
        $(".js-sweetalert").on("click", function() {
            var type = $(this).data("type");

            if (type === "basic") {
                showBasicMessage();
            } else if (type === "with-title") {
                showWithTitleMessage();
            } else if (type === "success") {
                showSuccessMessage();
            } else if (type === "confirm") {
                showConfirmMessage();
            } else if (type === "cancel") {
                showCancelMessage();
            } else if (type === "with-custom-icon") {
                showWithCustomIconMessage();
            } else if (type === "html-message") {
                showHtmlMessage();
            } else if (type === "autoclose-timer") {
                showAutoCloseTimerMessage();
            } else if (type === "prompt") {
                showPromptMessage();
            } else if (type === "ajax-loader") {
                showAjaxLoaderMessage();
            }
        });
    });

    function showBasicMessage() {
        Swal.fire("Here's a message!");
    }

    function showWithTitleMessage() {
        Swal.fire("Here's a message!", "It's pretty, isn't it?");
    }

    function showSuccessMessage() {
        Swal.fire("Good job!", "You clicked the button!", "success");
    }

    function showConfirmMessage(callback) {
        Swal.fire({
                title: "Are you sure?",
                text: "You will not be able to recover this data!",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#dc3545",
                confirmButtonText: "Yes!",
                closeOnConfirm: false,
            },
            function() {}
        );
    }

    function showCancelMessage() {
        Swal.fire({
                title: "Are you sure?",
                text: "You will not be able to recover this imaginary file!",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#dc3545",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No, cancel plx!",
                closeOnConfirm: false,
                closeOnCancel: false,
            },
            function(isConfirm) {
                if (isConfirm) {
                    Swal.fire(
                        "Deleted!",
                        "Your imaginary file has been deleted.",
                        "success"
                    );
                } else {
                    Swal.fire("Cancelled", "Your imaginary file is safe :)", "error");
                }
            }
        );
    }

    function showWithCustomIconMessage() {
        Swal.fire({
            title: "Sweet!",
            text: "Here's a custom image.",
            imageUrl: "../assets/images/sm/avatar2.jpg",
        });
    }

    function showHtmlMessage() {
        Swal.fire({
            title: "HTML <small>Title</small>!",
            text: 'A custom <span style="color: #CC0000">html<span> message.',
            html: true,
        });
    }

    function showAutoCloseTimerMessage() {
        Swal.fire({
            title: "Auto close alert!",
            text: "I will close in 2 seconds.",
            timer: 2000,
            showConfirmButton: false,
        });
    }

    function showPromptMessage() {
        Swal.fire({
                title: "An input!",
                text: "Write something interesting:",
                type: "input",
                showCancelButton: true,
                closeOnConfirm: false,
                animation: "slide-from-top",
                inputPlaceholder: "Write something",
            },
            function(inputValue) {
                if (inputValue === false) return false;
                if (inputValue === "") {
                    Swal.fire.showInputError("You need to write something!");
                    return false;
                }
                Swal.fire("Nice!", "You wrote: " + inputValue, "success");
            }
        );
    }

    function showAjaxLoaderMessage() {
        Swal.fire({
                title: "Ajax request example",
                text: "Submit to run ajax request",
                type: "info",
                showCancelButton: true,
                closeOnConfirm: false,
                showLoaderOnConfirm: true,
            },
            function() {
                setTimeout(function() {
                    Swal.fire("Ajax request finished!");
                }, 2000);
            }
        );
    }
</script>
