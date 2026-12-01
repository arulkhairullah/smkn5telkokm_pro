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
    <meta name="robots" content="index, follow" />

    {!! SEO::generate() !!}
    <link rel="shortcut icon" type="image/x-icon" href="/images/front/site/logo/Logo_SMKN5_Banda_Aceh.png" />
    <link rel="apple-touch-icon" type="image/x-icon" href="/images/front/site/logo/favicon.ico" />

	<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Lato:300,400,400i,700|Raleway:300,400,500,600,700|Crete+Round:400i" />
    <link rel="stylesheet" href="{{ asset('css/front/site/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('css/front/site/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/front/site/swiper.css') }}">
    <link rel="stylesheet" href="{{ asset('css/front/site/dark.css') }}">
    <link rel="stylesheet" href="{{ asset('css/front/site/font-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/front/site/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('css/front/site/magnific-popup.css') }}">
	<link rel="stylesheet" href="{{ asset('css/front/site/responsive.css') }}">
	<!--[if lt IE 9]>
		<script src="http://css3-mediaqueries-js.googlecode.com/svn/trunk/css3-mediaqueries.js"></script>
	<![endif]-->
	<link rel="stylesheet" href="{{ asset('css/front/site/colors.css') }}">
	<link rel="stylesheet" href="{{ asset('css/front/site/custom.css') }}">
	@yield('css')

	<title>SMKN 5 Telkom Banda Aceh | Teknologi Informasi dan Komunikasi</title>
</head>

