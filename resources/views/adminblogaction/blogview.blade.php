@extends('layouts.defaultadminheader')
@section('content')
    <style>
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
                                <h6 class="text-white text-capitalize mb-0">This User All Blogs View</h6>
                                <div class="d-flex">
                                    <a href="{{ route('admin.allusers') }}" class="btn btn-sm mb-0 bg-gradient-light text-dark">Back</a>
                                </div>
                            </div>
                        </div>
                        <!-- Card Body -->
                        <div class="card-body px-0 pb-2">
                            <div class="table-responsive p-0">
                                <table class="table align-items-center mb-0">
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
                                                Created On</th>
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
                                                    <td class="align-middle text-center text-sm">
                                                        {{ $sr++ }}
                                                    </td>

                                                    <td class="align-middle text-center">
                                                        <h6 class="mb-0 text-sm">{{ $blog->title }}</h6>
                                                    </td>

                                                    <td class="align-middle text-center text-sm">
                                                        <span class="badge badge-sm {{ $status }}">
                                                            {{ $blog->status }}
                                                        </span>
                                                    </td>

                                                    <td class="align-middle text-center">
                                                        <span class="text-secondary text-xs font-weight-bold">
                                                            {{ $blog->created_at->format('d M Y') }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="6" class="text-center text-secondary">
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
@endsection
