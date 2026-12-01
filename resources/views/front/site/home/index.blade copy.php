@extends('layouts.site')

@section('slider')
    <section id="slider" class="slider-element slider-parallax swiper_wrapper full-screen clearfix" data-autoplay="7000" data-speed="650" data-loop="true">

        <div class="swiper-container swiper-parent">
            <div class="swiper-wrapper">
                <div class="swiper-slide dark" style="background-image: url('/images/front/site/slider/swiper/01.jpg');">
                    <div class="container clearfix">
                    </div>
                </div>
                <div class="swiper-slide dark" style="background-image: url('/images/front/site/slider/swiper/10.jpg');">
                    <div class="container clearfix">
                        <div class="slider-caption slider-caption-center">
                            <h2 data-animate="fadeInUp">TEKNOLOGI INFORMASI DAN KOMUNIKASI</h2>
                            <p class="d-none d-sm-block" data-animate="fadeInUp" data-delay="200">Sekolah kami berkonsentrasi pada bidang Teknologi Informasi dan Komunikasi.</p>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide dark" style="background-image: url('/images/front/site/slider/swiper/11.jpg');">
                    <div class="container clearfix">
                        <div class="slider-caption slider-caption-center">
                            <h2 data-animate="fadeInUp">BERGABUNGLAH BERSAMA KAMI</h2>
                            <p class="d-none d-sm-block" data-animate="fadeInUp" data-delay="200">Lebih dari 500 siswa kami telah bekerja pada berbagai perusahaan dan kantor</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="slider-arrow-left"><i class="icon-angle-left"></i></div>
            <div class="slider-arrow-right"><i class="icon-angle-right"></i></div>
            <div class="swiper-pagination"></div>
        </div>

    </section>
@endsection


@section('content')
<div class="fancy-title title-border">
    <h3><span>Berita</span></h3>
</div>
<div id="posts" class="post-grid grid-container grid-3 clearfix" data-layout="fitRows">

    <div class="entry clearfix">
        <div class="entry-image">
            <a href="/images/front/site/blog/full/17.jpg" data-lightbox="image"><img class="image_fade" src="/images/front/site/blog/grid/17.jpg" alt="Standard Post with Image"></a>
        </div>
        <div class="entry-title">
            <h2><a href="blog-single.html">This is a Standard post with a Preview Image</a></h2>
        </div>
        <ul class="entry-meta clearfix">
            <li><i class="icon-calendar3"></i> 10th Feb 2014</li>
            <li><a href="blog-single.html#comments"><i class="icon-comments"></i> 13</a></li>
            <li><a href="#"><i class="icon-camera-retro"></i></a></li>
        </ul>
        <div class="entry-content">
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ratione, voluptatem, dolorem animi nisi autem blanditiis enim culpa reiciendis et explicabo tenetur!</p>
            <a href="blog-single.html"class="more-link">Read More</a>
        </div>
    </div>

    <div class="entry clearfix">
        <div class="entry-image">
            <a href="/images/front/site/blog/full/17.jpg" data-lightbox="image"><img class="image_fade" src="/images/front/site/blog/grid/17.jpg" alt="Standard Post with Image"></a>
        </div>
        <div class="entry-title">
            <h2><a href="blog-single.html">This is a Standard post with a Preview Image</a></h2>
        </div>
        <ul class="entry-meta clearfix">
            <li><i class="icon-calendar3"></i> 10th Feb 2014</li>
            <li><a href="blog-single.html#comments"><i class="icon-comments"></i> 13</a></li>
            <li><a href="#"><i class="icon-camera-retro"></i></a></li>
        </ul>
        <div class="entry-content">
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ratione, voluptatem, dolorem animi nisi autem blanditiis enim culpa reiciendis et explicabo tenetur!</p>
            <a href="blog-single.html"class="more-link">Read More</a>
        </div>
    </div>

    <div class="entry clearfix">
        <div class="entry-image">
            <a href="/images/front/site/blog/full/17.jpg" data-lightbox="image"><img class="image_fade" src="/images/front/site/blog/grid/17.jpg" alt="Standard Post with Image"></a>
        </div>
        <div class="entry-title">
            <h2><a href="blog-single.html">This is a Standard post with a Preview Image</a></h2>
        </div>
        <ul class="entry-meta clearfix">
            <li><i class="icon-calendar3"></i> 10th Feb 2014</li>
            <li><a href="blog-single.html#comments"><i class="icon-comments"></i> 13</a></li>
            <li><a href="#"><i class="icon-camera-retro"></i></a></li>
        </ul>
        <div class="entry-content">
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ratione, voluptatem, dolorem animi nisi autem blanditiis enim culpa reiciendis et explicabo tenetur!</p>
            <a href="blog-single.html"class="more-link">Read More</a>
        </div>
    </div>

</div>

<div class="fancy-title title-border">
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

</div>
@endsection
