@extends('layouts.login')

@section('content')
<form class="login100-form validate-form" action="{{ route('login') }}" method="POST">
    <span class="login100-form-title p-b-26">
        <img alt="Porto" width="100" height="100" src="/images/front/site/logo/Logo_SMKN5_Banda_Aceh.png">
    </span>
    
    @if ($errors->has('username') || $errors->has('password'))
        <div class="text-center">
            <div class="alert alert-danger">Username atau Password salah ketik!</div>
        </div>
    @endif

    <div class="wrap-input100 validate-input" data-validate = "Masukkan username">
        @csrf
        <input class="input100" type="text" name="username">
        <span class="focus-input100" data-placeholder="Username"></span>
    </div>

    <div class="wrap-input100 validate-input" data-validate="Masukkan password">
        <span class="btn-show-pass">
            <i class="zmdi zmdi-eye"></i>
        </span>
        <input class="input100" type="password" name="password">
        <span class="focus-input100" data-placeholder="Password"></span>
    </div>

    <div class="container-login100-form-btn">
        <div class="wrap-login100-form-btn">
            <div class="login100-form-bgbtn"></div>
            <button type="submit" class="login100-form-btn">Login</button>
        </div>
    </div>
</form>
@endsection
