@extends('layouts.master')
{{-- {{ dd($blog) }} --}}
@section('content')
    <style>
        .hero img {
            width: 100%;
            height: auto;
            object-fit: cover;
            border-radius: 10px;
        }

        .about-hero {
            background: #868689;
            padding: 150px 0 0px;

        }

        .about-hero h1 {
            color: #101828;
            font-weight: 600;
            font-size: 42px;
        }

        .about-hero p {
            color: #667085;
            font-weight: 400;
            size: 16px;
        }

        .who-we-are {
            padding: 40px 0;
            background-color: #868689;
        }

        .image-caption {
            margin-top: 12px;
            font-size: 400px;
            font-size: 14px;
            color: #475467;
        }

        .figure-link {
            text-decoration: underline;
            color: #475467;
        }

        .figure-link:hover {
            text-decoration: underline;
            color: #3FBB60;
        }

        .quote,
        .ql-editor blockquote {
            padding-left: 16px;
            font-style: italic;
            color: #101828;
            display: block;
            font-weight: 600;
            font-size: 24px;
            line-height: 36px;
            margin-bottom: 15px;
        }

        /* .quate-wrap,
                                .ql-editor blockquote,
                                .blockquote-footer {
                                    border-left: 3px solid #3FBB60;
                                } */

        .blockquote-footer {
            padding-top: 18px;
        }

        .quote p,
        .ql-editor p {
            font-weight: 400;
            font-size: 18px;
            line-height: 28px;
            margin-bottom: 18px;
            color: #101828;
        }

        .author-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .author-img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
        }

        .author-name {
            display: block;
            font-weight: 600;
            font-size: 16px;
            color: #000000;
        }

        .author-desc {
            font-weight: 400;
            font-size: 16px;
            color: #667085;
        }

        .blockquote-footer::before {
            content: "";
        }

        .paragraph {
            color: #667085;
        }

        .resource-list {
            padding-left: 25px;
            color: #667085;
            ;
        }

        .resource-list li {
            margin-bottom: 12px;
            line-height: 1;
        }

        .hero1 img {
            width: 100%;
            height: 560px;
            object-fit: cover;
            border-radius: 10px;
        }

        .qr-code {
            display: flex;
            justify-content: center;
            margin: 30px 0;
        }

        .qr-box {
            background: #ffffff;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .qr-box svg {
            width: 200px;
            height: 200px;
        }

        .qr-box p {
            margin-top: 12px;
            font-size: 14px;
            color: #555;
            font-weight: 500;
            letter-spacing: 0.5px;
        }
    </style>

    <!-- Blog Section 1-->
    <div class="about-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-9 mx-auto text-center">
                    <h1>{{ $blog->title }}</h1>
                    {{-- <p>{!! $blog->content !!}</p> --}}
                </div>
            </div>
        </div>
    </div>
    <!-- Blog  Section 2 -->
    <div class="who-we-are">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9 justify-content-center">
                    <div class="hero">
                        <img src="{{ asset($blog->image) }}" alt="feature image" />
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="who-we-are">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9 justify-content-center ql-editor">
                    {!! $blog->content !!}
                </div>
                <div class="qr-code">
                    <div class="qr-box">
                        {!! $qrCode !!}
                        <p>Scan to read the Car details</p>
                    </div>
                </div>
                <a class="btn btn-warning btn-sm px-4 text-dark w-30" href="{{ route('home') }}">Back</a>
            </div>
        </div>
    </div>
@endsection
