@extends('layouts.site')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('/css/front/site/slider/revolution/settings.css') }}" media="screen" />
<link rel="stylesheet" type="text/css" href="{{ asset('/css/front/site/slider/revolution/layers.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('/css/front/site/slider/revolution/navigation.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('/css/front/site/slider/revolution/extend.css') }}" />
@endsection

@section('js')
<script src="{{ asset('/js/front/site/slider/revolution/jquery.themepunch.tools.min.js') }}"></script>
<script src="{{ asset('/js/front/site/slider/revolution/jquery.themepunch.revolution.min.js') }}"></script>
<script src="{{ asset('/js/front/site/slider/revolution/revolution.extension.slideanims.min.js') }}"></script>
<script src="{{ asset('/js/front/site/slider/revolution/revolution.extension.layeranimation.min.js') }}"></script>
<script src="{{ asset('/js/front/site/slider/revolution/revolution.extension.kenburn.min.js') }}"></script>
<script src="{{ asset('/js/front/site/slider/revolution/revolution.extension.navigation.min.js') }}"></script>
<script src="{{ asset('/js/front/site/slider/revolution/init.js') }}"></script>
@endsection

@section('slider')
<section id="slider" class="slider-element slider-parallax revslider-wrap min-vh-0">
    <div class="slider-inner">
        <div id="rev_slider_k_fullwidth_wrapper" class="rev_slider_wrapper fullwidth-container" style="padding:0px;">
            <div id="rev_slider_k_fullwidth" class="rev_slider fullwidthbanner" style="display:none;" data-version="5.1.4">
                <ul>
                    <li class="dark" data-transition="zoomout" data-slotamount="1" data-masterspeed="1500" data-thumb="/images/front/site/slider/rev/bg1-thumb.jpg" data-saveperformance="off" data-title="Fixed-Size Video">
                        <img src="/images/front/site/slider/rev/bg1.jpg" alt="citybg" data-lazyload="/images/front/site/slider/rev/bg1.jpg" data-bgposition="center top" data-scale="cover" data-bgrepeat="no-repeat">

                        <div class="tp-caption ltl tp-resizeme"
                            data-x="['left','left','center','center']" data-hoffset="['780','780','0','0']"
                            data-y="['top','top','bottom','bottom']" data-voffset="['100','100','0','0']"
                            data-transform_in="x:250;y:0;z:0;rotationZ:0;scaleX:1;scaleY:1;skewX:0;skewY:0;s:400;opacity:0;transformPerspective:200;transformOrigin:50% 0%;"
                            data-speed="400"
                            data-start="1000"
                            data-easing="easeOutQuad"
                            data-splitin="none"
                            data-splitout="none"
                            data-elementdelay="0.01"
                            data-endelementdelay="0.1"
                            data-endspeed="1000"
                            data-endeasing="Power4.easeIn"><img src="/images/front/site/slider/rev/anas.png" alt="imac"></div>

                        {{-- <div class="tp-caption ltl tp-resizeme"
                            data-x="['left','left','left','left']" data-hoffset="['15','15','180','0']"
                            data-y="['top','top','top','top']" data-voffset="['350','350','0','0']"
                            data-transform_in="x:0;y:100;z:0;rotationZ:0;scaleX:1;scaleY:1;skewX:0;skewY:0;s:400;opacity:0;transformPerspective:200;transformOrigin:50% 0%;"
                            data-speed="400"
                            data-start="1200"
                            data-easing="easeOutQuad"
                            data-splitin="none"
                            data-splitout="none"
                            data-elementdelay="0.01"
                            data-endelementdelay="0.1"
                            data-endspeed="1000"
                            data-endeasing="Power4.easeIn"><img src="/images/front/site/slider/rev/smkbisa.png" alt="iphone"></div>  --}}

                        <div class="tp-caption ltl tp-resizeme revo-slider-caps-text text-uppercase"
                            data-x="['left','left','center','center']" data-hoffset="['20','20','0','0']"
                            data-y="['top','top','top','top']" data-voffset="['165','165','120','40']"
                            data-transform_in="x:0;y:150;z:0;rotationZ:0;scaleX:1;scaleY:1;skewX:0;skewY:0;s:800;e:Power4.easeOutQuad;"
                            data-fontsize="['50','50','44','25']"
                            data-speed="800"
                            data-start="1000"
                            data-easing="easeOutQuad"
                            data-splitin="none"
                            data-splitout="none"
                            data-elementdelay="0.01"
                            data-endelementdelay="0.1"
                            data-endspeed="1000"
                            data-endeasing="Power4.easeIn" style="white-space: nowrap; color:rgb(73, 68, 68);">Welcome to</div>

                        <div class="tp-caption ltl tp-resizeme revo-slider-emphasis-text p-0 border-0"
                            data-x="['left','left','center','center']" data-hoffset="['17','17','0','0']"
                            data-y="['top','top','top','top']" data-voffset="['200','200','160','55']"
                            data-transform_in="x:0;y:150;z:0;rotationZ:0;scaleX:1;scaleY:1;skewX:0;skewY:0;s:800;e:Power4.easeOutQuad;"
                            data-fontsize="['56','56','50','35']"
                            data-speed="800"
                            data-start="1200"
                            data-easing="easeOutQuad"
                            data-splitin="none"
                            data-splitout="none"
                            data-elementdelay="0.01"
                            data-endelementdelay="0.1"
                            data-endspeed="1000"
                            data-endeasing="Power4.easeIn" style="white-space: nowrap; color:rgb(73, 68, 68);">SMKN 5 Telkom Banda Aceh</div>

                        <div class="tp-caption ltl tp-resizeme revo-slider-desc-text"
                            data-textAlign="['inherit', 'inherit', 'center', 'center']"
                            data-x="['left','left','center','center']" data-hoffset="['20','20','0','0']"
                            data-y="['top','top','top','top']" data-voffset="['280','280','245','130']"
                            data-width="['550','550','480','400']"
                            data-transform_in="x:0;y:150;z:0;rotationZ:0;scaleX:1;scaleY:1;skewX:0;skewY:0;s:800;e:Power4.easeOutQuad;"
                            data-speed="800"
                            data-start="1400"
                            data-easing="easeOutQuad"
                            data-splitin="none"
                            data-splitout="none"
                            data-elementdelay="0.01"
                            data-endelementdelay="0.1"
                            data-endspeed="1000"
                            data-endeasing="Power4.easeIn" style="white-space: normal; color:rgb(73, 68, 68);">Siap Kerja, Cerdas &amp; Kompetitif <br />Siap menyambut era revolusi industri 4.0</div>

                    </li>

                    <li data-transition="fade" data-slotamount="1" data-masterspeed="1500" data-thumb="/images/front/site/slider/rev/10-thumb.jpg" data-delay="15000" data-saveperformance="off" data-title="Unlimited Possibilities">
                        <img src="/images/front/site/slider/rev/10.jpg" alt="kenburns6" data-bgposition="center bottom" data-bgpositionend="center top" data-kenburns="on" data-duration="25000" data-ease="Linear.easeNone" data-scalestart="100" data-scaleend="140" data-rotatestart="0" data-rotateend="0" data-blurstart="0" data-blurend="0" data-offsetstart="0 0" data-offsetend="0 0" class="rev-slidebg" data-no-retina>

                        <div class="tp-caption ltl tp-resizeme revo-slider-emphasis-text p-0 border-0"
                            data-x="middle" data-hoffset="0"
                            data-y="top" data-voffset="220"
                            data-fontsize="['40','30','30','20']"
                            data-transform_in="x:0;y:150;z:0;rotationZ:0;scaleX:1;scaleY:1;skewX:0;skewY:0;s:800;e:Power4.easeOutQuad;"
                            data-speed="800"
                            data-start="1200"
                            data-easing="easeOutQuad"
                            data-splitin="none"
                            data-splitout="none"
                            data-elementdelay="0.01"
                            data-endelementdelay="0.1"
                            data-endspeed="1000"
                            data-endeasing="Power4.easeIn" style="z-index: 3; color: rgb(245, 241, 241); white-space: nowrap;">TEKNOLOGI INFORMASI DAN KOMUNIKASI</div>

                        <div class="tp-caption ltl tp-resizeme revo-slider-desc-text"
                            data-x="middle" data-hoffset="0"
                            data-y="top" data-voffset="320"
                            data-transform_in="x:0;y:150;z:0;rotationZ:0;scaleX:1;scaleY:1;skewX:0;skewY:0;s:800;e:Power4.easeOutQuad;"
                            data-speed="800"
                            data-lineheight="['30','30','34','26']"
                            data-width="['750','750','480','360']"
                            data-start="1400"
                            data-easing="easeOutQuad"
                            data-splitin="none"
                            data-splitout="none"
                            data-elementdelay="0.01"
                            data-endelementdelay="0.1"
                            data-endspeed="1000"
                            data-textAlign="center"
                            data-endeasing="Power4.easeIn" style="z-index: 3; color: rgb(245, 241, 241); max-width: 650px; white-space: normal;">Sekolah kami berkonsentrasi pada bidang Teknologi Informasi dan Komunikasi.</div>

                    </li>

                </ul>
            </div>
        </div>
    </div>
