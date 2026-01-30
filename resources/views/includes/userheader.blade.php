  <div class="container position-sticky z-index-sticky top-0">
      <div class="row">
          <div class="col-12">
              <nav
                  class="navbar navbar-expand-lg blur border-radius-xl top-0 z-index-3 shadow position-absolute my-3 py-2 start-0 end-0 mx-4">
                  <div class="container-fluid ps-2 pe-0">
                      <a class="navbar-brand font-weight-bolder ms-lg-0 ms-3 "><img
                              src="{{ asset($logo->image ?? 'uploads/default-logo.png') }}" alt="logo"
                              style="width: auto; height: 30px;" />
                      </a>
                      <button class="navbar-toggler shadow-none ms-2" type="button" data-bs-toggle="collapse"
                          data-bs-target="#navigation" aria-controls="navigation" aria-expanded="false"
                          aria-label="Toggle navigation">
                          <span class="navbar-toggler-icon mt-2">
                              <span class="navbar-toggler-bar bar1"></span>
                              <span class="navbar-toggler-bar bar2"></span>
                              <span class="navbar-toggler-bar bar3"></span>
                          </span>
                      </button>

                      <div class="collapse navbar-collapse" id="navigation">
                          <ul class="navbar-nav mx-auto">
                              <li class="nav-item">
                                  <a class="nav-link d-flex align-items-center me-2 active" aria-current="page"
                                      href="{{ route('userblog.userdashboard') }}">All Cars</a>
                              </li>
                              {{-- <li class="nav-item">
                                  <a class="nav-link me-2" href="{{ route('userprofile') }}">Profile</a>
                              </li> --}}
                              <li class="nav-item">
                                  <a class="nav-link me-2" href="{{ route('logo') }}">Change Logo</a>
                              </li>
                              {{-- <li class="nav-item">
                                  <a class="nav-link me-2" href="{{ route('bannerchange') }}">Change Banner</a>
                              </li> --}}
                              <li class="nav-item">
                                  <a class="nav-link me-2" href="{{ route('bannermade') }}">Banner</a>
                              </li>
                              <li class="nav-item">
                                  <a class="nav-link me-2"
                                      href="{{ route('logout') }}"onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                                  <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                      @csrf
                                  </form>
                              </li>
                          </ul>
                      </div>
                  </div>
              </nav>
          </div>
      </div>
  </div>
