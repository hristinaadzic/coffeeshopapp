@extends('layouts.layout')
@section('content')


    <div class="container d-flex justify-content-center align-items-center vh-100 mt-5">
        <div class="card card-auth p-4 col-md-6 col-lg-5">
            <h2 class="text-center text-coffee mb-4">Dobrodošli u Kafeteriju</h2>

            <!-- Tabs za Login/Registraciju -->
            <ul class="nav nav-tabs mb-3" id="authTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login" type="button" role="tab">
                        <i class="fa-solid fa-mug-saucer me-2"></i>Login
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="register-tab" data-bs-toggle="tab" data-bs-target="#register" type="button" role="tab">
                        <i class="fa-solid fa-mug-saucer me-2"></i>Registracija
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="authTabContent">
                <!-- LOGIN TAB -->
                <div class="tab-pane fade show active" id="login" role="tabpanel">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label text-coffee">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label text-coffee">Lozinka</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-coffee">Prijavi se</button>
                        </div>
                    </form>
                </div>

                <!-- REGISTER TAB -->
                <div class="tab-pane fade" id="register" role="tabpanel">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label text-coffee">Ime</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email_reg" class="form-label text-coffee">Email</label>
                            <input type="email" class="form-control" id="email_reg" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password_reg" class="form-label text-coffee">Lozinka</label>
                            <input type="password" class="form-control" id="password_reg" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label text-coffee">Potvrdi lozinku</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-coffee">Registruj se</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
