<!doctype html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <link rel="icon"
        href="https://upload.wikimedia.org/wikipedia/commons/thumb/0/01/Logo_Unand.svg/1200px-Logo_Unand.svg.png"
        type="image/x-icon" />

    <title>Login - {{ env('APP_NAME') }}</title>

    <!-- Bootstrap Core and vandor -->
    <link rel="stylesheet" href="{{ asset('assets') }}/plugins/bootstrap/css/bootstrap.min.css" />

    <!-- Core css -->
    <link rel="stylesheet" href="{{ asset('assets') }}/css/style.min.css" />

</head>

<body>
    <div class="auth option2">
        <div class="auth_left">
            <div class="card">
                <form class="card-body" action="{{ route('app.login.action') }}" method="post">
                    @csrf
                    <div class="text-center">
                        <a class="header-brand" href="{{ route('land.home') }}">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/0/01/Logo_Unand.svg/1200px-Logo_Unand.svg.png"
                                width="100">
                        </a>
                        <div class="card-title mt-3">Login to your account</div>
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control" name="email" placeholder="Enter your E-Mail or NIM"
                            value="{{ old('email') }}">
                    </div>
                    <div class="form-group">
                        <input type="password" class="form-control" name="password" value="{{ old('password') }}"
                            placeholder="Enter your Password">
                    </div>
                    <div class="text-center">
                        <input type="submit" class="btn btn-primary btn-block" value="Sign in">
                        <div class="text-muted mt-4">Don't have account yet? <a href="{{ route('app.register') }}">Sign
                                up</a></div>
                    </div>
            </div>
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
