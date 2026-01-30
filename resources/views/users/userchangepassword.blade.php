@extends('layouts.defaultuserheader')
@section('content')

<main class="main-content mt-0">

    <div class="page-header align-items-start min-vh-100">
        <span class="mask bg-gradient-dark opacity-6"></span>

        <div class="container my-auto">
            <div class="row mt-8">
                <div class="col-lg-4 col-md-8 col-12 mx-auto">

                    <div class="card z-index-0 fadeIn3 fadeInBottom">

                        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                            <div class="bg-gradient-dark shadow-dark border-radius-lg py-3 pe-1">
                                <h4 class="text-white font-weight-bolder text-center mt-1 mb-0">
                                    Change Your Password
                                </h4>

                            </div>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('password.update') }}" method="POST">
                                @csrf

                                {{-- Name --}}
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Current Password:</label>
                                    <input type="password" name="current_password" class="form-control" placeholder="Current Password"
                                           required>
                                    @error('current_password')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- Contact --}}
                                <div class="mb-3">
                                    <label class="form-label fw-bold">New Password:</label>
                                    <input type="password" name="new_password" class="form-control" placeholder="New Password" required>
                                    @error('new_password')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Confirm Password:</label>
                                    <input type="password" name="new_password_confirmation" class="form-control" placeholder="Confirm Password" required>
                                    @error('confirm_password')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- Submit --}}
                                <div class="text-center">
                                    <button type="submit" class="btn btn-dark w-100 py-2 mt-3">Update</button>
                                </div>

                            </form>

                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>

</main>

@endsection
