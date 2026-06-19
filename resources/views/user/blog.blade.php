@extends('layouts.user_layout')
@section('content')

<div class="container">
      <div class="row">

        <div class="col-lg-12">

          <!-- Blog Details Section -->
          <section id="blog-details" class="blog-details section">
            <div class="container">

              <article class="article">

                <div class="post-img">
                  <img src="{{ asset('uploads/blog/' . $blog->image) }}" alt="" class="img-fluid">
                </div>

                <h2 class="title">{{ $blog->name }}</h2>

                <div class="meta-top">
                  <ul>
                    <li class="d-flex align-items-center"><i class="bi bi-person"></i> <a href="#">{{ $blog->author }}</a></li>
                    <li class="d-flex align-items-center"><i class="bi bi-clock"></i> <a href="#"><time datetime="2020-01-01">{{ \Carbon\Carbon::parse($blog->date)->format('d M Y') }}</time></a></li>
                    <li class="d-flex align-items-center"><i class="bi bi-chat-dots"></i> <a href="#">{{ $blog->comments_count }} Comments</a></li>
                  </ul>
                </div><!-- End meta top -->

                <div class="content">
                    {!! $blog->content !!}


                </div><!-- End post content -->



              </article>

            </div>
          </section><!-- /Blog Details Section -->

          <!-- Blog Comments Section -->
          <section id="blog-comments" class="blog-comments section">

            <div class="container">

              <h4 class="comments-count">Comments</h4>


        @foreach ($comments as $comment_row)
            <div id="comment-{{$comment_row->id}}" class="comment">
                <div class="d-flex">
                  <div>
                    <h5><a href="">{{$comment_row->user->name}}</a> <a href="#comment-form" class="reply" onclick="replayToComment({{$comment_row->id}},'{{$comment_row->comment}}')"><i class="bi bi-reply-fill"></i> Reply ({{ $comment_row->replies_count  }})</a></h5>
                    <time datetime="2020-01-01">{{ $comment_row->created_at->format('d M Y h:i A') }}</time>
                    <p >
                      {{$comment_row->comment}}&nbsp;&nbsp;&nbsp;
                      @if (Auth::check())
                      @if ($comment_row->user_id==auth()->user()->id)
                          <a href="javascript:void(0)" onclick="openCommentEditModal({{ $comment_row->id }}, '{{ $comment_row->comment }}')"><span class="text-muted">Edit</span></a>&nbsp;
                          <a href="javascript:void(0)" onclick="deleteComment({{$comment_row->id}})"><span class="text-muted">Delete</span></a>
                      @endif
                      @endif
                    </p>
                  </div>
                </div>

                 @if($comment_row->replies->count())
                    @include('user.partial.replay', [
                        'replies' => $comment_row->replies
                    ])
                @endif


              </div><!-- End comment #2-->
        @endforeach


            </div>

          </section><!-- /Blog Comments Section -->

          <!-- Comment Form Section -->
          <section id="comment-form" class="comment-form section">
            <div class="container">

              <form action="">

                <h4 id="comment_text">Post Comment</h4>
                @if (Auth::check())
                <div class="row">
                    <input type="hidden" name="blog_id" id="blog_id" value="{{ $blog->id }}">
                    <input type="hidden" name="comment_id" id="comment_id" >
                  <div class="col form-group">
                    <textarea name="comment" id="comment" class="form-control" placeholder="Your Comment*"></textarea>
                    <p id="commentError" class="text-danger"></p>
                  </div>
                </div>
                <div class="text-center">
                  <button type="submit" class="btn btn-primary" onclick="postComment();">Post Comment</button>
                </div>
                @else
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#loginModal">Post Comment</a>
                @endif


              </form>

            </div>
          </section><!-- /Comment Form Section -->

        </div>



      </div>
    </div>
{{-- modal --}}
<div class="modal fade" id="editCommentModal" tabindex="-1">
  <div class="modal-dialog modal-m modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h6 class="modal-title">Edit Comment</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" id="edit_comment_id">

        <textarea id="edit_comment_text" class="form-control" rows="4"></textarea>
        <span id="commentUpadteError" class="text-danger"></span>
      </div>

      <div class="modal-footer">
        <button class="btn btn-primary btn-sm" onclick="updateComment()">Update</button>
      </div>

    </div>
  </div>
</div>
@endsection
@section('js')
<script>
    function postComment(){

    event.preventDefault()
    var blogId=$("#blog_id").val();
    var comment=$("#comment").val();
    var parentId=$("#comment_id").val();

        if(comment==""){

            document.getElementById("commentError").innerHTML  = 'This field is required';
        }else{
            $.ajax({
                    url: "{{route('user.comment_store')}}",
                    type: "POST",
                    data: {
                            "_token": "{{ csrf_token() }}",
                            blog_id: blogId,parent_id: parentId,comment: comment,
                        },
                        dataType: 'json',
                        success: function(res)
                            {
                                if (res.status) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Success!',
                                        text: 'Submitted successfully.',
                                        confirmButtonText: 'OK'
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            location.reload();
                                        }
                                    });
                                } else {
                                    document.getElementById("commentError").innerHTML  = res.message;
                                }
                            },
                            error: function(e)
                            {
                            //    loader_off();
                            }
                    });
                }
}
function replayToComment(commentId,comment){

document.getElementById("comment_text").innerHTML  = 'Replay To '+comment;
$("#comment_id").val(commentId);
}
function deleteComment(id)
{
    Swal.fire({
        title: 'Are you sure?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {

        if (result.isConfirmed)
        {
            $.ajax({
                url: '/comment/destroy/' + id,
                type: 'GET',
                dataType: 'json',

                success: function(res)
                {
                    if(res.status)
                    {

                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: 'Deleted successfully.',
                            confirmButtonText: 'OK'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                location.reload();
                            }
                        });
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
function openCommentEditModal(id, comment) {
    $('#edit_comment_id').val(id);
    $('#edit_comment_text').val(comment);

    var modal = new bootstrap.Modal(document.getElementById('editCommentModal'));
    modal.show();
}
function updateComment() {
    let id = $('#edit_comment_id').val();
    let comment = $('#edit_comment_text').val();
    if(comment==""){

            document.getElementById("commentUpadteError").innerHTML  = 'This field is required';
        }else{
    $.ajax({
        url: '/comment/update/' + id,
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            comment: comment
        },
        success: function(response) {
            if (response.status) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: 'Upadted successfully.',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        location.reload();
                    }
                });
            }
            else{
                Swal.fire(
                'Error!',
                res.message,
                'error'
                );
            }
        }
    });
}
}
</script>
@endsection
