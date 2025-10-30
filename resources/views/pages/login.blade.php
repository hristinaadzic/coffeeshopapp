@extends('layouts.layout')
@section('content')

{{--    <div id="login-popup"--}}
{{--         @if(session('login_error')) data-message="{{ session('login_error') }}" data-type="error" @endif--}}
{{--         @if(session('status')) data-message="{{ session('status') }}" data-type="success" @endif>--}}
{{--    </div>--}}

    <div class="container d-flex justify-content-center mb-5 align-items-center vh-100">
    <div class="card card-auth p-4 col-md-6 col-lg-5">
        <h2 class="text-center text-coffee mb-4"><i class="fa-solid fa-mug-saucer me-2"></i>LOGIN</h2>

        <form id="loginForm" method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label text-coffee">Email</label>
                <input type="email" class="form-control" id="email" name="email">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label text-coffee">Password</label>
                <input type="password" class="form-control" id="password" name="password">
            </div>
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-coffee">Log in</button>
            </div>
        </form>


        <div class="mt-3 text-center">
            <a href="{{ route('register') }}" class="text-coffee">You don't have an account? Register</a>
        </div>
    </div>
</div>

@endsection
