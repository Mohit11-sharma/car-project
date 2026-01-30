@extends('layouts.defaultadminheader')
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
                                class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 d-flex justify-content-center align-items-center px-3">
                                <h6 class="text-white mb-0">Blog Table</h6>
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
                                                Title</th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Status</th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Created By</th>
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
                                        @php $sr = $blogs->firstItem(); @endphp
                                        @if ($blogs->count() > 0)
                                            @foreach ($blogs as $blog)
                                            @php
                                                    $status =
                                                        $blog->status === 'publish'
                                                            ? 'bg-gradient-primary'
                                                            : 'bg-gradient-secondary';
                                                @endphp
                                                <tr>
                                                    <td class="align-middle text-center text-sm">{{ $sr++ }}</td>

                                                    <td class="align-middle text-center">
                                                        <h6 class="mb-0 text-sm">{{ $blog->title }}</h6>
                                                    </td>

                                                    <td class="align-middle text-center">
                                                        <span class="badge badge-sm {{ $status }}">
                                                            {{ $blog->status }}
                                                        </span>
                                                    </td>

                                                    <td class="align-middle text-center">
                                                        <h6 class="mb-0 text-sm">{{ $blog->user->email }}</h6>
                                                    </td>

                                                    <td class="align-middle text-center">
                                                        <h6 class="mb-0 text-sm">{{ $blog->created_at->format('d M Y') }}</h6>
                                                    </td>
                                                    <td class="align-middle text-center">
                                                        <h6 class="mb-0 text-sm">{{ $blog->updated_at->format('d M Y') }}</h6>
                                                    </td>

                                                    <td class="text-center">
                                                        <div class="d-flex justify-content-center gap-2">

                                                            <a href="{{ route('oneblogview',['id' => $blog->id]) }}"
                                                                class="btn btn-sm btn-outline-info px-3 py-1">
                                                                View
                                                            </a>

                                                            <form action="{{ route('oneblogdelete',['id' => $blog->id]) }}" method="POST"
                                                                onsubmit="return confirm('Are you sure you want to delete this blog?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="btn btn-sm btn-outline-danger px-3 py-1">
                                                                    Delete
                                                                </button>
                                                            </form>

                                                        </div>
                                                    </td>


                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="7" class="text-center text-muted py-3">
                                                    No blogs found!
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>


                                </table>
                                <div class="mt-3 d-flex justify-content-center pagination">
                                    {{ $blogs->links('pagination::bootstrap-5') }}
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
            document.querySelectorAll('.message-box').forEach(msg => {
                msg.style.opacity = "0";
                setTimeout(() => msg.remove(), 600);
            });
        }, 3000);
    </script>
@endsection
