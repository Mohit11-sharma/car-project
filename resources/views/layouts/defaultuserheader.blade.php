<!DOCTYPE html>

<head>
    @include('includes.head')
</head>

<body class="bg-gray-200">
    <header>
        @include('includes.userheader')
    </header>
    <main>
        @yield('content')
    </main>
</body>

</html>
