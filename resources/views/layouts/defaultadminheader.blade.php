<!DOCTYPE html>

<head>
    @include('includes.head')
</head>

<body class="bg-gray-200">
    <header>
        @include('includes.adminheader')
    </header>
    <main>
        @yield('content')
    </main>
</body>

</html>
