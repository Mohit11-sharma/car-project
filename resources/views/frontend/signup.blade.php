@extends('layouts.master')
@section('content')
    <div class="page-header align-items-center min-vh-100">
        <span class="mask bg-gradient-dark opacity-6"></span>
        <div class="container my-auto">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8 col-12">
                    <!-- Card -->
                    <div class="card shadow-lg">
                        <div
                            class="card-header bg-gradient-dark d-flex justify-content-between align-items-center py-3 border-radius-lg">
                            <h4 class="text-white fw-bold mb-0">Create Your Account</h4>
                            <a class="btn btn-warning btn-sm px-4 text-dark" href="/">Back</a>
                        </div>

                        <div class="card-body p-4">
                            <form role="form" class="text-start" action="{{ route('auth.register') }}" method="POST">
                                @csrf

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label fw-bold">Name:</label>
                                        <input type="text" id="name" class="form-control" name="name"
                                            placeholder="Enter your name" value="{{ old('name') }}" required>
                                        @error('name')
                                            <span class="error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="email" class="form-label fw-bold">Email:</label>
                                        <input type="email" id="email" class="form-control" name="email"
                                            placeholder="Enter your email" value="{{ old('email') }}" required>
                                        @error('email')
                                            <span class="error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="contact" class="form-label fw-bold">Contact no:</label>
                                        <input type="tel" id="contact" class="form-control" name="contact"
                                            placeholder="Enter your Contact no" value="{{ old('contact') }}" required>
                                        @error('contact')
                                            <span class="error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="password" class="form-label fw-bold">Password:</label>
                                        <input type="password" id="password" class="form-control" name="password"
                                            placeholder="Enter your Password" value="{{ old('password') }}" required>
                                        @error('password')
                                            <span class="error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="confirmpassword" class="form-label fw-bold">Confirm Password:</label>
                                        <input type="password" id="confirmpassword" class="form-control"
                                            name="password_confirmation" placeholder="Enter your confirm password"
                                            value="{{ old('confirmpassword') }}" required>
                                        @error('confirmpassword')
                                            <span class="error">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn btn-dark w-100 py-2 mt-4">Sign Up</button>
                                </div>

                                <p class="mt-3 text-sm text-center">
                                    Already have an account?
                                    <a href="{{ route('login') }}"
                                        class="text-primary text-decoration-none fw-bold">Login</a>
                                </p>
                            </form>
                        </div>
                    </div>
                    <!-- End Card -->
                </div>
            </div>
        </div>
    </div>
@endsection
