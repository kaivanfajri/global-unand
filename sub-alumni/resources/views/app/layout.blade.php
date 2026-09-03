<!doctype html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" href="favicon.ico" type="image/x-icon" />
    <title>{{ env('APP_NAME') }}</title>
    <link rel="stylesheet" href="{{ asset('assets') }}/plugins/bootstrap/css/bootstrap.min.css" />
    <link rel="stylesheet" href="{{ asset('assets') }}/css/style.min.css?v={{ time() }}" />
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @yield('head')
	<style>
		label {
			color: black;
		}
		input:not([disabled]), textarea:not([disabled]), select:not([disabled]) {
            background: linear-gradient(to right, #32ae6d, #a2c95e);
            border: 1px solid #ccc;
            color: black;
            padding: 5px;
            margin: 5px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
		input:not([disabled]):focus, textarea:not([disabled]):focus, select:not([disabled]):focus {
            background: linear-gradient(to right, green, green);
            border: 1px solid #ccc;
            color: black;
            padding: 5px;
            margin: 5px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
		option {
        	color: black;
        }
		::placeholder {
            color: rgba(255,255,255,.7) !important;
            font-style: italic;
        }
	</style>
    <style>
        @media (min-width: 1201px) and (max-width: 1600px) {
            body:not(.close_rightbar) .page {
                width: calc(100% - 580px) !important;
            }
        }
    </style>
</head>

<body>
    @include('app.components.impersonate-banner')
    <div class="page-loader-wrapper">
        <div class="loader">
        </div>
    </div>
    <div id="main_content">
        @include('app.components.quicknav')
        @include('app.components.setting')
        @include('app.components.theme_switch')
        @include('app.components.quickmenu')
        @include('app.components.ribbon')
        @yield('content')
    </div>
    <script src="{{ asset('assets') }}/bundles/lib.vendor.bundle.js"></script>
    <script src="{{ asset('assets') }}/js/core.js?v={{ time() }}"></script>
	<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	<script>
		$(document).ready(function() {
	    	$('.select2').select2();

			// Fix: Manual Bootstrap tab initialization for sidebar
			$('#left-sidebar .nav-tabs .nav-link').on('click', function(e) {
				e.preventDefault();
				var target = $(this).attr('href');
				
				// Remove active from all tabs and panes
				$('#left-sidebar .nav-tabs .nav-link').removeClass('active');
				$('#left-sidebar .tab-content .tab-pane').removeClass('show active');
				
				// Add active to clicked tab and target pane
				$(this).addClass('active');
				$(target).addClass('show active');
			});

			// Fix: Ensure Bootstrap modals work with data-toggle
			$('[data-toggle="modal"]').on('click', function() {
				var target = $(this).attr('data-target') || $(this).data('target');
				if (target) {
					$(target).modal('show');
				}
			});
		});
	</script>
    @include('app.components.notification')
    @yield('script')
</body>

</html>
