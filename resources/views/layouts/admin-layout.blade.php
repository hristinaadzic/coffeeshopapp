<!DOCTYPE html>
<html lang="en">
@include("fixed.admin-head")
<body>
<div class="admin-wrapper d-flex">
    @include("fixed.admin-nav")

    <main class="admin-content d-flex justify-content-center align-items-start flex-column p-4 flex-grow-1">
        <div class="container-fluid">
        @yield('content')
        </div>
    </main>
</div>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>
