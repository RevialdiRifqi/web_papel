@extends('layouts.app')

@section('title', 'Berita & Informasi - Desa Padang Pelasan')

@section('content')
<div class="page-header">
    <div class="container">
        <h1>Berita & Informasi</h1>
        <p>Kabar terbaru dari Desa Padang Pelasan.</p>
    </div>
</div>

<div class="page-content container">
    @if($articles->count() > 0)
        <div class="card-grid">
            @foreach($articles as $article)
                <div class="card glass">
                    @if($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="card-img">
                    @else
                        <div class="card-img" style="display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, var(--primary-light), var(--primary-dark)); color: white; font-weight: bold;">
                            Berita Desa
                        </div>
                    @endif
                    
                    <div class="card-content">
                        <div class="card-date">{{ $article->created_at->format('d M Y') }}</div>
                        <h3 class="card-title">{{ $article->title }}</h3>
                        <p class="card-text">{{ Str::limit(strip_tags($article->content), 100) }}</p>
                        <a href="{{ route('berita.show', $article->slug) }}" class="btn btn-secondary" style="padding: 0.5rem 1.5rem; text-align: center;">Baca Selengkapnya</a>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Pagination (Basic Tailwind/Laravel default styles might need adjustment for our custom CSS) -->
        <div style="margin-top: 3rem; display: flex; justify-content: center;">
            {{ $articles->links('pagination::bootstrap-4') }} <!-- or default -->
        </div>
    @else
        <div style="text-align: center; color: var(--text-light); padding: 5rem 2rem; background: white; border-radius: 12px; box-shadow: var(--glass-shadow);">
            <svg style="width: 64px; height: 64px; margin: 0 auto 1rem; color: #cbd5e1;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l5 5v11a2 2 0 01-2 2z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 2v5h5M12 11v6M9 14h6"></path></svg>
            <h2>Belum ada berita</h2>
            <p>Saat ini belum ada berita atau informasi yang dipublikasikan.</p>
        </div>
    @endif
</div>
@endsection