</section>
@endsection


@section('content')
<div class="fancy-title title-border">
    <h3><span>Berita</span></h3>
</div>
@if ($news->isEmpty())
<div class="style-msg alertmsg">
    <div class="sb-msg">
        <i class="icon-warning-sign"></i>
        <strong>Warning!</strong> Berita berlum tersedia.
    </div>
</div>
@else
<div id="posts" class="post-grid grid-container grid-3 clearfix" data-layout="fitRows">
    @foreach ($news as $news)
    <div class="entry clearfix">
        <div class="entry-image">
            <img class="image_fade" src="{{ $news->photoPath("medium") }}" alt="{{ $news->title }}" />
        </div>
        <div class="entry-title">
            <h2><a href="{{ route('site.news.show', $news->slug) }}">{{ $news->title }}</a></h2>
        </div>
        <ul class="entry-meta clearfix">
            <li><i class="icon-calendar3"></i> {{ $news->publishDate() }}</li>
            <li><i class="icon-user"></i> {{ $news->author->full_name }}</li>
        </ul>
        <div class="entry-content">
            <p>{!! $news->truncateContent() !!}</p>
            <a href="{{ route('site.news.show', $news->slug) }}" class="more-link">Selengkapnya</a>
        </div>
    </div>
    @endforeach

