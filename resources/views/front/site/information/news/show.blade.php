@extends('layouts.site')

@section('pageTitle')
    <section id="page-title">
        <div class="container clearfix">
            <h1>Informasi</h1>
            <span>Berita</span>
        </div>
    </section>
@endsection

@section('content')
<div class="postcontent nobottommargin clearfix">

    <div class="single-post nobottommargin">

        <!-- Single Post
        ============================================= -->
        <div class="entry clearfix">

            <!-- Entry Title
            ============================================= -->
            <div class="entry-title">
                <h2>{{ $news->title }}</h2>
            </div><!-- .entry-title end -->

            <!-- Entry Meta
            ============================================= -->
            <ul class="entry-meta clearfix">
                <li><i class="icon-calendar3"></i> {{ $news->publishDate() }}</li>
                <li><a href="#"><i class="icon-user"></i> {{ $news->author->full_name }}</a></li>
                <li><i class="icon-folder-open"></i> {{ $news->showTags() }}</li>
                <li><a href="#"><i class="icon-eye"></i> {{ views($news)->count() }} kali</a></li>
            </ul><!-- .entry-meta end -->

            <!-- Entry Image
            ============================================= -->
            <div class="entry-image">
                <a href="#"><img src="{{ $news->photoPath("large") }}" alt="{{ $news->title }}"></a>
            </div><!-- .entry-image end -->

            <!-- Entry Content
            ============================================= -->
            <div class="entry-content notopmargin">
                <p>{!! $news->content !!}</p>
            </div>
        </div>

        <div class="heading heading-border heading-middle-border mb-1 mt-5">
            <h6>Bagikan link ke <strong>Media Sosial</strong></h6>
        </div>
        <div class="w-100 clearfix">
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ route('site.goto.link', $news->short->code) }}" title="Facebook">
                <i class="i-rounded icon-facebook-f" style="background-color:#4267B2"></i>
            </a>
            <a href="https://twitter.com/intent/tweet?url={{ route('site.goto.link', $news->short->code) }}" title="Twitter">
                <i class="i-rounded icon-twitter" style="background-color:#1DA1F2"></i>
            </a>
            <a href="https://wa.me/?text={{ route('site.goto.link', $news->short->code) }}" title="WhatsApp">
                <i class="i-rounded icon-whatsapp" style="background-color:#128C7E"></i>
            </a>
        </div>

    </div>

</div>

<div class="sidebar nobottommargin col_last clearfix">
    <div class="sidebar-widgets-wrap">

        <div class="widget clearfix">

            <h4>Terakhir dilihat</h4>
            <div id="post-list-footer">

                @foreach ($views as $view)
                    <div class="spost clearfix">
                        <div class="entry-image">
                            <a href="#" class="nobg"><img src="{{ $view->photoPath("small") }}" alt="{{ $view->title }}"></a>
                        </div>
                        <div class="entry-c">
                            <div class="entry-title">
                                <h4><a href="{{ route('site.news.show', $view->slug) }}">{{ $view->title }}</a></h4>
                            </div>
                            <ul class="entry-meta">
                                <li>{{ $view->publishDate() }}</li>
                            </ul>
                        </div>
                    </div>
                @endforeach

            </div>

        </div>

    </div>

</div>
@endsection