<body class="stretched">

	<div id="wrapper" class="clearfix">

		<div id="top-bar">

			<div class="container clearfix">

				<div class="col_half nobottommargin">

					<!-- Top Links
					============================================= -->
					<div class="top-links">
						<ul>
							<li><a href="http://disdik.acehprov.go.id" target="_blank"><img src="/images/front/site/logo/Logo_Pemerintah_Aceh.png"> Dinas Pendidikan Aceh</a></li>
						</ul>
					</div><!-- .top-links end -->

				</div>

				<div class="col_half fright col_last nobottommargin">

					<!-- Top Social
					============================================= -->
					<div id="top-social">
						<ul>
							<li><a href="https://www.instagram.com/humas_smkn5_telkom_banda_aceh" target="_blank" class="si-instagram"><span class="ts-icon"><i class="icon-instagram2"></i></span><span class="ts-text">Instagram</span></a></li>
							<li><a href="https://twitter.com/smkn5telkombna" target="_blank" class="si-twitter"><span class="ts-icon"><i class="icon-twitter"></i></span><span class="ts-text">Twitter</span></a></li>
							<li><a href="https://www.facebook.com/smkn.5.telkom.banda.aceh" target="_blank" class="si-facebook"><span class="ts-icon"><i class="icon-facebook"></i></span><span class="ts-text">Facebook</span></a></li>
						</ul>
					</div><!-- #top-social end -->

				</div>

			</div>

		</div>

		<header id="header">
			<div id="header-wrap">

				<div class="container clearfix">

					<div id="primary-menu-trigger"><i class="icon-reorder"></i></div>

					<!-- Logo
					============================================= -->
					<div id="logo">
						<a href="{{ route('site.root') }}" class="standard-logo" data-dark-logo="/images/front/site/logo/Logo_SMKN5_Banda_Aceh.png"><img src="/images/front/site/logo/Logo_SMKN5_Banda_Aceh.png" alt="SMKN 5 Telkom Banda Aceh" title="Logo SMKN 5 Telkom Banda Aceh"></a>
						<a href="#" class="retina-logo" data-dark-logo="/images/front/site/logo/Logo_SMKN5_Banda_Aceh.png"><img src="/images/front/site/logo/Logo_SMKN5_Banda_Aceh.png" alt="SMKN 5 Telkom Banda Aceh" title="Logo SMKN 5 Telkom Banda Aceh"></a>
					</div><!-- #logo end -->

					<div id="company-name">
						<ul>
							<li>
								<div class="title-name">
									<div class="school-name">SMK NEGERI 5 TELKOM</div>
									<span class="town-name">BANDA ACEH</span>
								</div>
							</li>
						</ul>
					</div>

					<!-- Primary Navigation
					============================================= -->
					<nav id="primary-menu" class="sub-title">

						<ul>
							<li id="menu-home">
								<a href="{{ route('site.home') }}"><div>BERANDA</div><span>Home</span></a>
							</li>
							<li id="menu-profile"><a href="#"><div>PROFIL</div><span>Profile</span></a>
								<ul>
									<li><a href="{{ route('site.profile.school') }}"><div>Sekolah</div></a></li>
									<li><a href="{{ route('site.profile.organization') }}"><div>Struktur Organisasi</div></a></li>
								</ul>
							</li>
							<li id="menu-unit"><a href="#"><div>BAGIAN</div><span>Unit</span></a>
								<ul>
									<li><a href="{{ route('site.administration.index') }}"><div>Tata Usaha</div></a></li>
									<li><a href="{{ route('site.curriculum.index') }}"><div>Kurikulum</div></a></li>
									<li><a href="{{ route('site.student.index') }}"><div>Kesiswaan</div></a></li>
									<li><a href="{{ route('site.facility.index') }}"><div>Sarana & Prasarana</div></a></li>
									<li><a href="{{ route('site.relation.index') }}"><div>Humas</div></a></li>
								</ul>
							</li>
							<li id="menu-vocational"><a href="#"><div>KEAHLIAN</div><span>Vocational</span></a>
								<ul>
									<li><a href="{{ route('site.vocational.tja') }}"><div>Teknik Jaringan Akses</div></a></li>
									<li><a href="{{ route('site.vocational.rpl') }}"><div>Rekayasa Perangkat Lunak</div></a></li>
									<li><a href="{{ route('site.vocational.mm') }}"><div>Multimedia</div></a></li>
								</ul>
							</li>
							<li id="menu-information"><a href="#"><div>INFORMASI</div><span>Information</span></a>
								<ul>
									<li><a href="{{ route('site.news.index') }}"><div>Berita</div></a></li>
									{{-- <li><a href="{{ route('site.announcement.index') }}"><div>Pengumuman</div></a></li> --}}
								</ul>
							</li>
							<li id="menu-contact">
								<a href="{{ route('site.contact') }}"><div>KONTAK</div><span>Contact</span></a>
							</li>
						</ul>

						<!-- Top Search
						============================================= -->
						<div id="top-search">
							<a href="#" id="top-search-trigger"><i class="icon-search3"></i><i class="icon-line-cross"></i></a>
							<form action="search.html" method="get">
								<input type="text" name="q" class="form-control" value="" placeholder="Ketik &amp; Tekan Enter...">
							</form>
						</div><!-- #top-search end -->

					</nav><!-- #primary-menu end -->

				</div>

			</div>
		</header>

		@yield('slider')

		@yield('pageTitle')

		<section id="content">
			<div class="content-wrap">
				<div class="container clearfix">
					@yield('content')
				</div>
			</div>
		</section>

		<footer id="footer" class="dark">
			<div class="container">

				<!-- Footer Widgets
				============================================= -->
				<div class="footer-widgets-wrap clearfix">

					<div class="col_one_fourth">
						<div class="widget clearfix">
							<h4><span>Alamat</span> Kami</h4>
							<div style="background: url('/images/front/site/world-map.png') no-repeat center center; background-size: 100%;">
								<address>
									<strong>Lokasi:</strong><br>
									Jl. Stadion H. Dimurthala No. 5<br>
									Kota Baru, Kec. Kuta Alam<br>
									23125   Kota Banda Aceh, Aceh<br>
								</address>
								<strong>Kontak:</strong><br>
								<abbr title="Telepon"></abbr> 0651-7552314<br>
								<abbr title="Email"></abbr> smkn5telkombandaaceh@gmail.com
							</div>

						</div>
					</div>

					<div class="col_one_fourth">

						<div class="widget widget_links clearfix">
							<h4><span>Informasi</span> Lainnya</h4>
							<ul>
								<li><a href="{{ route('site.sitemap.index') }}">Peta Situs</a></li>
								<li><a href="{{ route('site.related_link.index') }}">Link Terkait</a></li>
								<li><a href="{{ route('site.faq.index') }}">FAQ</a></li>
							</ul>
						</div>

					</div>

					<div class="col_half col_last">
						<img src="/images/front/site/smkbisa.png">
					</div>

				</div><!-- .footer-widgets-wrap end -->

			</div>
		</footer>

	</div>

	<div id="gotoTop" class="icon-angle-up"></div>

	<script type="text/javascript">
        window.siteNav 		= '{{ Session::get('siteNav') }}';
        window.siteSubNav	= '{{ Session::get('siteSubNav') }}';
    </script>
    <script type="text/javascript" src="{{ asset('js/front/site/jquery.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/front/site/plugins.js') }}"></script>
	<script type="text/javascript" src="{{ asset('js/front/site/functions.js') }}"></script>
	<script type="text/javascript" src="{{ asset('js/front/site/custom/app.js') }}"></script>
	@yield('js')
	@yield('bottomJS')

</body>
</html>