</div>
@endif

{{-- <div class="fancy-title title-border">
    <h3><span>Pengumuman</span></h3>
</div>
<div id="posts" class="events small-thumbs">

    <div class="entry clearfix">
        <div class="entry-c">
            <div class="entry-title">
                <h2><a href="#">Inventore voluptates velit totam ipsa tenetur</a></h2>
            </div>
            <ul class="entry-meta clearfix">
                <li><span class="badge badge-warning">Private</span></li>
                <li><a href="#"><i class="icon-time"></i> 11:00 - 19:00</a></li>
                <li><a href="#"><i class="icon-map-marker2"></i> Melbourne, Australia</a></li>
            </ul>
            <div class="entry-content">
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ratione, voluptatem, dolorem animi nisi autem blanditiis enim culpa reiciendis et explicabo tenetur voluptate rerum molestiae eaque possimus exercitationem eligendi fuga.</p>
                <a href="#" class="btn btn-danger">Read More</a>
            </div>
        </div>
    </div>

    <div class="entry clearfix">
        <div class="entry-c">
            <div class="entry-title">
                <h2><a href="#">Inventore voluptates velit totam ipsa tenetur</a></h2>
            </div>
            <ul class="entry-meta clearfix">
                <li><span class="badge badge-warning">Private</span></li>
                <li><a href="#"><i class="icon-time"></i> 11:00 - 19:00</a></li>
                <li><a href="#"><i class="icon-map-marker2"></i> Melbourne, Australia</a></li>
            </ul>
            <div class="entry-content">
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ratione, voluptatem, dolorem animi nisi autem blanditiis enim culpa reiciendis et explicabo tenetur voluptate rerum molestiae eaque possimus exercitationem eligendi fuga.</p>
                <a href="#" class="btn btn-danger">Read More</a>
            </div>
        </div>
    </div>

    <div class="entry clearfix">
        <div class="entry-c">
            <div class="entry-title">
                <h2><a href="#">Inventore voluptates velit totam ipsa tenetur</a></h2>
            </div>
            <ul class="entry-meta clearfix">
                <li><span class="badge badge-warning">Private</span></li>
                <li><a href="#"><i class="icon-time"></i> 11:00 - 19:00</a></li>
                <li><a href="#"><i class="icon-map-marker2"></i> Melbourne, Australia</a></li>
            </ul>
            <div class="entry-content">
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ratione, voluptatem, dolorem animi nisi autem blanditiis enim culpa reiciendis et explicabo tenetur voluptate rerum molestiae eaque possimus exercitationem eligendi fuga.</p>
                <a href="#" class="btn btn-danger">Read More</a>
            </div>
        </div>
    </div>

</div> --}}
@endsection