@extends('layouts.defaultuserheader')
@section('content')
    <main class="main-content mt-0">
        <div class="page-header min-vh-100 align-items-start">
            <span class="mask bg-gradient-dark opacity-6"></span>
            <div class="container my-auto">
                <div class="row justify-content-center mt-7">
                    <div class="col-lg-4 col-md-8 col-12">
                        <div class="card z-index-0 fadeIn3 fadeInBottom">

                            <!-- Card Header -->
                            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                                <div class="bg-gradient-dark shadow-dark border-radius-lg py-3 pe-1">
                                    <h4 class="text-white font-weight-bolder text-center mt-1 mb-0">Create Car</h4>
                                </div>
                            </div>

                            <!-- Card Body -->
                            <div class="card-body">
                                <form id="blogForm" role="form" class="text-start"
                                    action="{{ route('blog.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <!-- Blog Title -->
                                    <div class="mb-3">
                                        <label for="title" class="form-label fw-bold">Car name:</label>
                                        <input type="text" id="title" class="form-control" name="title"
                                            placeholder="Enter Car Name" value="{{ old('title') }}" required>
                                        @error('title')
                                            <span class="error text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Blog Content -->
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Description:</label>
                                        <div id="editor" style="height: 250px;"></div>

                                        <input type="hidden" name="content" id="content" value="{!! old('content') !!}">
                                        @error('content')
                                            <span class="error text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Featured Image -->
                                    <div class="mb-3">
                                        <label for="image" class="form-label fw-bold">Featured Image:</label>
                                        <input type="file" id="image" class="form-control" name="image"
                                            accept="image/*" required>
                                        @error('image')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Buttons -->
                                    <div class="d-flex justify-content-between mt-4">
                                        <button type="submit" name="publish"
                                            class="btn btn-dark px-4 py-2">Publish</button>
                                        <button type="submit" name="draft" class="btn btn-outline-primary px-4 py-2">Save
                                            as Draft</button>
                                    </div>

                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
 <script>
    var quill = new Quill('#editor', {
        theme: 'snow',
        // placeholder: 'Write your blog content here...',
        modules: {
            toolbar: [
                [{ header: [1, 2, 3, false] }],
                ['bold', 'italic', 'underline'],
                ['blockquote'],
                [{ list: 'ordered' }, { list: 'bullet' }],
                ['link', 'image'],
                ['clean']
            ]
        }
    });

    // typing ke saath hi hidden input save
    quill.on('text-change', function () {
        document.getElementById('content').value = quill.root.innerHTML;
    });

    // old value support (validation fail ke baad)
    // @if(old('content'))
    //     quill.root.innerHTML = `{!! old('content') !!}`;
    //     document.getElementById('content').value = `{!! old('content') !!}`;
    // @endif
</script>

@endsection
