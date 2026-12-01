@extends('layouts.site')

@section('pageTitle')
    <section id="page-title">
        <div class="container clearfix">
            <h1>Bagian</h1>
            <span>Tata Usaha</span>
        </div>
    </section>
@endsection

@section('content')
<div class="sidebar nobottommargin clearfix">
    @include('front.site.unit.administration._sidebar')
</div>
<div class="postcontent nobottommargin col_last clearfix">

    <ul class="portfolio-filter clearfix" data-container="#portfolio">
        <li class="activeFilter"><a href="#" data-filter="*">Semua</a></li>
        <li><a href="#" data-filter=".pf-icons">Normatif</a></li>
        <li><a href="#" data-filter=".pf-illustrations">Adaptif</a></li>
        <li><a href="#" data-filter=".pf-uielements">Produktif</a></li>
    </ul>

</div>
@endsection