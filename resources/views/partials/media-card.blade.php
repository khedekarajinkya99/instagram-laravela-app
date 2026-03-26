{{--
    Partial: resources/views/partials/media-card.blade.php
    Usage: @include('partials.media-card', ['item' => $item])
--}}

@php
    $thumb   = $item['media_type'] === 'VIDEO' ? ($item['thumbnail_url'] ?? $item['media_url'] ?? '') : ($item['media_url'] ?? '');
    $caption = $item['caption'] ?? '';
    $date    = isset($item['timestamp']) ? \Carbon\Carbon::parse($item['timestamp'])->format('M j, Y') : '';

    $typeBadge = match($item['media_type'] ?? '') {
        'IMAGE'          => '<i class="fas fa-image"></i> Photo',
        'VIDEO'          => '<i class="fas fa-video"></i> Reel',
        'CAROUSEL_ALBUM' => '<i class="fas fa-clone"></i> Album',
        default          => $item['media_type'] ?? 'Post',
    };

    $jsCaption  = addslashes($caption);
    $jsMediaUrl = addslashes($item['media_url'] ?? '');
@endphp

<div
    class="media-card"
    onclick="openComments('{{ $item['id'] }}', '{{ $jsMediaUrl }}', '{{ $item['media_type'] ?? 'IMAGE' }}', '{{ $jsCaption }}')"
    data-media-id="{{ $item['id'] }}"
    data-media-type="{{ $item['media_type'] ?? 'IMAGE' }}"
    role="button"
    tabindex="0"
    aria-label="View comments for this post"
    onkeydown="if(event.key==='Enter') this.click()"
>
    <div class="media-thumb">
        @if($thumb)
            <img src="{{ $thumb }}" alt="{{ Str::limit($caption, 80) }}" loading="lazy">
        @else
            <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:var(--text-3);font-size:2rem;">
                <i class="fas fa-image"></i>
            </div>
        @endif

        <span class="media-type-badge">{!! $typeBadge !!}</span>

        <div class="media-overlay" aria-hidden="true">
            <span class="media-overlay-stat">
                <i class="fas fa-heart"></i> {{ number_format($item['like_count'] ?? 0) }}
            </span>
            <span class="media-overlay-stat">
                <i class="fas fa-comment"></i> {{ number_format($item['comments_count'] ?? 0) }}
            </span>
        </div>
    </div>

    <div class="media-footer">
        <div class="media-caption">
            @if($caption)
                {{ $caption }}
            @else
                <em style="color:var(--text-3)">No caption</em>
            @endif
        </div>

        <div class="media-meta">
            <span class="media-date">{{ $date }}</span>

            <button
                class="btn-comments"
                onclick="event.stopPropagation(); openComments('{{ $item['id'] }}', '{{ $jsMediaUrl }}', '{{ $item['media_type'] ?? 'IMAGE' }}', '')"
                aria-label="View {{ $item['comments_count'] ?? 0 }} comments"
            >
                <i class="far fa-comment-dots"></i>
                {{ number_format($item['comments_count'] ?? 0) }}
            </button>
        </div>
    </div>
</div>
