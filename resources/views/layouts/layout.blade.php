<!DOCTYPE html>
<html lang="zxx" class="no-js">
    @include("fixed.head")
    <body class="{{ !request()->routeIs('home') ? 'with-fixed-header' : '' }}">
    @include("fixed.nav")

    @yield("content")

    @include("fixed.footer")
    @include("fixed.scripts")

    <x-popup />
    </body>
</html>
