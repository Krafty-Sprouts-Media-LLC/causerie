{{--
    One place in the thread, given $comment (CommentView): a comment, a tombstone (a removed comment whose replies
    stay) or a ping kept from WordPress, with its replies nested under it. A tombstone or ping keeps its old
    #comment-N anchor. The data-teme-* hooks are core's script's, so they stay exactly as they are.

    @package causerie
    @since   0.2.0
--}}
@php
@endphp
<li id="comment-{{ $comment->id }}" data-teme-comment="{{ $comment->id }}">
    @if ($comment->removed)
        <div class="c-comment c-removed flex items-center gap-3.5 sm:gap-4"@if ($comment->legacyId !== null) id="comment-{{ $comment->legacyId }}"@endif><span class="c-avatar is-empty shrink-0 w-11 h-11 rounded-full" aria-hidden="true"></span><p>{{ __('This comment was removed.') }}</p></div>
    @elseif ($comment->kind !== 'comment')
        <p class="c-comment c-ping"@if ($comment->legacyId !== null) id="comment-{{ $comment->legacyId }}"@endif>{{ __('Linked from') }} <a href="{{ $comment->url }}" rel="ugc nofollow" class="text-rail underline underline-offset-4">{{ $comment->name }}</a> · <time datetime="{{ $comment->iso }}">{{ $comment->dateText }}</time></p>
    @else
        @include('theme::partials.comment-card', ['comment' => $comment, 'withReply' => true])
    @endif
    @if ($comment->replies !== [])
        <ol data-teme-replies>
            @foreach ($comment->replies as $reply)
                @include('theme::partials.comment-item', ['comment' => $reply])
            @endforeach
        </ol>
    @endif
</li>
