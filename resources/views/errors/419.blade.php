@extends('layouts.error')

@section('content')
    <div class="heading-block center">
        <div class="error404 center">419</div>
        <h3>URL TIDAK DIKENALI !</h3>
    </div>

    <p>ANDA HARUS KEMBALI KE HALAMAN UTAMA</p>

    <a href="{{ route('site.root') }}" class="btn btn-secondary topmargin-sm">&lArr; Kembali ke Beranda</a>
@endsection