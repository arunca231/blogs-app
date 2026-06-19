@foreach($replies as $reply)

<div id="comment-reply-{{ $reply->id }}" class="comment comment-reply">

    <div class="d-flex">

        <div>

            <h5>
                <a href="">{{ $reply->user->name }}</a>

                <a href="#comment-form" class="reply" onclick="replayToComment({{$reply->id}},'{{$reply->comment}}')">
                    <i class="bi bi-reply-fill"></i>
                    Reply ({{ $reply->replies->count()  }})
                </a>
            </h5>

            <time>
                {{ $reply->created_at->format('d M Y h:i A') }}
            </time>

            <p>
                {{ $reply->comment }}&nbsp;&nbsp;&nbsp;
                      @if (Auth::check())
                      @if ($reply->user_id==auth()->user()->id)
                          <a href="javascript:void(0)" onclick="openCommentEditModal({{ $reply->id }}, '{{ $reply->comment }}')"><span class="text-muted">Edit</span></a>&nbsp;
                          <a href="javascript:void(0)" onclick="deleteComment({{$reply->id}})"><span class="text-muted">Delete</span></a>
                      @endif
                      @endif
            </p>

        </div>

    </div>

    @if($reply->replies->count())
        @include('user.partial.replay', [
            'replies' => $reply->replies
        ])
    @endif

</div>

@endforeach
