<!DOCTYPE html>

<head>
    @include('includes.head')
</head>

<body id="page-top">
    <header>
        @include('includes.commonheader')
    </header>
    <main>
        @yield('content')
        @include('includes.commonfooter')
    </main>
</body>

</html>
