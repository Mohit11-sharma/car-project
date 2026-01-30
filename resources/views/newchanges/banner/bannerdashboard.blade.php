@extends('layouts.defaultuserheader')
@section('content')
    <style>
        .message-box {
            position: fixed !important;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #4CAF50;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 16px;
            font-family: 'Poppins', sans-serif;
            text-align: center;
            width: auto;
            max-width: 300px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
            z-index: 999999 !important;
            opacity: 1;
            transition: opacity 0.6s ease;
        }

        .pagination {
            gap: 8px;
        }

        .pagination .small.text-muted {
            display: none !important;
        }

        .pagination .page-item.active .page-link {
            background-color: #2E2E32;
            /* Blue */
            color: #fff;
            border-color: #0d6efd;
        }

        div.pagination ul.pagination li:first-child,
        div.pagination ul.pagination li:last-child {
            display: none !important;
        }

        .pagination .page-link:focus {
            box-shadow: none !important;
            outline: none !important;
        }
    </style>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg mt-7">
        <div class="container-fluid py-2">
            <div class="row">
                <div class="col-12">

                    <div class="card my-4">

                        <!-- Card Header -->
                        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                            <div
                                class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 d-flex justify-content-between align-items-center px-3">
                                <h6 class="text-white text-capitalize mb-0">Banner Table</h6>
                                <a href="{{ route('bannerchange') }}"
                                    class="btn btn-sm mb-0 bg-gradient-light text-dark">Create Banner</a>
                            </div>
                        </div>
                        <!-- /Card Header -->

                        <!-- Card Body -->
                        <div class="card-body px-0 pb-2">
                            <div class="table-responsive p-0">
                                <table class="table align-items-center mb-0">
                                    @if (session('success'))
                                        <div class="message-box" id="messageBox">
                                            {{ session('success') }}
                                        </div>
                                    @endif

                                    <thead>
                                        <tr>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Sr No.</th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Banner Image</th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Created On</th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Modified On</th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @php $sr = $banners->firstItem(); @endphp
                                        @if ($banners->count() > 0)
                                            @foreach ($banners as $banner)
                                                <tr>
                                                    <td class='align-middle text-center text-sm'>{{ $sr++ }}</td>
                                                    <td class="align-middle text-center">
                                                        <img src="{{ asset($banner->image) }}" alt="Banner"
                                                            style="height:60px; width:auto; border-radius:6px;">
                                                    </td>

                                                    <td class='align-middle text-center'>
                                                        <span
                                                            class='text-secondary text-xs font-weight-bold'>{{ $banner->created_at->format('d M Y') }}
                                                        </span>
                                                    </td>

                                                    <td class='align-middle text-center'>
                                                        <span
                                                            class='text-secondary text-xs font-weight-bold'>{{ $banner->updated_at->format('d M Y') }}</span>
                                                    </td>

                                                    <td class='align-middle text-center'>
                                                        <div class='d-flex justify-content-center gap-2'>

                                                            <a href="{{ route('newchanges.banner.editbanner', $banner->id) }}"
                                                                class="btn btn-sm btn-outline-warning">Edit</a>


                                                            <form action="{{ route('banner.delete', $banner->id) }}"
                                                                method="POST"
                                                                onsubmit="return confirm('Are you sure you want to delete this Banner?');">
                                                                @csrf
                                                                <button type="submit"
                                                                    class="btn btn-sm btn-outline-danger">Delete</button>
                                                            </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-3">No Banners found!
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>

                                </table>
                                <div class="mt-3 d-flex justify-content-center pagination">
                                    {{ $banners->links('pagination::bootstrap-5') }}
                                </div>

                            </div>
                        </div>
                        <!-- /Card Body -->

                    </div>

                </div>
            </div>
        </div>
    </main>
    <script>
        setTimeout(() => {
            let box = document.getElementById('messageBox');
            if (box) {
                box.style.opacity = "0";
                setTimeout(() => box.remove(), 600);
            }
        }, 2500);
    </script>
@endsection
