@extends('layouts.app')

@section('title', 'Dashboard — InstaBoard')

@push('styles')
<style>
/* ═══════════════════════════════════════════════════
   DASHBOARD LAYOUT
═══════════════════════════════════════════════════ */
.dashboard {
    max-width: 1140px;
    margin: 0 auto;
    padding: 40px 20px 80px;
}

/* ═══════════════════════════════════════════════════
   PROFILE CARD
═══════════════════════════════════════════════════ */
.profile-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    padding: 36px 40px;
    display: flex;
    align-items: center;
    gap: 40px;
    margin-bottom: 40px;
    box-shadow: var(--shadow-sm);
    animation: fadeInUp .4s ease both;
    flex-wrap: wrap;
    position: relative;
    overflow: hidden;
}

/* Subtle gradient accent in top-right corner */
.profile-card::before {
    content: '';
    position: absolute;
    top: -60px;
    right: -60px;
    width: 200px;
    height: 200px;
    background: var(--ig-gradient);
    border-radius: 50%;
    opacity: .06;
    pointer-events: none;
}

.profile-avatar-wrap { flex-shrink: 0; }

.profile-avatar-ring {
    width: 110px;
    height: 110px;
    border-radius: 50%;
    background: var(--ig-gradient);
    padding: 3px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.profile-avatar-ring img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    border: 3px solid var(--surface);
    object-fit: cover;
}

.profile-avatar-placeholder {
    width: 104px;
    height: 104px;
    border-radius: 50%;
    border: 3px solid var(--surface);
    background: var(--surface-3);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 44px;
    color: var(--text-3);
}

.profile-info { flex: 1; min-width: 200px; }

.profile-name {
    font-size: 1.6rem;
    font-weight: 800;
    letter-spacing: -.03em;
    margin-bottom: 3px;
    background: linear-gradient(90deg, var(--text-1), var(--ig-purple));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.profile-handle {
    color: var(--text-2);
    font-size: .95rem;
    margin-bottom: 12px;
}

.profile-bio {
    color: var(--text-1);
    font-size: .9rem;
    line-height: 1.65;
    margin-bottom: 14px;
    max-width: 520px;
}

.profile-website {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--ig-purple);
    font-size: .88rem;
    font-weight: 600;
    margin-bottom: 18px;
    transition: opacity var(--transition);
}
.profile-website:hover { opacity: .75; }

/* Stats row */
.profile-stats {
    display: flex;
    gap: 0;
    background: var(--surface-3);
    border-radius: var(--radius-md);
    overflow: hidden;
    width: fit-content;
}

.stat-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 12px 22px;
    border-right: 1px solid var(--border);
}
.stat-item:last-child { border-right: none; }

.stat-value {
    font-size: 1.2rem;
    font-weight: 800;
    color: var(--text-1);
    letter-spacing: -.02em;
}

.stat-label {
    font-size: .72rem;
    color: var(--text-2);
    text-transform: uppercase;
    letter-spacing: .06em;
    font-weight: 600;
    margin-top: 1px;
}

/* ═══════════════════════════════════════════════════
   FEED SECTION HEADER
═══════════════════════════════════════════════════ */
.section-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 22px;
    padding-bottom: 14px;
    border-bottom: 2px solid var(--border);
}

.section-title {
    font-size: 1.1rem;
    font-weight: 700;
    letter-spacing: -.01em;
}

.section-badge {
    background: linear-gradient(135deg, var(--ig-purple), var(--ig-pink));
    color: #fff;
    font-size: .75rem;
    font-weight: 700;
    padding: 2px 10px;
    border-radius: 20px;
}

/* ═══════════════════════════════════════════════════
   MEDIA GRID
═══════════════════════════════════════════════════ */
.feed-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
    gap: 20px;
    margin-bottom: 36px;
}

.media-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    overflow: hidden;
    cursor: pointer;
    transition: transform var(--transition), box-shadow var(--transition);
    animation: fadeInUp .4s ease both;
}

