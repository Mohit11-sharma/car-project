@extends('layouts.defaultadminheader')

@section('content')
<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg mt-7">

    <div class="container-fluid py-2">
        <div class="row">
            <div class="col-12">
                <div class="card my-4">

                    <!-- Header -->
                    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                        <div
                            class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 d-flex justify-content-between align-items-center px-3">
                            <h5 class="text-white text-center text-capitalize mb-0 w-100">
                                User Blog View Page
                            </h5>
                        </div>
                    </div>

                    <!-- Body -->
                    <div class="card-body px-0 pb-2" style="margin-top: -20px;">
                        <div class="container my-5">
                            <div class="row justify-content-center align-items-start">

                                <!-- Blog Image -->
                                <div class="col-12 col-lg-6 d-flex justify-content-center mb-3">
                                    <div style="width:100%; max-width:400px; border-radius:20px; border:2px solid #42424a; overflow:hidden;">
                                        <img src="{{ asset($blog->image) }}" class="img-fluid">
                                    </div>
                                </div>

                                <!-- Blog Content -->
                                <div class="col-lg-6 d-flex flex-column">
                                    <h4 class="fw-bold mt-2">{{ $blog->title }}</h4>

                                    <small class="text-muted">
                                        Published on: {{ $blog->updated_at->format('d M Y') }}
                                    </small><br>

                                    <small class="text-muted">
                                        Status: {{ ucfirst($blog->status) }}
                                    </small>

                                    <div class="mt-3" style="background:#f9f9f9; padding:20px; border-radius:10px;">
                                        {!! $blog->content !!}
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- Back Button -->
                        <div class="mt-3 text-center">
                            <a href="{{ route('adminblogaction.allblog') }}"
                               class="btn btn-outline-dark btn-sm">← Back</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</main>
@endsection
