@extends('layouts.master')
@section('title')
    Blog
@endsection

@section('content')
    <style>
        .value-card {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .feature-image img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
            border-radius: 8px;
        }

        .paperless-list-item {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: auto;
        }


        .value-card p {
            color: #383b44;
            font-size: 16px;
            line-height: 24px;
            font-weight: 400;
        }

        .paperless-list-item span {
            font-size: 14px;
            color: #383b44;
            font-weight: 400;
        }

        .text-body-emphasis {
            padding-left: 0px;

        }

        .paperless-list-item span {
            flex: none;
        }


        .pagination-wrap {
            display: block;
            width: 100%;
            margin: 0 auto 15px;
            /* border-top: 1px solid #DEE2E6; */
        }

        .who-we-are {
            padding-bottom: 10px;
        }


        .pagination {
            gap: 8px;
            --bs-pagination-padding-x: 1.30rem;
            --bs-pagination-padding-y: 0.75rem;
            --bs-pagination-font-size: 1.1rem;
            --bs-pagination-bg: none;
            --bs-pagination-border-radius: 10px;
            display: flex;
            padding-left: 0;
            list-style: none;
        }

        .pagination .page-item>.page-link {
            border-radius: 10px;
            border: none;
            font-weight: 700;
            color: #475467;
        }
    </style>
    <div style="background-color: #868689; padding: 90px 0; border-bottom: 1px solid;">
    <div class="container text-center">
        <h1>Blogs</h1>
        <p>
            Welcome to <strong>Your Blog Name</strong>, a platform where knowledge and creativity meet.
            Our goal is to share useful and easy-to-understand content for everyone.
        </p>
    </div>
</div>
    <!-- Blog  Section 2 -->
    <div class="who-we-are" style="background-color: #868689; padding-top: 30px;">
        <div class="container">
            <div class="row g-4">
                @foreach ($blogs as $blog)
                    <div class="col-lg-4 d-flex">
                        <div class="value-card w-100">

                            <div class="feature-image mb-3">
                                <a href="{{ route('blogs.show', $blog->id) }}">
                                    <img src="{{ asset($blog->image) }}" alt="verified">
                                </a>
                            </div>

                            <h6 class="text-body-emphasis mb-3">
                                {{ Str::limit($blog->title, 75, '...') }}
                            </h6>

                            <p class="app-text">
                                {!! Str::limit(strip_tags($blog->content), 120, '...') !!}
                            </p>

                            <div class="paperless-list-item mt-auto">
                                <img src="{{ asset('assets/img/calender.svg') }}" alt="check" class="list-icon">
                                <span>Uploaded on {{ $blog->updated_at->format('d M Y') }}</span>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="pagination-wrap container">
            <nav aria-label="Page navigation example justify-content-between">
                <div class="mt-3 d-flex justify-content-center pagination">
                    {{ $blogs->links('pagination::bootstrap-4') }}
                </div>
            </nav>
        </div>
    </div>
@endsection
