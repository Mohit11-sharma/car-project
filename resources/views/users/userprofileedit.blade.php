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
                                    Edit Your Profile
                                </h4>

                            </div>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('users.userupdate') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                {{-- Name --}}
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Name:</label>
                                    <input type="text" name="name" class="form-control"
                                           value="{{ old('name', $user->name) }}" required>
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- Contact --}}
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Contact No.:</label>
                                    <input type="text" name="contact" class="form-control"
                                           value="{{ old('contact', $user->contact) }}" required>
                                    @error('contact')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- Image --}}
                                <div class="mb-3">
                                    <label class="form-label fw-bold d-block mb-2">User Image:</label>

                                    <div class="border rounded-3 p-0"
                                         style="width:140px; height:140px; position:relative;">

                                        <img id="preview"
                                             src="{{ asset($user->image ?? 'assets/defaultimages/3.jpg') }}"
                                             style="width:100%; height:100%; object-fit:cover; border-radius:8px;">

                                        <label for="image" style="
                                            position:absolute;
                                            bottom:5px; right:5px;
                                            background:rgba(0,0,0,0.6);
                                            color:white;
                                            border-radius:20px;
                                            padding:5px;
                                            cursor:pointer;">
                                            <i class="bi bi-pencil"></i>
                                        </label>
                                    </div>

                                    <input type="file" name="image" id="image"
                                           class="form-control mt-3" accept="image/*" hidden>

                                    @error('image')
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

{{-- IMAGE PREVIEW SCRIPT --}}
<script>
document.getElementById('image').addEventListener('change', function(event) {
    let file = event.target.files[0];
    let preview = document.getElementById('preview');

    if (file) {
        preview.src = URL.createObjectURL(file);
    }
});
</script>
<script>
 setTimeout(() => {
    document.querySelectorAll('.alert').forEach(msg => {
        msg.style.opacity = "0";
        setTimeout(() => msg.remove(), 600);
    });
}, 3000);
</script>

@endsection
