@extends('layouts.defaultadminheader')
@section('content')
  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg mt-7">

        <div class="container-fluid py-5 d-flex justify-content-center align-items-center" style="min-height: 85vh;">
            <div class="card shadow-lg border-0 text-center"
                 style="max-width: 420px; width: 100%; border-radius: 20px; overflow: hidden;">
                <!-- Header Section -->
                <div class="card-header bg-gradient-dark text-white py-5 position-relative">
                    <h4 class="fw-bold mb-4 text-white">My Profile</h4>
                    @if(session('success'))
                        <div class="alert alert-success">
                        {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">
                        {{ session('error') }}
                        </div>
                    @endif

                    <img src="{{ asset($admin->image) }}"
                        class="rounded-circle shadow-sm mb-3"
                        width="110" height="110"
                        style="object-fit: cover; border: 4px solid #fff;">

                    {{-- <h5 class="fw-bold mb-0">{{ $user->name }}</h5> --}}
                </div>

                <!-- Body Section -->
                <div class="card-body py-4 px-4" style="background-color: #f9f9f9;">

                    <div class="mb-4">
                        <p class="mb-1 text-muted small">Name</p>
                        <h6 class="fw-semibold mb-0">{{ $admin->name }}</h6>
                    </div>

                    <div class="mb-4">
                        <p class="mb-1 text-muted small">Contact</p>
                        <h6 class="fw-semibold mb-0">{{ $admin->contact }}</h6>
                    </div>

                    <div class="d-flex justify-content-center gap-3 mt-3">
                        <a href="{{ route('userprofileedit') }}" class="btn btn-dark btn-sm px-4 shadow-sm">Edit Profile</a>
                        <a href="{{ route('userchangepassword') }}" class="btn btn-outline-primary btn-sm px-4 shadow-sm">
                            Change Password
                        </a>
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
