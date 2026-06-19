@extends('layouts.user_layout')
@section('content')
    <!-- Slider Section -->
    <section id="slider" class="slider section dark-background">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="swiper init-swiper">

                <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": "auto",
              "centeredSlides": true,
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              },
              "navigation": {
                "nextEl": ".swiper-button-next",
                "prevEl": ".swiper-button-prev"
              }
            }
          </script>

                <div class="swiper-wrapper">

                    @if ($sliders->isNotEmpty())
                        @foreach ($sliders as $index => $row)
                            <div class="swiper-slide"
                                style="background-image: url('{{ asset('uploads/blog/' . $row->image) }}');">
                                <div class="content">
                                    <h2><a href="{{ route('user.blog', $row->id) }}">{{ $row->name }}</a></h2>
                                    <p>{!! Str::limit(strip_tags($row->content), 300) !!}</p>
                                </div>
                            </div>
                        @endforeach
                    @endif

                </div>

                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>

                <div class="swiper-pagination"></div>
            </div>

        </div>

    </section><!-- /Slider Section -->

    <!-- Trending Category Section -->
    <section id="trending-category" class="trending-category section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="container" data-aos="fade-up">
                <div class="row g-5">
                    <div class="col-lg-4">
                        @if (!empty($top_one))
                            <div class="post-entry lg">
                                <a href="{{ route('user.blog', $top_one->id) }}"><img src="{{ asset('uploads/blog/' . $top_one->image) }}"
                                        alt="" class="img-fluid"></a>
                                <div class="post-meta"><span class="date">{{ $row->author }}</span> <span
                                        class="mx-1">•</span>
                                    <span>{{ \Carbon\Carbon::parse($top_one->date)->format('d M Y') }}</span>
                                </div>
                                <h2><a href="{{ route('user.blog', $top_one->id) }}">{{ $top_one->name }}</a></h2>
                                <p class="mb-4 d-block">{!! Str::limit(strip_tags($top_one->content), 500) !!}</p>
                            </div>
                        @endif


                    </div>

                    <div class="col-lg-8">
                        <div class="row g-5">

                            <div class="col-lg-4 border-start custom-border">
                                @if ($random_list->isNotEmpty())
                                    @foreach ($random_list as $index => $row)
                                        <div class="post-entry">
                                            <a href="{{ route('user.blog', $row->id) }}"><img src="{{ asset('uploads/blog/' . $row->image) }}"
                                                    alt="" class="img-fluid"></a>
                                            <div class="post-meta"><span class="date">{{ $row->author }}</span> <span
                                                    class="mx-1">•</span>
                                                <span>{{ \Carbon\Carbon::parse($row->date)->format('d M Y') }}</span>
                                            </div>
                                            <h2><a href="{{ route('user.blog', $row->id) }}">{{ $row->name }}</a></h2>
                                        </div>
                                    @if ($index==2)
                                            </div>
                            <div class="col-lg-4 border-start custom-border">
                                    @endif


                                @endforeach
                                @endif
                            </div>

                            <!-- Trending Section -->
                            <div class="col-lg-4">

                                <div class="trending">
                                    <h3>Latest</h3>
                                    <ul class="trending-post">
                                        @if ($latest_list->isNotEmpty())
                                            @foreach ($latest_list as $index => $row)
                                                <li>
                                                    <a href="{{ route('user.blog', $row->id) }}">
                                                        <h3>{{ $row->name }}</h3>
                                                        <span class="author">{{ $row->author }}</span>
                                                    </a>
                                                </li>
                                            @endforeach
                                        @endif
                                    </ul>
                                </div>

                            </div> <!-- End Trending Section -->
                        </div>
                    </div>

                </div> <!-- End .row -->
            </div>

        </div>

    </section><!-- /Trending Category Section -->


@endsection
