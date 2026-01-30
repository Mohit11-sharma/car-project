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
        .who-we-are {
            padding-bottom: 10px;
        }
    </style>
    <div class="who-we-are" style="background-color: #868689; padding-top: 90px;">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-12 mx-auto">
                    <h4>Related Blogs</h4>
                    <p class="comp paragraph pb-3">View all the related blogs from here</p>
                </div>
                @foreach ($blogs as $item)
                    <div class="col-lg-4 d-flex">
                        <div class="value-card w-100">

                            <div class="feature-image mb-3">
                                <a href="{{ route('blogs.show', $item->id) }}">
                                    <img src="{{ asset($item->image) }}" alt="verified">
                                </a>
                            </div>

                            <h6 class="text-body-emphasis mb-3">
                                {{ Str::limit($item->title, 75, '...') }}
                            </h6>

                            <p class="app-text">
                                {!! Str::limit(strip_tags($item->content), 120, '...') !!}
                            </p>

                            <div class="paperless-list-item mt-auto">
                                <img src="{{ asset('assets/img/calender.svg') }}" alt="check" class="list-icon">
                                <span>Uploaded on {{ $item->updated_at->format('d M Y') }}</span>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection

