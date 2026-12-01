<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
    <meta http-equiv="pragma" content="no-cache" />
    <meta http-equiv="cache-control" content="no-cache" />
    <meta http-equiv="imagetoolbar" content="no" />
    <!--<meta http-equiv="refresh" content="1800" />-->
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no" />
    <meta name="author" content="Khairullah" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="site-languages" content="Indonesian" />
    <meta name="robots" content="noindex, nofollow" />

    <link rel="fluid-icon" href="/images/front/site/logo/Logo_SMKN5_Banda_Aceh.png" title="SMKN5" />
    <link rel="icon" type="image/x-icon" href="/images/front/site/logo/favicon.ico" />
    @yield('css')
    <link type="text/css" href="{{ asset('css/back/app/style.css') }}" rel="stylesheet" />
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <script src="{{ asset('js/back/app/jquery-3.2.1.min.js') }}"></script>
    <script src="{{ asset('js/back/app/application.js') }}"></script>
    @yield('topJS')
    <!-- </head> -->

    <title>SMKN 5 Telkom Banda Aceh | Teknologi Informasi dan Komunikasi</title>
</head>
<body class="skin-blue fixed-layout">
    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
        <header class="topbar">
            <nav class="navbar top-navbar navbar-expand-md navbar-dark">
                <!-- ============================================================== -->
                <!-- Logo -->
                <!-- ============================================================== -->
                <div class="navbar-header">
                    <a class="navbar-brand" href="{{ route('app.root') }}">
                        <!-- Logo icon --><b>
                            <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
                            <!-- Dark Logo icon -->
                            <img src="/images/back/app/logo/Logo_SMKN5_Banda_Aceh_small.png" alt="SMKN5" class="dark-logo" />
                            <!-- Light Logo icon -->
                            <img src="/images/back/app/logo/Logo_SMKN5_Banda_Aceh_small.png" alt="SMKN5" class="light-logo" />
                        </b>
                        <!--End Logo icon -->
                        <span class="hidden-xs"><span class="font-bold">APP</span> SMKN5</span>
                    </a>
                </div>
                <!-- ============================================================== -->
                <!-- End Logo -->
                <!-- ============================================================== -->
                <div class="navbar-collapse">
                    <!-- ============================================================== -->
                    <!-- toggle and nav items -->
                    <!-- ============================================================== -->
                    <ul class="navbar-nav mr-auto">
                        <!-- This is  -->
                        <li class="nav-item"> <a class="nav-link nav-toggler d-block d-md-none waves-effect waves-dark" href="javascript:void(0)"><i class="ti-menu"></i></a> </li>
                        <li class="nav-item"> <a class="nav-link sidebartoggler d-none d-lg-block d-md-block waves-effect waves-dark" href="javascript:void(0)"><i class="icon-menu"></i></a> </li>
                    </ul>
                    <!-- ============================================================== -->
                    <!-- User profile and search -->
                    <!-- ============================================================== -->
                    <ul class="navbar-nav my-lg-0">
                        <!-- ============================================================== -->
                        <!-- User Profile -->
                        <!-- ============================================================== -->

                        <li class="nav-item dropdown u-pro">
                            <a class="nav-link dropdown-toggle waves-effect waves-dark profile-pic" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="/images/back/app/users/small_42_blank_user.png" alt="user" class=""> <span class="hidden-md-down">{{ Auth::user()->profile->full_name }} &nbsp;<i class="fa fa-angle-down"></i></span></a>
                            <div class="dropdown-menu dropdown-menu-right animated flipInY">
                                <a href="{{route('password.change')}}" class="dropdown-item"><i class="ti-key"></i> Ubah Password</a>
                                <!-- text-->
                                <div class="dropdown-divider"></div>
                                <a href="{{route('logout')}}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="dropdown-item"><i class="fa fa-power-off"></i> Logout</a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </div>
                        </li>
                        <!-- ============================================================== -->
                        <!-- End User Profile -->
                        <!-- ============================================================== -->
                    </ul>
                </div>
            </nav>
        </header>
        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <aside class="left-sidebar">
            <!-- Sidebar scroll-->
            <div class="scroll-sidebar">
                <!-- Sidebar navigation-->
                <nav class="sidebar-nav">
                    <ul id="sidebarnav">
                        @include('layouts.sidebar._'.Auth::user()->role->name)
                    </ul>
                </nav>
                <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
        </aside>
        <!-- ============================================================== -->
        <!-- End Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Page wrapper  -->
        <!-- ============================================================== -->
        <div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            <div class="container-fluid">
                <!-- ============================================================== -->
                <!-- Bread crumb and right sidebar toggle -->
                <!-- ============================================================== -->
                @yield('pageTitle')
                <!-- ============================================================== -->
                <!-- End Bread crumb and right sidebar toggle -->
                <!-- ============================================================== -->
                <!-- ============================================================== -->
                <!-- Start Page Content -->
                <!-- ============================================================== -->
                @foreach (['warning', 'success'] as $msg)
                    @if(Session::has($msg))
                        <div class="row" id="message-box">
                            <div class="col-12">
                                <div class="alert alert-{{$msg}}">{{ Session::get($msg) }} </div>
                            </div>
                        </div>
                        <script>
                            window.setInterval(slideMessage, 3000);
                        </script>
                    @endif
                @endforeach

                @yield('content')
                <!-- ============================================================== -->
                <!-- End PAge Content -->
                <!-- ============================================================== -->
            </div>
            <!-- ============================================================== -->
            <!-- End Container fluid  -->
            <!-- ============================================================== -->
        </div>
        <!-- ============================================================== -->
        <!-- End Page wrapper  -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- footer -->
        <!-- ============================================================== -->
        <footer class="footer">
            SMK Negeri 5 Telkom Banda Aceh ©2013
        </footer>
        <!-- ============================================================== -->
        <!-- End footer -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script type="text/javascript">
        window.appSidebar = '{{ Session::get('appSidebar') }}';
        window.appSubmenu = '{{ Session::get('appSubmenu') }}';
    </script>
    <script src="{{ asset('js/back/app/popper.min.js') }}"></script>
    <script src="{{ asset('js/back/app/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/back/app/perfect-scrollbar.jquery.min.js') }}"></script>
    <script src="{{ asset('js/back/app/sidebarmenu.js') }}"></script>
    <script src="{{ asset('js/back/app/sticky-kit.min.js') }}"></script>
    <script src="{{ asset('js/back/app/jquery.sparkline.min.js') }}"></script>
    <script src="{{ asset('js/back/app/custom.js') }}"></script>
    <script src="{{ asset('js/back/app/markmenu.js') }}"></script>
    @yield('js')
    @yield('bottomJS')

    <!-- </body></html> -->
</body>

</html>
