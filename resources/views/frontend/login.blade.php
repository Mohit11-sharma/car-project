@extends('layouts.master')
@section('content')
    <main class="main-content mt-0">
        <div class="page-header align-items-center min-vh-100">
            <span class="mask bg-gradient-dark opacity-6"></span>

            <div class="container my-auto">
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-md-6 col-12">

                        <!-- Card -->
                        <div class="card shadow">
                            <div
                                class="card-header bg-gradient-dark d-flex justify-content-between align-items-center py-3 border-radius-lg">
                                <h4 class="text-white font-weight-bolder mb-0">Login</h4>
                                <a class="btn btn-warning btn-sm px-4 text-dark" href="/">Back</a>
                            </div>


                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif
                            @if (session('msg'))
                                <div class="alert alert-danger">
                                    {{ session('msg') }}
                                </div>
                            @endif
                            @if (session('error'))
                                <div class="alert alert-danger">
                                    {{ session('error') }}
                                </div>
                            @endif

                            <div class="card-body p-4">
                                <form role="form" class="text-start" action="{{ route('auth.verify') }}" method="POST">
                                    @csrf

                                    <!-- Email Field -->
                                    <div class="mb-3">
                                        <label for="email" class="form-label fw-bold">Email:</label>
                                        <input type="email" id="email" class="form-control" name="email"
                                            placeholder="Enter your email" value="{{ old('email') }}" required>
                                        @error('email')
                                            <span class="error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Password Field -->
                                    <div class="mb-3">
                                        <label for="password" class="form-label fw-bold">Password:</label>
                                        <input type="password" id="password" class="form-control" name="password"
                                            placeholder="Enter your password" required>
                                        @error('password')
                                            <span class="error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-dark w-100 py-2 mt-3">Login</button>
                                    </div>

                                    <!-- Sign Up Link -->
                                    <p class="mt-3 text-sm text-center">
                                        Don’t have an account?
                                        <a href="{{ route('signup') }}"
                                            class="text-primary text-decoration-none fw-bold">Sign up</a>
                                    </p>

                                </form>
                            </div>
                        </div>
                        <!-- End Card -->

                    </div>
                </div>
            </div>
        </div>
    </main>
    <script>
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(msg => {
                msg.style.opacity = "0";
                setTimeout(() => msg.remove(), 600);
            });
        }, 3000);
    </script>
@endsection
