@extends('layouts.app')

@section('title', $article->title . ' - Desa Padang Pelasan')

@section('content')
<div class="page-header" style="padding: 8rem 5% 3rem;">
    <div class="container">
        <!-- Breadcrumb basic -->
        <div style="margin-bottom: 1rem; font-size: 0.9rem; color: rgba(255,255,255,0.8);">
            <a href="{{ route('home') }}" style="color: white; text-decoration: none;">Beranda</a> &raquo; 
            <a href="{{ route('berita') }}" style="color: white; text-decoration: none;">Berita</a> &raquo; 
            <span>Detail</span>
        </div>
        <h1 style="font-size: 2.5rem; text-align: left;">{{ $article->title }}</h1>
        <p style="text-align: left; opacity: 0.8; margin-top: 0.5rem;">
            📅 {{ $article->created_at->format('d F Y') }}
        </p>
    </div>
</div>

<div class="page-content container">
    <div class="prose glass" style="padding: 3rem; background: white;">
        @if($article->image)
            <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" style="width: 100%; max-height: 400px; object-fit: cover; border-radius: 12px; margin-bottom: 2rem;">
        @endif
        
        <div class="article-content" style="line-height: 1.8;">
            {!! nl2br(e($article->content)) !!}
        </div>
        
        <div style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid #e2e8f0;">
            <a href="{{ route('berita') }}" class="btn btn-secondary">&larr; Kembali ke Daftar Berita</a>
        </div>
    </div>
</div>
@endsection
