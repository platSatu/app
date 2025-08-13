<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="" />
    <meta name="keyword" content="" />
    <meta name="author" content="theme_ocean" />
    <!--! The above 6 meta tags *must* come first in the head; any other head content must come *after* these tags !-->
    <!--! BEGIN: Apps Title-->
    <title>PST DIGITAL | Dashboard</title>
    <!--! END:  Apps Title-->
    <!--! BEGIN: Favicon-->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('public') }}/images/favicon.png" />
    <!--! END: Favicon-->
    <!--! BEGIN: Bootstrap CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('be') }}/assets/css/bootstrap.min.css" />
    <!--! END: Bootstrap CSS-->
    <!--! BEGIN: Vendors CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('be')}}/assets/vendors/css/vendors.min.css" />
    <link rel="stylesheet" type="text/css" href="{{ asset('be') }}/assets/vendors/css/daterangepicker.min.css" />
    <link rel="stylesheet" type="text/css" href="{{ asset('be') }}/assets/vendors/css/dataTables.bs5.min.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('be') }}/assets/vendors/css/select2.min.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('be') }}/assets/vendors/css/select2-theme.min.css">
    <!--! END: Vendors CSS-->
    <!--! BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('be') }}/assets/css/theme.min.css" />
    <!--! END: Custom CSS-->
    <!--! HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries !-->
    <!--! WARNING: Respond.js doesn"t work if you view the page via file: !-->
    <!--[if lt IE 9]>
			<script src="https:oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
			<script src="https:oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
		<![endif]-->
</head>

<body>
    <!--! ================================================================ !-->
    <!--! [Start] Navigation Manu !-->
    <!--! ================================================================ !-->
    @include('partials.nav')
    <!--! ================================================================ !-->
    <!--! [End]  Navigation Manu !-->
    <!--! ================================================================ !-->
    <!--! ================================================================ !-->
    <!--! [Start] Header !-->
    <!--! ================================================================ !-->
    @include('partials.header')
    <!--! ================================================================ !-->
    <!--! [End] Header !-->
    <!--! ================================================================ !-->
    <!--! ================================================================ !-->
    <!--! [Start] Main Content !-->
    <!--! ================================================================ !-->
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            @yield('content')
            <!-- [ Main Content ] end -->
        </div>
        @include ('partials.footer')
    </main>
    <!--! ================================================================ !-->
    <!--! [End] Main Content !-->
    <!--! ================================================================ !-->
   
    <!--! ================================================================ !-->
    <!--! BEGIN: Vendors JS !-->
    <script src="{{ asset('be') }}/assets/vendors/js/vendors.min.js"></script>
    
    <!-- vendors.min.js {always must need to be top} -->
    <script src="{{ asset('be') }}/assets/vendors/js/daterangepicker.min.js"></script>
    <script src="{{ asset('be') }}/assets/vendors/js/apexcharts.min.js"></script>
    <script src="{{ asset('be') }}/assets/vendors/js/circle-progress.min.js"></script>
    <!--! END: Vendors JS !-->
    <!--! BEGIN: Apps Init  !-->
    <script src="{{ asset('be') }}/assets/js/common-init.min.js"></script>
    <script src="{{ asset('be') }}/assets/js/dashboard-init.min.js"></script>
    <script src="{{ asset('be') }}/assets/js/customers-init.min.js"></script>
    <script src="{{ asset('be') }}/assets/vendors/js/dataTables.min.js"></script>
    <script src="{{ asset('be') }}/assets/vendors/js/dataTables.bs5.min.js"></script>
    <script src="{{ asset('be') }}/assets/vendors/js/select2.min.js"></script>
    <script src="{{ asset('be') }}/assets/vendors/js/select2-active.min.js"></script>
    <!--! END: Apps Init !-->
    <!--! BEGIN: Theme Customizer  !-->
    <script src="{{ asset('be') }}/assets/js/theme-customizer-init.min.js"></script>
    <!--! END: Theme Customizer !-->
</body>

</html>