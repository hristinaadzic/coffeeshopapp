<header id="header" id="home">
{{--    <div class="header-top">--}}
{{--        <div class="container">--}}
{{--            <div class="row justify-content-end">--}}
{{--                <div class="col-lg-8 col-sm-4 col-8 header-top-right no-padding">--}}
{{--                    <ul>--}}
{{--                        <li>--}}
{{--                            Mon-Fri: 8am to 2pm--}}
{{--                        </li>--}}
{{--                        <li>--}}
{{--                            Sat-Sun: 11am to 4pm--}}
{{--                        </li>--}}
{{--                        <li>--}}
{{--                            <a href="tel:(012) 6985 236 7512">(012) 6985 236 7512</a>--}}
{{--                        </li>--}}
{{--                    </ul>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
    <div class="container">
        <div class="row align-items-center justify-content-between d-flex">
            <div id="logo">
                <a href="{{route("home")}}"><img src="{{asset("assets/img/logo.png")}}" alt="" title="Logo" /></a>
            </div>
            <nav id="nav-menu-container">
                <ul class="nav-menu">
                    <li class="menu-active"><a href="{{route("home")}}">Home</a></li>
                    <li><a href="{{route("coffee")}}#">Coffee</a></li>
                    <li><a href="{{route("contact")}}">Contact</a></li>
                </ul>
            </nav>
        </div>
    </div>
</header>
