@extends('layouts.user_layout')
@section('content')
    <!-- Contact Section -->
    <section id="contact" class="contact section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">



            <div class="row gy-4">



                <div class="col-lg-12">
                    <form id="blogForm" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
                        @csrf

                        <div class="row gy-4">
                            <input type="hidden" name="id" value="{{ $blog->id }}">
                            <div class="col-md-12">
                                <input type="text" name="name" class="form-control" placeholder="Blog Name" value="{{ $blog->name }}">
                                <span class="text-danger" id="nameError"></span>
                            </div>

                            <div class="col-md-4 ">
                                <input type="date" class="form-control" name="date" value="{{ $blog->date }}">
                                <span class="text-danger" id="dateError"></span>
                            </div>

                            <div class="col-md-4">

                                <input type="file" class="form-control" name="image">
                                <img src="{{ asset('uploads/blog/' . $blog->image) }}" style="height: 50px" class="img-fluid" alt="">
                                <span>Dimensions 1024 * 768</span><br>
                                <span class="text-danger" id="imageError"></span>
                            </div>

                            <div class="col-md-4">
                                <input type="text" class="form-control" name="author" placeholder="Author"
                                    value="{{ $blog->author }}">
                                <span class="text-danger" id="authorError"></span>
                            </div>

                            <div class="col-md-12">
                                <textarea class="form-control textarea" name="blog_content" rows="6" placeholder="Content">{{ $blog->content }}</textarea>
                                <span class="text-danger" id="contentError"></span>
                            </div>

                            <div class="col-md-12 text-center">
                                <div class="loading">Loading</div>
                                <div class="error-message"></div>
                                <div class="sent-message">Your message has been sent. Thank you!</div>

                                <button type="submit" onclick="insertBlog();">Submit</button>
                            </div>

                        </div>
                    </form>
                </div><!-- End Contact Form -->

            </div>

        </div>

    </section><!-- /Contact Section -->
@endsection
@section('js')
    <script>
        function insertBlog() {

            event.preventDefault();
            tinymce.triggerSave();

            $('#nameError').text('');
            $('#dateError').text('');
            $('#imageError').text('');
            $('#authorError').text('');
            $('#contentError').text('');
            $('.error-message').html('');

            var formData = new FormData($('#blogForm')[0]);

            $.ajax({
                url: "{{ route('admin.blog_update',$blog->id) }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(res) {
                    if (res.status) {
                        $('#blogForm')[0].reset();
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: 'Blog updated successfully.',
                            confirmButtonText: 'OK'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = "{{ route('admin.blog_list') }}";
                            }
                        });
                    } else {
                        $('.error-message').html(res.message);
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {

                        let errors = xhr.responseJSON.errors;

                        if (errors.name) {
                            $('#nameError').text(errors.name[0]);
                        }

                        if (errors.date) {
                            $('#dateError').text(errors.date[0]);
                        }

                        if (errors.image) {
                            $('#imageError').text(errors.image[0]);
                        }

                        if (errors.author) {
                            $('#authorError').text(errors.author[0]);
                        }

                        if (errors.blog_content) {
                            $('#contentError').text(errors.blog_content[0]);
                        }

                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Something went wrong!'
                        });
                    }
                }
            });
        }
    </script>
@endsection
