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
<div class="sidebar nobottommargin col_last clearfix">
    @include('front.site.information.news.shared._sidebar', ['views' => $views, 'tags' => $tags, 'archives' => $archives])
</div>

<div class="postcontent nobottommargin clearfix">

    <div class="fancy-title title-double-border">
        <h2>Berita dengan kategori <span> {{ $tag }} </span></h2>
    </div>
    @include('front.site.information.news.shared._content', ['allNews' => $allNews])

</div>
@endsection
