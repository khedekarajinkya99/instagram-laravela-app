@extends('layouts.app')

@section('title', 'Welcome — InstaBoard')

@push('styles')
<style>
    body { background: var(--surface); }

    .hero {
        min-height: calc(100vh - 60px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 24px;
        background: linear-gradient(135deg, #fdf8ff 0%, #fff5f8 50%, #fffaf0 100%);
        position: relative;
        overflow: hidden;
    }

    /* Decorative blobs */
    .hero::before, .hero::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        opacity: .18;
    }
    .hero::before {
        width: 500px; height: 500px;
        background: var(--ig-purple);
        top: -100px; left: -100px;
    }
    .hero::after {
        width: 400px; height: 400px;
        background: var(--ig-orange);
        bottom: -80px; right: -80px;
    }

    .hero-card {
        position: relative;
        background: var(--surface);
        border-radius: 28px;
        box-shadow: 0 20px 60px rgba(0,0,0,.10), 0 1px 0 rgba(255,255,255,.8) inset;
        padding: 56px 48px;
        max-width: 480px;
        width: 100%;
        text-align: center;
        animation: fadeInUp .6s ease both;
    }

    .hero-logo {
        width: 80px;
        height: 80px;
        border-radius: 22px;
        background: var(--ig-gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 28px;
        font-size: 36px;
        color: #fff;
        box-shadow: 0 8px 24px rgba(131,58,180,.35);
    }

    .hero-title {
        font-size: 2rem;
        font-weight: 700;
        letter-spacing: -.02em;
        color: var(--text-1);
        margin-bottom: 12px;
    }

    .hero-subtitle {
        color: var(--text-2);
        font-size: 1rem;
        line-height: 1.7;
        margin-bottom: 36px;
    }

    .features {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 36px;
        text-align: left;
    }

    .feature-item {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: .9rem;
        color: var(--text-2);
        padding: 10px 16px;
        background: var(--surface-2);
        border-radius: var(--radius-sm);
        border: 1px solid var(--border);
    }

    .feature-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: var(--ig-gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 14px;
        flex-shrink: 0;
    }

    .btn-instagram {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        width: 100%;
        padding: 16px 28px;
        border: none;
        border-radius: 16px;
        background: var(--ig-gradient);
        color: #fff;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: transform .2s, box-shadow .2s;
        box-shadow: 0 4px 20px rgba(220,39,67,.3);
        letter-spacing: .01em;
    }

    .btn-instagram:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 28px rgba(220,39,67,.4);
        color: #fff;
    }

    .btn-instagram:active { transform: translateY(0); }

    .btn-instagram i { font-size: 1.2rem; }

    .hero-footer {
        margin-top: 24px;
        font-size: .8rem;
        color: var(--text-3);
        line-height: 1.6;
    }

    .hero-footer a { color: var(--ig-purple); font-weight: 500; }

    /* Floating shapes decoration */
    .float-shape {
        position: absolute;
        border-radius: 50%;
        animation: float 6s ease-in-out infinite;
        opacity: .1;
    }
    .float-shape:nth-child(1) { width: 60px; height: 60px; background: var(--ig-pink);   top: 15%;  right: 12%; animation-delay: 0s; }
    .float-shape:nth-child(2) { width: 40px; height: 40px; background: var(--ig-purple); bottom: 20%; left: 10%;  animation-delay: 2s; }
    .float-shape:nth-child(3) { width: 25px; height: 25px; background: var(--ig-orange); top: 60%;  right: 8%;  animation-delay: 4s; }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50%       { transform: translateY(-16px); }
    }
</style>
@endpush

@section('content')
<div class="hero">
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="float-shape"></div>

    <div class="hero-card">
        <div class="hero-logo">
            <i class="fab fa-instagram"></i>
        </div>

        <h1 class="hero-title">InstaBoard</h1>
        <p class="hero-subtitle">
            Connect your Instagram account to view your profile, explore your feed, and engage with comments — all in one beautiful dashboard.
        </p>

        <div class="features">
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-user"></i></div>
                <span>View your full <strong>profile details</strong> and stats</span>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-images"></i></div>
                <span>Browse your <strong>photo & reel feed</strong></span>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-comment-dots"></i></div>
                <span>Read and <strong>reply to comments</strong> on your posts</span>
            </div>
        </div>

        <a href="{{ route('instagram.auth.redirect') }}" class="btn-instagram">
            <i class="fab fa-instagram"></i>
            Continue with Instagram
        </a>

        <p class="hero-footer">
            By connecting, you agree to allow this app to access your Instagram Business account data.
            Your credentials are never stored. This app is in <strong>development mode</strong> — only testers added in the Meta dashboard can log in.
        </p>
    </div>
</div>
@endsection
