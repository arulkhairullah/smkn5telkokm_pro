@extends('layouts.site')

@section('pageTitle')
    <section id="page-title">
        <div class="container clearfix">
            <h1>Informasi</h1>
            <span>Peta Situs (sitemap)</span>
        </div>
    </section>
@endsection

@section('content')

<div class="col_full nobottommargin">

    <h3>Halaman</h3>

    <ul class="iconlist nobottommargin">
        <li><i class="icon-file-alt"></i><a href="{{ route('site.home') }}">Beranda</a></li>
        <li><i class="icon-file-alt"></i><a href="#">Profil</a>
            <ul>
                <li><i class="icon-file-alt"></i><a href="{{ route('site.profile.school') }}">Sekolah</a></li>
                <li><i class="icon-file-alt"></i><a href="{{ route('site.profile.organization') }}">Struktur Organisasi</a></li>
            </ul>
        </li>
        <li><i class="icon-file-alt"></i><a href="#">Bagian</a>
            <ul>
                <li><i class="icon-file-alt"></i><a href="{{ route('site.administration.index') }}">Tata Usaha</a></li>
                <li><i class="icon-file-alt"></i><a href="{{ route('site.curriculum.index') }}">Kurikulum</a></li>
                <li><i class="icon-file-alt"></i><a href="{{ route('site.student.index') }}">Kesiswaan</a></li>
                <li><i class="icon-file-alt"></i><a href="{{ route('site.facility.index') }}">Sarana & Prasarana</a></li>
                <li><i class="icon-file-alt"></i><a href="{{ route('site.relation.index') }}">Humas</a></li>
            </ul>
        </li>
        <li><i class="icon-file-alt"></i><a href="#">Keahlian</a>
            <ul>
                <li><i class="icon-file-alt"></i><a href="{{ route('site.vocational.tja') }}">Teknik Jaringan Akses</a></li>
                <li><i class="icon-file-alt"></i><a href="{{ route('site.vocational.rpl') }}">Rekayasa Perangkat Lunak</a></li>
                <li><i class="icon-file-alt"></i><a href="{{ route('site.vocational.mm') }}">Multimedia</a></li>
            </ul>
        </li>
        <li><i class="icon-file-alt"></i><a href="#">Informasi</a>
            <ul>
                <li><i class="icon-file-alt"></i><a href="{{ route('site.news.index') }}">Berita</a></li>
                <li><i class="icon-file-alt"></i><a href="{{ route('site.announcement.index') }}">Pengumuman</a></li>
                <li><i class="icon-file-alt"></i><a href="{{ route('site.sitemap.index') }}">Peta Situs</a></li>
                <li><i class="icon-file-alt"></i><a href="{{ route('site.related_link.index') }}">Link Terkait</a></li>
                <li><i class="icon-file-alt"></i><a href="{{ route('site.faq.index') }}">FAQ</a></li>
            </ul>
        </li>
        <li><i class="icon-file-alt"></i><a href="{{ route('site.contact') }}">Kontak</a></li>
    </ul>

</div>

@endsection
