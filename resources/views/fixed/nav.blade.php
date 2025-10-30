<header id="header" class="{{ !request()->routeIs('home') ? 'header-scrolled' : '' }}">
<div class="container">
        <div class="row align-items-center justify-content-between d-flex">
            <div id="logo">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('assets/img/logo.png') }}" alt="Logo" title="Logo" />
                </a>
            </div>
            <nav id="nav-menu-container">
                <ul class="nav-menu">
                    <li class="{{ request()->routeIs('home') ? 'menu-active' : '' }}">
                        <a href="{{ route('home') }}">Home</a>
                    </li>

                    <li class="{{ request()->routeIs('products.*') ? 'menu-active' : '' }}">
                        <a href="{{ route('products.index') }}">Products</a>
                    </li>

                    <li class="{{ request()->routeIs('reservations.create') ? 'menu-active' : '' }}">
                        @auth
                            <a href="{{ route('reservations.create') }}">Reserve Table</a>
                        @else
                            <a href="{{ route('login') }}">Reserve Table</a>
                        @endauth
                    </li>

                    <li class="{{ request()->routeIs('contact') ? 'menu-active' : '' }}">
                        <a href="{{ route('contact') }}">Contact</a>
                    </li>

                    @guest
                        <li><a href="{{ route('login') }}">Login</a></li>
                        @if (Route::has('register'))
                            <li><a href="{{ route('register') }}">Register</a></li>
                        @endif
                    @else
                        <li class="menu-has-children">
                            <a href="#">
                                {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
                            </a>
                            <ul>
                                <li>
                                    <a href="{{ route('reservations.index') }}">My Reservations</a>
                                </li>
                                <li>
                                    <a href="{{ route('cart.index') }}">Cart</a>
                                </li>
                                <li>
                                    <a href="{{ route('orders.index') }}">My Orders</a>
                                </li>
                                <li>
                                    <a href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        Logout
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    @endguest

                    @auth
                        @if(Auth::user()->role->name === 'admin')
                            <li class="{{ request()->routeIs('admin.dashboard') ? 'menu-active' : '' }}">
                                <a href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
                            </li>
                            <li class="{{ request()->routeIs('admin.categories.*') ? 'menu-active' : '' }}">
                                <a href="{{ route('admin.categories.index') }}">Manage Categories</a>
                            </li>
                            <li class="{{ request()->routeIs('admin.products.*') ? 'menu-active' : '' }}">
                                <a href="{{ route('admin.products.index') }}">Manage Products</a>
                            </li>
                            <li class="{{ request()->routeIs('admin.users.*') ? 'menu-active' : '' }}">
                                <a href="{{ route('admin.users.index') }}">Manage Users</a>
                            </li>
                            <li class="{{ request()->routeIs('admin.reservations.*') ? 'menu-active' : '' }}">
                                <a href="{{ route('admin.reservations.index') }}">All Reservations</a>
                            </li>
                            <li class="{{ request()->routeIs('admin.orders.*') ? 'menu-active' : '' }}">
                                <a href="{{ route('admin.orders.index') }}">All Orders</a>
                            </li>
                        @endif
                    @endauth


                </ul>
            </nav>
        </div>
    </div>
</header>
