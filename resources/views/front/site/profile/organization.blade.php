@extends('layouts.site')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('/css/front/site/getorgchart/getorgchart.css') }}" />
@endsection

@section('js')
<script type="text/javascript" src="{{ asset('/js/front/site/getorgchart/getorgchart.js') }}"></script>
@endsection

@section('bottomJS')
<script type="text/javascript" src="{{ asset('/js/front/site/custom/profile.organization.js') }}"></script>
@endsection

@section('pageTitle')
    <section id="page-title">
        <div class="container clearfix">
            <h1>Profil</h1>
            <span>Struktur Organisasi</span>
        </div>
    </section>
@endsection

@section('content')
<div id="profile-organization" class="col_full">
    <div class="fancy-title title-center nobottommargin">
        <h3>STRUKTUR ORGANISASI</h3>
    </div>
    <div class="fancy-title title-center">
        <h3><span>SMK NEGERI 5 TELKOM BANDA ACEH</span></h3>
    </div>

    <div id="people"></div>
</div>
@endsection