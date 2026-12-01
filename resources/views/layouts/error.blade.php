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

	<link href="https://fonts.googleapis.com/css?family=Lato:300,400,400i,700|Raleway:300,400,500,600,700|Crete+Round:400i" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ asset('css/front/site/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('css/front/site/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/front/site/dark.css') }}">
    <link rel="stylesheet" href="{{ asset('css/front/site/font-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/front/site/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('css/front/site/magnific-popup.css') }}">
	<link rel="stylesheet" href="{{ asset('css/front/site/responsive.css') }}">
	<!--[if lt IE 9]>
		<script src="http://css3-mediaqueries-js.googlecode.com/svn/trunk/css3-mediaqueries.js"></script>
	<![endif]-->

	<title>SMKN 5 Telkom Banda Aceh | Error</title>
</head>

<body class="stretched">

	<div id="wrapper" class="clearfix">
		<section id="content">
			<div class="content-wrap p-0">
				<div class="container center clearfix">
                    @yield('content')
				</div>
			</div>
		</section>
	</div>

	<div id="gotoTop" class="icon-angle-up"></div>

	<script type="text/javascript" src="{{ asset('js/front/site/jquery.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/front/site/plugins.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/front/site/functions.js') }}"></script>

</body>
</html>