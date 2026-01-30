@extends('layouts.defaultadminheader')
@section('content')
    <main class="container mt-6">

        <div class="row mb-4 justify-content-center">

            <!-- ================= Recent Users ================= -->
            <div class="col-lg-6 col-md-6 mb-4 mt-5">
                <div class="card">

                    <div class="card-header pb-0 text-center">
                        <h6>Recent Users</h6>
                    </div>

                    <div class="card-body px-0 pb-2">
                        <div class="table-responsive">
                            <table class="table align-items-center mb-0">
                                <thead>
                                    <tr>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Sr No.</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Image
                                        </th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Name</th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Email</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @if ($users->count() > 0)
                                        @foreach ($users as $sr => $users)
                                            <tr class="table-row-gap">
                                                <td class='align-middle text-center text-sm'>{{ $sr + 1 }}</td>
                                                <td class='align-middle'>
                                                   <div class='d-flex align-items-center'>
                                                       <img src='{{ $users->image }}' class='rounded-circle me-2' width='40' height='40' style='object-fit: cover;'>
                                                   </div>
                                                </td>
                                                <td class='align-middle text-center'>
                                                    <h6 class='mb-0 text-sm'>{{ $users->name }}</h6>
                                                </td>
                                                <td class='align-middle text-center'>
                                                    <h6 class='mb-0 text-sm'>{{ $users->email }}</h6>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-3">No Users found!</td>
                                        </tr>
                                    @endif
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ================= Recent Blogs ================= -->
            <div class="col-lg-6 col-md-6 mb-4 mt-5">
                <div class="card" style="min-height: 400px;">

                    <div class="card-header pb-0 text-center">
                        <h6>Recent Blogs</h6>
                    </div>

                    <div class="card-body px-3 pb-2">
                        <div class="table-responsive">
                            <table class="table align-items-center mb-0 table-gap">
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
                                            Created Date</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @if ($blogs->count() > 0)
                                        @foreach ($blogs as $sr => $blog)
                                            <tr class="table-row-gap">
                                                <td class='align-middle text-center text-sm'>{{ $sr + 1 }}</td>
                                                <td class='align-middle text-center'>
                                                    <h6 class='mb-0 text-sm'>{{ $blog->title }}</h6>
                                                </td>
                                                <td class='align-middle text-center text-sm'>
                                                    <span
                                                        class='text-secondary text-xs font-weight-bold'>{{ $blog->created_at->format('d M Y') }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-3">No blogs found!</td>
                                        </tr>
                                    @endif
                                </tbody>

                            </table>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </main>
@endsection
