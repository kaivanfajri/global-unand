<!doctype html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <link rel="icon"
        href="https://upload.wikimedia.org/wikipedia/commons/thumb/0/01/Logo_Unand.svg/1200px-Logo_Unand.svg.png"
        type="image/x-icon" />

    <title>Register - {{ env('APP_NAME') }}</title>

    <!-- Bootstrap Core and vandor -->
    <link rel="stylesheet" href="{{ asset('assets') }}/plugins/bootstrap/css/bootstrap.min.css" />

    <!-- Core css -->
    <link rel="stylesheet" href="{{ asset('assets') }}/css/style.min.css" />

</head>

<body>
    <div class="auth option2">
        <div class="auth_left">
            <div class="card">
                <form class="card-body" action="{{ route('app.register.action') }}" method="post">
                    @csrf
                    <div class="text-center">
                        <a class="header-brand" href="{{ route('land.home') }}">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/0/01/Logo_Unand.svg/1200px-Logo_Unand.svg.png"
                                width="100">
                        </a>
                        <div class="card-title mt-3">Daftar akun baru</div>
                    </div>
                    <div class="form-group">
                        <input type="text" value="{{ old('nim') }}" name="nim" class="form-control"
                            placeholder="NIM" required oninput="this.value = this.value.replace(/[^0-9.]/g, '');">
                    </div>
                    <div class="form-group">
                        <input type="text" value="{{ old('nama_lengkap') }}" name="nama_lengkap" class="form-control"
                            placeholder="Nama Lengkap" required>
                    </div>
                    <div class="form-group">
                        <input type="email" value="{{ old('email') }}" name="email" class="form-control"
                            placeholder="Email" required>
                    </div>
                    <div class="form-group">
                        <input type="text" value="{{ old('username') }}" name="username" class="form-control"
                            placeholder="Username" required>
                    </div>
                    <div class="form-group">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                    <div class="form-group">
                        <input type="password" name="repassword" class="form-control" placeholder="Ulangi Password"
                            required>
                    </div>
                    <div class="text-center">
                        <input type="submit" class="btn btn-primary btn-block" value="Sign up">
                        <div class="text-muted mt-4">Already have account? <a href="{{ route('app.login') }}">Sign
                                in</a></div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @include('app.components.notification')

    <!-- Start Main project js, jQuery, Bootstrap -->
    <script src="{{ asset('assets') }}/bundles/lib.vendor.bundle.js"></script>

    <!-- Start project main js  and page js -->
    <script src="{{ asset('assets') }}/js/core.js"></script>
</body>

</html>