.media-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-md);
}

/* Thumbnail */
.media-thumb {
    position: relative;
    aspect-ratio: 1;
    overflow: hidden;
    background: var(--surface-3);
}

.media-thumb img,
.media-thumb video {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .4s ease;
}

.media-card:hover .media-thumb img { transform: scale(1.05); }

/* Type badge (Photo / Reel / Album) */
.media-type-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: rgba(0, 0, 0, .55);
    color: #fff;
    border-radius: 8px;
    padding: 4px 9px;
    font-size: .73rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 4px;
    backdrop-filter: blur(6px);
}

/* Hover overlay showing likes + comments */
.media-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 28px;
    color: #fff;
    font-size: 1rem;
    font-weight: 700;
    opacity: 0;
    transition: all .25s ease;
}

.media-card:hover .media-overlay {
    opacity: 1;
    background: rgba(0, 0, 0, .38);
}

.overlay-stat { display: flex; align-items: center; gap: 7px; }

/* Card footer */
.media-footer { padding: 14px 16px; }

.media-caption {
    font-size: .85rem;
    color: var(--text-1);
    line-height: 1.55;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    margin-bottom: 10px;
    min-height: 2.6em;
}

.media-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.media-date { font-size: .77rem; color: var(--text-3); }

.btn-comments {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 13px;
    border: 1.5px solid var(--border);
    border-radius: 20px;
    background: transparent;
    color: var(--text-2);
    font-size: .8rem;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
}

.btn-comments:hover {
    background: var(--ig-gradient);
    color: #fff;
    border-color: transparent;
}

/* Load More Button */
.load-more-wrap { text-align: center; margin: 8px 0 36px; }

.btn-load-more {
    padding: 13px 36px;
    border: 2px solid var(--border);
    border-radius: 28px;
    background: transparent;
    color: var(--text-1);
    font-size: .9rem;
    font-weight: 700;
    cursor: pointer;
    transition: var(--transition);
    letter-spacing: .01em;
}

.btn-load-more:hover {
    background: var(--text-1);
    color: #fff;
    border-color: var(--text-1);
}

.btn-load-more:disabled {
    opacity: .5;
    cursor: not-allowed;
}

/* ═══════════════════════════════════════════════════
   COMMENTS MODAL
═══════════════════════════════════════════════════ */
.modal-layout {
    display: flex;
    flex: 1;
    overflow: hidden;
    max-height: calc(90vh - 60px);
}

