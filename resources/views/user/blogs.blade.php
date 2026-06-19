@extends('layouts.user_layout')
@section('content')

 <div class="container">
      <div class="row">

        <div class="col-lg-12">

          <!-- Blog Posts Section -->
          <section id="blog-posts" class="blog-posts section">

            <div class="container">
              <div class="row gy-4">
                @if ($all_blogs->isNotEmpty())
                    @foreach ($all_blogs as $index => $row)
                <div class="col-lg-4">
                  <article class="position-relative h-100">

                    <div class="post-img position-relative overflow-hidden">
                      <img src="{{ asset('uploads/blog/' . $row->image) }}" class="img-fluid" alt="">
                      <span class="post-date">{{ \Carbon\Carbon::parse($row->date)->format('d M Y') }}</span>
                    </div>

                    <div class="post-content d-flex flex-column">

                      <h3 class="post-title">{{ $row->name }}</h3>

                      <div class="meta d-flex align-items-center">
                        <div class="d-flex align-items-center">
                          <i class="bi bi-person"></i> <span class="ps-2">{{ $row->author }}</span>
                        </div>
                        <span class="px-3 text-black-50">/</span>
                        <div class="d-flex align-items-center">
                           <span class="ps-2">Comments : {{ $row->comments_count }}</span>
                        </div>
                      </div>

                      <p>
                        {!! Str::limit(strip_tags($row->content), 100) !!}
                      </p>

                      <hr>

                      <a href="{{ route('user.blog', $row->id) }}" class="readmore stretched-link"><span>Read More</span><i class="bi bi-arrow-right"></i></a>

                    </div>

                  </article>
                </div><!-- End post list item -->

                @endforeach
                @endif

              </div>
            </div>

          </section><!-- /Blog Posts Section -->



        </div>



      </div>
    </div>

@endsection
