@extends('layouts.app')

@section('title', 'Beranda - Desa Padang Pelasan')

@section('content')
<!-- Hero Section -->
<section class="hero" style="background-image: linear-gradient(to right, rgba(23, 37, 84, 0.82), rgba(30, 58, 138, 0.65)), url('{{ asset('images/hero-bg.jpg') }}'); background-size: cover; background-position: center; background-attachment: fixed; text-align: center; justify-content: center; align-items: center;">
    
    <div class="hero-content" style="max-width: 800px; margin: 0 auto;">
        <h1 style="font-size: 5rem; text-transform: uppercase; letter-spacing: 2px;">Desa Padang Pelasan</h1>
        <p style="font-size: 1.35rem; color: #e2e8f0; max-width: 650px; margin: 0 auto 3rem;">
            Bersinergi Membangun Desa yang Mandiri, Sejahtera, dan Berdaya Saing Tinggi di Kabupaten Seluma.
        </p>
        
        <div class="hero-buttons" style="display: flex; gap: 1rem; justify-content: center;">
            <a href="{{ route('profil') }}" class="btn" style="background-color: var(--accent-color); color: var(--primary-dark); font-weight: 800; border-radius: 8px; box-shadow: 0 10px 20px rgba(251, 191, 36, 0.3); padding: 1rem 2.5rem;">
                JELAJAHI PROFIL
            </a>
            <a href="{{ route('berita') }}" class="btn" style="background-color: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.3); color: white; backdrop-filter: blur(10px); border-radius: 8px; padding: 1rem 2.5rem;">
                INFO TERKINI
            </a>
        </div>
    </div>
</section>

<!-- Floating Stats -->
<div class="container" style="position: relative; margin-top: -60px; z-index: 10;">
    <div class="glass" style="display: flex; justify-content: space-around; flex-wrap: wrap; background: rgba(255, 255, 255, 0.95); padding: 2.5rem 2rem; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); border: 2px solid white;">
        
        <div style="text-align: center; padding: 0 2rem; border-right: 1px solid #e2e8f0;">
            <div style="color: var(--primary-color); margin-bottom: 10px;">
                <svg style="width: 48px; height: 48px; margin: 0 auto;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <h3 style="font-size: 2.5rem; color: var(--primary-dark); font-weight: 800; line-height: 1;">1.224</h3>
            <p style="color: var(--text-light); font-weight: 600; text-transform: uppercase; letter-spacing: 1px; font-size: 0.9rem; margin-top: 5px;">Jiwa Penduduk</p>
        </div>

        <div style="text-align: center; padding: 0 2rem; border-right: 1px solid #e2e8f0;">
            <div style="color: var(--accent-color); margin-bottom: 10px;">
                <svg style="width: 48px; height: 48px; margin: 0 auto;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h3 style="font-size: 2.5rem; color: var(--primary-dark); font-weight: 800; line-height: 1;">1.533.000 <span style="font-size: 1.5rem;">Ha</span></h3>
            <p style="color: var(--text-light); font-weight: 600; text-transform: uppercase; letter-spacing: 1px; font-size: 0.9rem; margin-top: 5px;">Luas Wilayah</p>
        </div>

        <div style="text-align: center; padding: 0 2rem;">
            <div style="color: var(--primary-color); margin-bottom: 10px;">
                <svg style="width: 48px; height: 48px; margin: 0 auto;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            </div>
            <h3 style="font-size: 2.5rem; color: var(--primary-dark); font-weight: 800; line-height: 1;">3</h3>
            <p style="color: var(--text-light); font-weight: 600; text-transform: uppercase; letter-spacing: 1px; font-size: 0.9rem; margin-top: 5px;">Jumlah Dusun</p>
        </div>

    </div>
</div>

<!-- Berita Terkini Section -->
<section class="container">
    <h2 class="section-title">Berita Terkini</h2>
    
    @if($latestArticles->count() > 0)
        <div class="card-grid">
            @foreach($latestArticles as $article)
                <div class="card glass">
                    @if($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="card-img">
                    @else
                        <!-- Placeholder Image -->
                        <div class="card-img" style="display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, var(--primary-light), var(--primary-dark)); color: white; font-weight: bold;">
                            Desa Padang Pelasan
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
    @else
        <div style="text-align: center; color: var(--text-light); padding: 3rem; background: white; border-radius: 12px; box-shadow: var(--glass-shadow);">
            <p>Belum ada berita yang dipublikasikan.</p>
        </div>
    @endif
    
    <div style="text-align: center; margin-top: 3rem;">
        <a href="{{ route('berita') }}" class="btn btn-primary">Lihat Semua Berita</a>
    </div>
</section>
@endsection