/* Left side: media preview */
.modal-media {
    width: 44%;
    background: #0a0a0a;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.modal-media img,
.modal-media video {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

/* Right side: comments panel */
.modal-comments {
    flex: 1;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.modal-header {
    padding: 16px 20px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: 12px;
}

.modal-title {
    flex: 1;
    font-weight: 700;
    font-size: 1rem;
}

.btn-modal-close {
    background: var(--surface-3);
    border: none;
    font-size: 1rem;
    color: var(--text-2);
    cursor: pointer;
    padding: 6px 8px;
    border-radius: 8px;
    transition: var(--transition);
    line-height: 1;
}

.btn-modal-close:hover { background: var(--border); color: var(--text-1); }

/* Scrollable comments list */
.comments-list {
    flex: 1;
    overflow-y: auto;
    padding: 18px 20px;
    display: flex;
    flex-direction: column;
    gap: 18px;
}

/* Individual comment */
.comment-item { display: flex; flex-direction: column; gap: 8px; }

.comment-bubble { display: flex; gap: 10px; align-items: flex-start; }

.comment-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: var(--ig-gradient);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 14px;
    font-weight: 700;
    flex-shrink: 0;
}

.comment-body { flex: 1; }

.comment-username { font-weight: 700; font-size: .85rem; }

.comment-text {
    font-size: .88rem;
    color: var(--text-1);
    line-height: 1.5;
    margin-top: 2px;
}

.comment-actions { display: flex; align-items: center; gap: 12px; margin-top: 5px; }

.comment-time { font-size: .75rem; color: var(--text-3); }

.btn-reply-toggle {
    background: none;
    border: none;
    font-size: .75rem;
    font-weight: 700;
    color: var(--text-2);
    cursor: pointer;
    padding: 0;
    transition: color var(--transition);
}

.btn-reply-toggle:hover { color: var(--ig-purple); }

/* Nested replies */
.replies-area { padding-left: 46px; display: flex; flex-direction: column; gap: 12px; }

.reply-bubble { display: flex; gap: 8px; align-items: flex-start; }

.reply-avatar {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea, #764ba2);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    flex-shrink: 0;
}

/* Inline reply form */
.reply-form {
    display: flex;
    gap: 6px;
    padding-left: 46px;
    margin-top: 6px;
}

.reply-input {
    flex: 1;
    border: 1.5px solid var(--border);
    border-radius: 20px;
    padding: 7px 14px;
    font-size: .85rem;
    outline: none;
    font-family: inherit;
    transition: border-color var(--transition);
}

.reply-input:focus { border-color: var(--ig-purple); }

/* Send button (used for both replies and new comments) */
.btn-send {
    background: var(--ig-gradient);
    color: #fff;
    border: none;
    border-radius: 20px;
    padding: 7px 14px;
    font-size: .82rem;
    font-weight: 700;
    cursor: pointer;
    white-space: nowrap;
    transition: opacity var(--transition);
}

.btn-send:hover { opacity: .85; }
.btn-send:disabled { opacity: .5; cursor: not-allowed; }

/* New comment footer */
.modal-footer {
    padding: 14px 20px;
    border-top: 1px solid var(--border);
    display: flex;
    gap: 10px;
}

.comment-input {
    flex: 1;
    border: 1.5px solid var(--border);
    border-radius: 24px;
    padding: 10px 18px;
    font-size: .9rem;
    outline: none;
    font-family: inherit;
    transition: border-color var(--transition);
}

.comment-input:focus { border-color: var(--ig-purple); }

/* Loading & empty states */
.loading-state,
.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 48px 20px;
    color: var(--text-3);
    gap: 14px;
    font-size: .9rem;
    text-align: center;
}

.loading-state .spinner {
    border-color: rgba(131, 58, 180, .2);
    border-top-color: var(--ig-purple);
}

.empty-icon { font-size: 2.8rem; opacity: .25; }

/* Error alert box */
.error-box {
    background: #fff5f5;
    border: 1px solid #fecaca;
    border-radius: var(--radius-md);
    padding: 18px 22px;
    color: #991b1b;
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 24px;
}

/* Responsive */
@media (max-width: 640px) {
    .profile-card { flex-direction: column; align-items: flex-start; }
    .modal-layout { flex-direction: column; }
    .modal-media  { width: 100%; max-height: 240px; }
    .profile-stats { width: 100%; }
}
</style>
@endpush

@section('content')
<div class="dashboard">

    {{-- Profile error --}}
    @if($profileError)
    <div class="error-box">
        <i class="fas fa-exclamation-triangle fa-lg"></i>
        <div>
            <strong>Could not load profile</strong><br>
            <small>{{ $profileError }}</small>
        </div>
    </div>
    @endif

    {{-- ─── Profile Card ──────────────────────────────────────────────── --}}
    @if($profile)
    <div class="profile-card">
        <div class="profile-avatar-wrap">
            <div class="profile-avatar-ring">
                @if(!empty($profile['profile_picture_url']))
                    <img src="{{ $profile['profile_picture_url'] }}" alt="{{ $profile['name'] ?? 'Profile' }}">
                @else
                    <div class="profile-avatar-placeholder"><i class="fas fa-user"></i></div>
                @endif
            </div>
        </div>

        <div class="profile-info">
            <div class="profile-name">{{ $profile['name'] ?? 'Instagram User' }}</div>
            <div class="profile-handle">{{ $profile['username'] ?? '' }}</div>

            @if(!empty($profile['biography']))
            <div class="profile-bio">{{ $profile['biography'] }}</div>
            @endif

            @if(!empty($profile['website']))
            <a class="profile-website" href="{{ $profile['website'] }}" target="_blank" rel="noopener">
                <i class="fas fa-link"></i> {{ $profile['website'] }}
            </a>
            @endif

            <div class="profile-stats">
                @if(isset($profile['media_count']))
                <div class="stat-item">
                    <span class="stat-value">{{ number_format($profile['media_count']) }}</span>
                    <span class="stat-label">Posts</span>
                </div>
                @endif
                @if(isset($profile['followers_count']))
                <div class="stat-item">
                    <span class="stat-value">{{ number_format($profile['followers_count']) }}</span>
                    <span class="stat-label">Followers</span>
                </div>
                @endif
                @if(isset($profile['follows_count']))
                <div class="stat-item">
                    <span class="stat-value">{{ number_format($profile['follows_count']) }}</span>
                    <span class="stat-label">Following</span>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif

    {{-- ─── Media Feed ─────────────────────────────────────────────────── --}}
    <div class="section-header">
        <i class="fas fa-th" style="color:var(--ig-purple)"></i>
        <h2 class="section-title">My Feed</h2>
        @if(!empty($media['data']))
        <span class="section-badge">{{ count($media['data']) }} posts</span>
        @endif
    </div>

    @if($mediaError)
    <div class="error-box">
        <i class="fas fa-exclamation-triangle fa-lg"></i>
        <div><strong>Could not load media</strong><br><small>{{ $mediaError }}</small></div>
    </div>
    @endif

    <div class="feed-grid" id="feedGrid">
        @if(!empty($media['data']))
            @foreach($media['data'] as $item)
                @include('partials.media-card', ['item' => $item])
            @endforeach
        @else
            <div class="empty-state" style="grid-column:1/-1;">
                <div class="empty-icon"><i class="fas fa-images"></i></div>
                <p>No media found on your account.</p>
            </div>
        @endif
    </div>

    {{-- Load More --}}
    @if(!empty($media['paging']['cursors']['after']))
    <div class="load-more-wrap">
        <button class="btn-load-more" id="btnLoadMore" data-cursor="{{ $media['paging']['cursors']['after'] }}">
            <i class="fas fa-plus-circle"></i> Load More Posts
        </button>
    </div>
    @endif

</div>

{{-- ─── Comments Modal ──────────────────────────────────────────────────── --}}
<div class="modal-overlay" id="commentsModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal">

        <div class="modal-header">
            <i class="fab fa-instagram" style="font-size:1.3rem;background:var(--ig-gradient);-webkit-background-clip:text;-webkit-text-fill-color:transparent;"></i>
            <span class="modal-title" id="modalTitle">Comments</span>
            <button class="btn-modal-close" id="closeModal" aria-label="Close">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="modal-layout">
            {{-- Media preview (filled by JS) --}}
            <div class="modal-media" id="modalMediaContainer"></div>

            {{-- Comments panel --}}
            <div class="modal-comments">
                <div class="comments-list" id="commentsList">
                    <div class="loading-state">
                        <div class="spinner"></div>
                        Loading comments…
                    </div>
                </div>

                {{-- Post a new comment --}}
                <div class="modal-footer">
                    <input
                        type="text"
                        class="comment-input"
                        id="newCommentInput"
                        placeholder="Add a comment…"
                        maxlength="2200"
                    >
                    <button class="btn-send" id="btnPostComment">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
// ─── Constants & State ────────────────────────────────────────────────────────

const CSRF = document.querySelector('meta[name="csrf-token"]').content;

// Tracks which media post the modal is currently showing
let activeMediaId = null;

// ─── Utility Helpers ──────────────────────────────────────────────────────────

/** Format an ISO timestamp into a readable date like "Mar 26, 2026" */
function formatDate(iso) {
    return new Date(iso).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}

/** Get the first letter (uppercase) from a username for avatar initials */
function getInitial(username) {
    return (username || 'U')[0].toUpperCase();
}

/** Escape HTML special characters to prevent XSS */
function escHtml(str) {
    return String(str || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

/** Show a temporary toast notification (green = success, red = error) */
function showToast(message, isSuccess = true) {
    const toast = document.createElement('div');
    toast.className = `flash ${isSuccess ? 'flash-success' : 'flash-error'}`;
    toast.innerHTML = `<i class="fas fa-${isSuccess ? 'check-circle' : 'exclamation-circle'}"></i> ${message}`;
    document.getElementById('flashContainer').appendChild(toast);

    // Fade out and remove after 3.5 seconds
    setTimeout(() => {
        toast.style.transition = 'opacity .4s';
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 400);
    }, 3500);
}

// ─── Modal: Open & Close ──────────────────────────────────────────────────────

/** Open the comments modal for a specific media post */
function openComments(mediaId, mediaUrl, mediaType, caption) {
    activeMediaId = mediaId;

    // Show the post's image or video on the left side of the modal
    const mediaContainer = document.getElementById('modalMediaContainer');
    if (mediaType === 'VIDEO') {
        mediaContainer.innerHTML = `<video src="${mediaUrl}" controls style="width:100%;height:100%;object-fit:contain;"></video>`;
    } else {
        mediaContainer.innerHTML = `<img src="${mediaUrl || ''}" alt="${caption || 'Post'}" style="width:100%;height:100%;object-fit:contain;">`;
    }

    document.getElementById('commentsModal').classList.add('active');
    document.body.style.overflow = 'hidden';

    loadComments(mediaId);
}

/** Close the modal and reset its state */
function closeModal() {
    document.getElementById('commentsModal').classList.remove('active');
    document.body.style.overflow = '';
    activeMediaId = null;
    document.getElementById('modalMediaContainer').innerHTML = '';
    document.getElementById('newCommentInput').value = '';
}

// Close modal when clicking the X button, the backdrop, or pressing Escape
document.getElementById('closeModal').addEventListener('click', closeModal);
document.getElementById('commentsModal').addEventListener('click', e => {
    if (e.target === e.currentTarget) closeModal();
});
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

// ─── Comments: Load & Render ──────────────────────────────────────────────────

/** Fetch comments for a media post and render them in the modal */
async function loadComments(mediaId) {
    const list = document.getElementById('commentsList');
    list.innerHTML = `<div class="loading-state"><div class="spinner"></div>Loading comments…</div>`;

    try {
        const res  = await fetch(`/api/comments/${mediaId}`);
        const json = await res.json();

        if (!res.ok || json.error) {
            list.innerHTML = `<div class="empty-state"><i class="fas fa-exclamation-circle empty-icon"></i><p>${json.error || 'Failed to load comments.'}</p></div>`;
            return;
        }

        const comments = json.data || [];

        if (comments.length === 0) {
            list.innerHTML = `<div class="empty-state"><div class="empty-icon"><i class="far fa-comment-dots"></i></div><p>No comments yet.<br>Be the first to comment!</p></div>`;
            return;
        }

        list.innerHTML = comments.map(renderComment).join('');
        attachReplyToggleListeners();

    } catch (err) {
        list.innerHTML = `<div class="empty-state"><i class="fas fa-wifi empty-icon"></i><p>Network error. Please try again.</p></div>`;
    }
}

/** Build the HTML for a single comment (including any nested replies) */
function renderComment(comment) {
    const replies = comment.replies?.data || [];

    const repliesHtml = replies.map(reply => `
        <div class="reply-bubble">
            <div class="reply-avatar">${getInitial(reply.username)}</div>
            <div class="comment-body">
                <span class="comment-username">${reply.username || 'user'}</span>
                <div class="comment-text">${escHtml(reply.text)}</div>
                <div class="comment-actions">
                    <span class="comment-time">${formatDate(reply.timestamp)}</span>
                </div>
            </div>
        </div>
    `).join('');

    return `
    <div class="comment-item" id="comment-${comment.id}">
        <div class="comment-bubble">
            <div class="comment-avatar">${getInitial(comment.username)}</div>
            <div class="comment-body">
                <span class="comment-username">${comment.username || 'user'}</span>
                <div class="comment-text">${escHtml(comment.text)}</div>
                <div class="comment-actions">
                    <span class="comment-time">${formatDate(comment.timestamp)}</span>
                    <button class="btn-reply-toggle" data-comment-id="${comment.id}">Reply</button>
                </div>
            </div>
        </div>

        ${repliesHtml ? `<div class="replies-area">${repliesHtml}</div>` : ''}

        <div class="reply-form" id="reply-form-${comment.id}" style="display:none;">
            <input type="text" class="reply-input" placeholder="Write a reply…" maxlength="2200">
            <button class="btn-send" onclick="postReply('${comment.id}', this)">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>`;
}

/** Wire up the "Reply" buttons to show/hide the inline reply form */
function attachReplyToggleListeners() {
    document.querySelectorAll('.btn-reply-toggle').forEach(btn => {
        btn.addEventListener('click', () => {
            const form    = document.getElementById(`reply-form-${btn.dataset.commentId}`);
            const isHidden = form.style.display === 'none';
            form.style.display = isHidden ? 'flex' : 'none';
            if (isHidden) form.querySelector('.reply-input').focus();
        });
    });
}

// ─── Post a Reply ─────────────────────────────────────────────────────────────

/** Submit a reply to a specific comment */
async function postReply(commentId, btn) {
    const form    = document.getElementById(`reply-form-${commentId}`);
    const input   = form.querySelector('.reply-input');
    const message = input.value.trim();
    if (!message) { input.focus(); return; }

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner"></span>';

    try {
        const res  = await fetch(`/api/comments/${commentId}/reply`, {
            method:  'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body:    JSON.stringify({ message }),
        });
        const json = await res.json();

        if (!res.ok || json.error) {
            showToast(json.error || 'Failed to post reply.', false);
            return;
        }

        showToast('Reply posted!');
        input.value = '';
        form.style.display = 'none';

        // Append the new reply directly to the DOM without reloading
        const repliesArea = document.querySelector(`#comment-${commentId} .replies-area`)
            ?? (() => {
                // Create replies container if this is the first reply
                const area = document.createElement('div');
                area.className = 'replies-area';
                document.getElementById(`comment-${commentId}`).insertBefore(area, form);
                return area;
            })();

        repliesArea.insertAdjacentHTML('beforeend', `
            <div class="reply-bubble">
                <div class="reply-avatar">Y</div>
                <div class="comment-body">
                    <span class="comment-username">You</span>
                    <div class="comment-text">${escHtml(message)}</div>
                    <div class="comment-actions"><span class="comment-time">Just now</span></div>
                </div>
            </div>
        `);

    } catch (err) {
        showToast('Network error. Please try again.', false);
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane"></i>';
    }
}

// ─── Post a New Comment ───────────────────────────────────────────────────────

/** Submit a brand-new top-level comment on the current media post */
async function postComment() {
    const input   = document.getElementById('newCommentInput');
    const btn     = document.getElementById('btnPostComment');
    const message = input.value.trim();
    if (!message || !activeMediaId) { input.focus(); return; }

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner"></span>';

    try {
        const res  = await fetch(`/api/comments/${activeMediaId}/add`, {
            method:  'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body:    JSON.stringify({ message }),
        });
        const json = await res.json();

        if (!res.ok || json.error) {
            showToast(json.error || 'Failed to post comment.', false);
            return;
        }

        showToast('Comment posted!');
        input.value = '';

        // Remove the "no comments" placeholder if present
        document.querySelector('#commentsList .empty-state')?.remove();

        // Add the new comment to the top of the list
        const list       = document.getElementById('commentsList');
        const newComment = { id: json.id || Date.now(), username: 'you', text: message, timestamp: new Date().toISOString() };
        list.insertAdjacentHTML('afterbegin', renderComment(newComment));
        attachReplyToggleListeners();

    } catch (err) {
        showToast('Network error. Please try again.', false);
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane"></i>';
    }
}

// Trigger comment posting via button click or Enter key
document.getElementById('btnPostComment').addEventListener('click', postComment);
document.getElementById('newCommentInput').addEventListener('keydown', e => {
    if (e.key === 'Enter') postComment();
});

// ─── Load More Media ──────────────────────────────────────────────────────────

const btnLoadMore = document.getElementById('btnLoadMore');

if (btnLoadMore) {
    btnLoadMore.addEventListener('click', async () => {
        const cursor = btnLoadMore.dataset.cursor;
        btnLoadMore.disabled = true;
        btnLoadMore.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading…';

        try {
            const res  = await fetch(`/api/media?after=${cursor}`);
            const json = await res.json();

            if (!res.ok || json.error) {
                showToast(json.error || 'Failed to load more posts.', false);
                return;
            }

            // Append new cards to the grid
            const grid = document.getElementById('feedGrid');
            (json.data || []).forEach(item => {
                grid.insertAdjacentHTML('beforeend', buildMediaCardHtml(item));
            });

            // Update the cursor or remove the button if no more pages
            const nextCursor = json.paging?.cursors?.after;
            if (nextCursor) {
                btnLoadMore.dataset.cursor = nextCursor;
                btnLoadMore.innerHTML = '<i class="fas fa-plus-circle"></i> Load More Posts';
                btnLoadMore.disabled = false;
            } else {
                btnLoadMore.closest('.load-more-wrap').remove();
            }

        } catch (err) {
            showToast('Failed to load more posts.', false);
            btnLoadMore.disabled = false;
            btnLoadMore.innerHTML = '<i class="fas fa-plus-circle"></i> Load More Posts';
        }
    });
}

/** Build a media card HTML string for posts appended via JS (load more) */
function buildMediaCardHtml(item) {
    const thumb   = item.media_type === 'VIDEO' ? (item.thumbnail_url || item.media_url) : item.media_url;
    const caption = escHtml(item.caption || '');
    const date    = formatDate(item.timestamp);
    const mediaUrl = (item.media_url || '').replace(/'/g, "\\'");

    const typeBadgeMap = {
        'IMAGE':          '<i class="fas fa-image"></i> Photo',
        'VIDEO':          '<i class="fas fa-video"></i> Reel',
        'CAROUSEL_ALBUM': '<i class="fas fa-clone"></i> Album',
    };
    const badge = typeBadgeMap[item.media_type] || item.media_type;

    return `
    <div class="media-card" onclick="openComments('${item.id}','${mediaUrl}','${item.media_type}','${caption.replace(/'/g, "\\'")}')">
        <div class="media-thumb">
            <img src="${thumb || ''}" alt="${caption}" loading="lazy">
            <span class="media-type-badge">${badge}</span>
            <div class="media-overlay">
                <span class="overlay-stat"><i class="fas fa-heart"></i> ${item.like_count ?? 0}</span>
                <span class="overlay-stat"><i class="fas fa-comment"></i> ${item.comments_count ?? 0}</span>
            </div>
        </div>
        <div class="media-footer">
            <div class="media-caption">${caption || '<em style="color:var(--text-3)">No caption</em>'}</div>
            <div class="media-meta">
                <span class="media-date">${date}</span>
                <button class="btn-comments" onclick="event.stopPropagation();openComments('${item.id}','${mediaUrl}','${item.media_type}','')">
                    <i class="far fa-comment-dots"></i> ${item.comments_count ?? 0}
                </button>
            </div>
        </div>
    </div>`;
}
</script>
@endpush
