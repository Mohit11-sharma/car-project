<nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background-color: #777779;">
    <div class="container" style="padding: 0px 10px;">
        <a class="navbar-brand" href="{{ route('home') }}"><img src="{{ asset($logo->image ?? 'uploads/default-logo.png') }}"
                alt="logo" style="width: auto; height: 30px;" /></a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive"
            aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            Menu
            <i class="fas fa-bars ms-1"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav text-uppercase ms-auto py-4 py-lg-0 align-items-lg-center">
                <form class="d-flex mx-lg-4 my-3 my-lg-0" role="search">
                <input class="form-control form-control-sm me-2"
                       type="search"
                       placeholder="Search..."
                       aria-label="Search">
                
                <li class="nav-item d-flex mt-lg-0 ms-lg-3">
                    <button class="btn btn-outline-light btn-sm me-2" type="submit">
                    Search
                </button>
                </li>
            </form>
                <li class="nav-item d-flex mt-2 mt-lg-0 ms-lg-3">
                    <a class="btn btn-warning btn-sm px-3 text-dark" href="/login">Login</a>
                    {{-- <a class="btn btn-warning btn-sm px-3 text-dark" href="/signup">Sign Up</a> --}}
                </li>
            </ul>
        </div>
    </div>
</nav>
