@extends('layouts.user_layout')
@section('content')

    <!-- Team Section -->
    <section id="team" class="team section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <div class="section-title-container d-flex align-items-center justify-content-between">
                <h2>My Blogs</h2>
                <a href="{{ route('admin.blog_create') }}" class="btn btn-outline-primary">New Blog</a>
            </div>
        </div><!-- End Section Title -->

        <div class="container">

            <div class="row gy-4" id="all_blogs">
                <div class="text-center">
                    Loading...
                </div>


            </div>

        </div>

    </section><!-- /Team Section -->

@endsection
@section('js')
<script>
$(document).ready(function () {
     getBlogs();
});

function getBlogs()
{
    $.ajax({
        url: "{{ route('admin.get_blog_list') }}",
        type: "GET",
        dataType: "json",

        success: function(res)
        {
            let html = '';

            if(res.blogs.length > 0)
            {
                $.each(res.blogs, function(index, row){

                    html += `
                    <div class="col-lg-6" data-aos="fade-up">

                        <div class="team-member d-flex align-items-start">

                            <div class="pic">
                                <img src="${row.image_url}" class="img-fluid" alt="">
                            </div>

                            <div class="member-info">

                                <h4>${row.name}</h4>

                                <span>
                                    Date : ${formatDate(row.date)}
                                    - Comments : ${row.comments_count}
                                </span>

                                <p>
                                    ${stripHtml(row.content).substring(0,100)}...
                                </p>

                                <div class="social">

                                    <a href="${row.edit_url}">
                                        <i class="bi bi-pencil text-primary"></i>
                                    </a>

                                    <a href="javascript:void(0)"
                                        onclick="deleteBlog(${row.id})">
                                            <i class="bi bi-trash text-danger"></i>
                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>`;
                });

            } else {

                html = `
                    <div class="col-12 text-center">
                        No blogs found
                    </div>
                `;
            }

            $('#all_blogs').html(html);
        },

        error: function(xhr)
        {
            console.log(xhr.responseText);
        }
    });
}
function stripHtml(html)
{
    let div = document.createElement("div");
    div.innerHTML = html;
    return div.textContent || div.innerText || "";
}

function formatDate(dateString)
{
    let date = new Date(dateString);

    return date.toLocaleDateString('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    });
}
function deleteBlog(id)
{
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {

        if (result.isConfirmed)
        {
            $.ajax({
                url: '/admin/blog/destroy/' + id,
                type: 'GET',
                dataType: 'json',

                success: function(res)
                {
                    if(res.status)
                    {
                        Swal.fire(
                            'Deleted!',
                            'Blog has been deleted.',
                            'success'
                        );

                        getBlogs(); // reload blog list
                    }
                    else
                    {
                        Swal.fire(
                            'Error!',
                            res.message,
                            'error'
                        );
                    }
                },

                error: function(xhr)
                {
                    Swal.fire(
                        'Error!',
                        'Something went wrong.',
                        'error'
                    );
                }
            });
        }

    });
}
</script>
@endsection
