@extends('layouts.defaultuserheader')

@section('content')
    <main class="main-content mt-0">
        <div class="page-header align-items-start min-vh-100">
            <span class="mask bg-gradient-dark opacity-6"></span>
            <div class="container my-auto">
                <div class="row mt-7">
                    <div class="col-lg-6 col-md-8 col-12 mx-auto">
                        <div class="card z-index-0 fadeIn3 fadeInBottom mt-5">

                            <!-- Card Header -->
                            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                                <div class="bg-gradient-dark shadow-dark border-radius-lg py-3 pe-1">
                                    <h4 class="text-white font-weight-bolder text-center mt-1 mb-0">
                                        Edit Your Car
                                    </h4>
                                </div>
                            </div>

                            <!-- Card Body -->
                            <div class="card-body">
                                <form action="{{ route('blog.update', $blog->id) }}" method="POST"
                                    enctype="multipart/form-data">

                                    @csrf

                                    <!-- Blog Title -->
                                    <div class="mb-3">
                                        <label for="title" class="form-label fw-bold">Car Name:</label>
                                        <input type="text" id="title" class="form-control" name="title"
                                            value="{{ old('title', $blog->title) }}" required>
                                        @error('title')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Blog Content -->
                                    <div class="mb-3">
                                        <label for="content" class="form-label fw-bold">Description:</label>
                                        <textarea id="content" class="form-control" name="content" rows="5"
                                            placeholder="Write your blog content here..." required>{!! old('content', $blog->content) !!}</textarea>
                                        @error('content')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Blog Status -->
                                    <div class="mb-3">
                                        <label for="status" class="form-label fw-bold">Car Status:</label>
                                        <select id="status" class="form-control" name="status" required>
                                            <option value="publish"
                                                {{ old('status', $blog->status) == 'publish' ? 'selected' : '' }}>Publish
                                            </option>
                                            <option value="draft"
                                                {{ old('status', $blog->status) == 'draft' ? 'selected' : '' }}>Draft
                                            </option>
                                        </select>
                                    </div>

                                    <!-- Blog Image -->
                                    <div class="mb-3">
                                        <label for="image" class="form-label fw-bold d-block mb-2">Featured Image:</label>
                                        <div class="border rounded-3 p-0"
                                            style="width:140px; height:140px; position:relative;">
                                            <img id="preview"
                                                src="{{ asset($blog->image ?? 'assets/defaultimages/3.jpg') }}"
                                                alt="Blog Image"
                                                style="width:100%; height:100%; object-fit:cover; border-radius:8px;">
                                            <label for="image"
                                                style="position:absolute; bottom:5px; right:5px; background:rgba(0,0,0,0.6); color:white; border-radius:20px; padding:5px; cursor:pointer;">
                                                <i class="bi bi-pencil"></i>
                                            </label>
                                        </div>
                                        <input type="file" id="image" name="image" class="form-control mt-3"
                                            accept="image/*" hidden>
                                        @error('image')
                                            <span class="text-danger d-block mt-2">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Submit Button -->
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

    <!-- JS for Image Preview -->
    <script>
        const imageInput = document.getElementById('image');
        const preview = document.getElementById('preview');

        imageInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                preview.src = URL.createObjectURL(file);
            }
        });
    </script>
@endsection
