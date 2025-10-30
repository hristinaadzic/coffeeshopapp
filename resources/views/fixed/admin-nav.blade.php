<nav class="admin-sidebar bg-dark text-white p-3">
    <h3 class="text-center">Admin Panel</h3>
    <ul class="nav flex-column mt-4">
        <li class="nav-item"><a href="{{ route('admin.dashboard') }}" class="nav-link text-white">Dashboard</a></li>
        <li class="nav-item"><a href="{{ route('admin.products.index') }}" class="nav-link text-white">Products</a></li>
        <li class="nav-item"><a href="{{ route('admin.categories.index') }}" class="nav-link text-white">Categories</a></li>
        <li class="nav-item"><a href="{{ route('admin.users.index') }}" class="nav-link text-white">Users</a></li>
        <li class="nav-item"><a href="{{ route('admin.reservations.index') }}" class="nav-link text-white">Reservations</a></li>
        <li class="nav-item">
            <a class="dropdown-item" href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Logout
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>

        </li>
    </ul>
</nav>
