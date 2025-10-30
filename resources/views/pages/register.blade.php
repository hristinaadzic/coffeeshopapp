@extends('layouts.layout')
@section('content')


    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card card-auth p-4 col-md-6 col-lg-5">
            <h2 class="text-center text-coffee mb-4"><i class="fa-solid fa-mug-saucer me-2"></i>REGISTER</h2>

            <form id="registerForm" method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label text-coffee">First name</label>
                    <input type="text" class="form-control" id="firstName" name="firstName">
                </div>
                <div class="mb-3">
                    <label for="name" class="form-label text-coffee">Last name</label>
                    <input type="text" class="form-control" id="lastName" name="lastName">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label text-coffee">Email</label>
                    <input type="email" class="form-control" id="email" name="email">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label text-coffee">Password</label>
                    <input type="password" class="form-control" id="password" name="password">
                </div>
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label text-coffee">Confirm password</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-coffee">Register</button>
                </div>
            </form>

            <div class="mt-3 text-center">
                <a href="{{ route('login') }}" class="text-coffee">Already have an account? Log in</a>
            </div>
        </div>
    </div>

@endsection
