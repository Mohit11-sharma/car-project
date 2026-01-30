<style>
     .container{
        /* max-width: 1300px; */
         padding: 0px;
    }
    .newart{
        padding: 50px;
    }
</style>
<footer class=" text-lg-start text-white" style="background-color: #777779">
    <div>
        <section class="newart">
            <div class="row">
                <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-1">
                    <a class="navbar-brand" href="{{ route('home') }}">
                        <img src="{{ asset($logo->image ?? 'uploads/default-logo.png') }}" alt="logo"
                            style="height: 40px; width: auto; padding-bottom: 10px;">
                    </a>

                    <p>
                        Here you can use rows and columns to organize your footer
                        content. Lorem ipsum dolor sit amet, consectetur adipisicing
                        elit.
                    </p>
                </div>
                <hr class="w-100 clearfix d-md-none" />
                <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-1">
                    <h6 class="text-uppercase mb-2 font-weight-bold">About CarDekho</h6>
                    <p>
                        <a class="text-white">About</a>
                    </p>
                    <p>
                        <a class="text-white">Career With us</a>
                    </p>
                    <p>
                        <a class="text-white">Terms & Conditions</a>
                    </p>
                    <p>
                        <a class="text-white">Privacy Policy</a>
                    </p>
                </div>
                <hr class="w-100 clearfix d-md-none" />
                <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-1">
                    <h6 class="text-uppercase mb-2 font-weight-bold">
                        Connect With Us
                    </h6>
                    <p>
                        <a class="text-white">Feedback</a>
                    </p>
                    <p>
                        <a class="text-white">Contact Us</a>
                    </p>
                    <p>
                        <a class="text-white">Advertise with us</a>
                    </p>
                    <p>
                        <a class="text-white">Become a partner</a>
                    </p>
                </div>
                <hr class="clearfix d-md-none" />
                <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-1">
                    <h6 class="text-uppercase mb-2 font-weight-bold">Contact</h6>
                    <p><i class="fas fa-home mr-3"></i> India</p>
                    <p><i class="fas fa-envelope mr-3"></i> carsdekho@gmail.com</p>
                    <p><i class="fas fa-phone mr-3"></i> + 01 234 567 88</p>
                    <p><i class="fas fa-print mr-3"></i> + 01 234 567 89</p>
                </div>
            </div>
        </section>
        <hr class="my-3">
        <section class="p-3 pt-0">
            <div class="row d-flex align-items-center">
                <div class="col-md-7 col-lg-8 text-center text-md-start">
                    <div class="p-3">
                        © 2026 Copyright:
                        <a class="text-white" href="/">carsdekho.com</a>
                    </div>
                </div>
                <div class="col-md-5 col-lg-4 ml-lg-0 text-center text-md-end">
                    <a class="btn btn-outline-light btn-floating m-1" class="text-white" role="button"><i
                            class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-outline-light btn-floating m-1" class="text-white" role="button"><i
                            class="fab fa-twitter"></i></a>
                    <a class="btn btn-outline-light btn-floating m-1" class="text-white" role="button"><i
                            class="fab fa-google"></i></a>
                    <a class="btn btn-outline-light btn-floating m-1" class="text-white" role="button"><i
                            class="fab fa-instagram"></i></a>
                </div>
            </div>
        </section>
    </div>
</footer>
