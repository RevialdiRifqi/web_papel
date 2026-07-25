@extends('layouts.app')

@section('title', 'Visi & Misi - Desa Padang Pelasan')

@section('content')

<!-- Header -->
<div style="background: linear-gradient(to right, rgba(23, 37, 84, 1), rgba(30, 58, 138, 0.9)); padding: 8rem 5% 5rem; position: relative; overflow: hidden; margin-top: 70px;">
    <div style="position: absolute; top: -100px; right: -50px; width: 400px; height: 400px; background: rgba(255,255,255,0.03); border-radius: 50%;"></div>
    <div style="position: absolute; bottom: -150px; left: -100px; width: 350px; height: 350px; background: rgba(255,255,255,0.03); border-radius: 50%;"></div>
    <div class="container" style="position: relative; z-index: 1;">
        <div style="margin-bottom: 1.5rem; color: rgba(255,255,255,0.7); font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
            <a href="{{ route('home') }}" style="color: rgba(255,255,255,0.7); text-decoration: none;">Beranda</a>
            <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <a href="{{ route('profil') }}" style="color: rgba(255,255,255,0.7); text-decoration: none;">Profil Desa</a>
            <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <span style="color: white; font-weight: 600;">Visi & Misi</span>
        </div>
        <h1 style="font-size: 3.5rem; font-weight: 800; color: white; margin-bottom: 1rem; letter-spacing: -0.5px;">Visi & Misi</h1>
        <p style="font-size: 1.15rem; color: rgba(255,255,255,0.8); font-weight: 400;">Arah dan cita-cita pembangunan Desa Padang Pelasan</p>
    </div>
</div>

<div class="page-content container" style="padding-top: 4rem; padding-bottom: 6rem;">
    <div style="display: flex; gap: 3rem; align-items: flex-start;">

        <!-- Konten Utama -->
        <div style="flex: 1; min-width: 0;">

            <!-- Visi Box -->
            <div style="background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%); border-radius: 20px; padding: 3rem; margin-bottom: 2rem; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -60px; right: -60px; width: 200px; height: 200px; background: rgba(255,255,255,0.05); border-radius: 50%;"></div>
                <div style="position: relative; z-index: 1;">
                    <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(251,191,36,0.2); border: 1px solid rgba(251,191,36,0.5); color: var(--accent-color); padding: 0.4rem 1rem; border-radius: 50px; font-size: 0.8rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 1.5rem;">
                        <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg>
                        Visi
                    </div>
                    <blockquote style="font-size: 1.5rem; font-weight: 700; color: white; line-height: 1.5; margin: 0; font-style: italic;">
                        "Terwujudnya Desa Padang Pelasan yang Maju, Mandiri, Religius, dan Sejahtera Berbasis Potensi Lokal dan Kegotongroyongan."
                    </blockquote>
                </div>
            </div>

            <!-- Misi Box -->
            <div class="glass" style="padding: 3rem; border-radius: 20px; background: white; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
                <h2 style="font-size: 1.8rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 2rem; margin-top: 0; display: flex; align-items: center; gap: 10px;">
                    <svg width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: var(--primary-color); flex-shrink: 0;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    Misi Desa
                </h2>

                @php
                $misi = [
                    ['no' => '01', 'title' => 'Peningkatan Sumber Daya Manusia', 'desc' => 'Meningkatkan kualitas sumber daya manusia melalui pendidikan formal, non-formal, dan keagamaan demi terwujudnya masyarakat yang cerdas dan berakhlak mulia.'],
                    ['no' => '02', 'title' => 'Tata Kelola Pemerintahan yang Baik', 'desc' => 'Meningkatkan tata kelola pemerintahan desa yang transparan, akuntabel, partisipatif, dan berorientasi pada pelayanan prima kepada seluruh masyarakat desa.'],
                    ['no' => '03', 'title' => 'Pertumbuhan Ekonomi Masyarakat', 'desc' => 'Mendorong pertumbuhan ekonomi masyarakat melalui pengembangan sektor pertanian, perkebunan, dan UMKM yang berbasis potensi lokal serta ramah lingkungan.'],
                    ['no' => '04', 'title' => 'Pelestarian Budaya & Kearifan Lokal', 'desc' => 'Memelihara, melestarikan, dan mengembangkan nilai-nilai budaya serta kearifan lokal sebagai identitas dan jati diri masyarakat Desa Padang Pelasan.'],
                    ['no' => '05', 'title' => 'Pembangunan Infrastruktur Berkualitas', 'desc' => 'Meningkatkan pembangunan infrastruktur desa yang berkualitas, merata, dan berkelanjutan guna mendukung peningkatan kesejahteraan seluruh lapisan masyarakat.'],
                ];
                @endphp

                @foreach($misi as $item)
                <div style="display: flex; gap: 1.5rem; margin-bottom: {{ !$loop->last ? '2rem' : '0' }}; padding-bottom: {{ !$loop->last ? '2rem' : '0' }}; border-bottom: {{ !$loop->last ? '1px solid #f1f5f9' : 'none' }};">
                    <div style="width: 48px; height: 48px; background: linear-gradient(135deg, var(--primary-dark), var(--primary-color)); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 800; font-size: 0.9rem; flex-shrink: 0;">{{ $item['no'] }}</div>
                    <div>
                        <h3 style="font-size: 1.05rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 0.5rem;">{{ $item['title'] }}</h3>
                        <p style="color: var(--text-light); line-height: 1.7; margin: 0; font-size: 0.95rem;">{{ $item['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>

        </div>

        <!-- Sidebar -->
        <div style="width: 300px; flex-shrink: 0;">
            <div class="glass" style="padding: 2rem; border-radius: 16px; background: white; border: 1px solid #e2e8f0; position: sticky; top: 100px;">
                <h3 style="font-size: 0.85rem; font-weight: 800; color: var(--primary-dark); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 1.5rem;">Halaman Profil</h3>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="margin-bottom: 0.5rem;"><a href="{{ route('profil') }}" style="color: var(--text-color); text-decoration: none; padding: 0.5rem 0.75rem; border-radius: 8px; display: block; font-size: 0.95rem;">Profil Desa</a></li>
                    <li style="margin-bottom: 0.5rem;"><a href="{{ route('sejarah') }}" style="color: var(--text-color); text-decoration: none; padding: 0.5rem 0.75rem; border-radius: 8px; display: block; font-size: 0.95rem;">Sejarah</a></li>
                    <li style="margin-bottom: 0.5rem;"><a href="{{ route('geografi') }}" style="color: var(--text-color); text-decoration: none; padding: 0.5rem 0.75rem; border-radius: 8px; display: block; font-size: 0.95rem;">Geografi</a></li>
                    <li style="margin-bottom: 0.5rem;"><a href="{{ route('visi-misi') }}" style="color: var(--primary-color); background: rgba(30, 64, 175, 0.08); text-decoration: none; padding: 0.5rem 0.75rem; border-radius: 8px; display: block; font-weight: 600; font-size: 0.95rem;">Visi & Misi</a></li>
                    <li><a href="{{ route('potensi') }}" style="color: var(--text-color); text-decoration: none; padding: 0.5rem 0.75rem; border-radius: 8px; display: block; font-size: 0.95rem;">Potensi Desa</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>

@endsection
