<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="id" lang="id" dir="ltr" xmlns:fb="http://www.facebook.com/2008/fbml" xmlns:og="http://opengraphprotocol.org/schema/">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <meta http-equiv="pragma" content="no-cache" />
    <meta http-equiv="cache-control" content="no-cache" />
    <meta http-equiv="imagetoolbar" content="no" />
    <!--<meta http-equiv="refresh" content="1800" />-->
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no" />
    <meta name="author" content="Khairullah" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="site-languages" content="Indonesian" />
    <meta name="robots" content="noindex, nofollow" />
    <link rel="shortcut icon" type="image/x-icon" href="/images/front/site/logo/Logo_SMKN5_Banda_Aceh.png" />
    <link rel="apple-touch-icon" type="image/x-icon" href="/images/front/site/logo/favicon.ico" />
    <link rel="stylesheet" href="{{ asset('css/back/login/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/back/login/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/back/login/material-design-iconic-font.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/back/login/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('css/back/login/hamburgers.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/back/login/util.css') }}">
    <link rel="stylesheet" href="{{ asset('css/back/login/main.css') }}">
    <title>SMKN 5 Telkom Banda Aceh | Teknologi Informasi dan Komunikasi</title>
</head>
<body>
	
	<div class="limiter">
		<div class="container-login100">
			<div class="wrap-login100">
                @yield('content')
			</div>
		</div>
    </div>
    
    <script type="text/javascript" src="{{ asset('js/back/login/jquery-3.2.1.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/back/login/animsition.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/back/login/popper.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/back/login/bootstrap.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/back/login/main.js') }}"></script>

</body>
</html>