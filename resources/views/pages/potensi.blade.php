@extends('layouts.app')

@section('title', 'Potensi Desa - Desa Padang Pelasan')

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
            <span style="color: white; font-weight: 600;">Potensi Desa</span>
        </div>
        <h1 style="font-size: 3.5rem; font-weight: 800; color: white; margin-bottom: 1rem; letter-spacing: -0.5px;">Potensi Desa</h1>
        <p style="font-size: 1.15rem; color: rgba(255,255,255,0.8); font-weight: 400;">Keunggulan sumber daya alam, ekonomi, dan budaya Desa Padang Pelasan</p>
    </div>
</div>

<div class="page-content container" style="padding-top: 4rem; padding-bottom: 6rem;">
    <div style="display: flex; gap: 3rem; align-items: flex-start;">

        <!-- Konten Utama -->
        <div style="flex: 1; min-width: 0;">

            <!-- Potensi Cards Grid -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">

                <!-- Pertanian & Perkebunan -->
                <div class="glass" style="padding: 2rem; border-radius: 16px; background: white; border: 1px solid #e2e8f0; border-top: 4px solid #059669; box-shadow: 0 4px 20px rgba(0,0,0,0.04);">
                    <div style="width: 50px; height: 50px; background: #ecfdf5; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.25rem;">
                        <svg width="26" height="26" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 0.75rem;">Pertanian & Perkebunan</h3>
                    <p style="color: var(--text-light); line-height: 1.7; font-size: 0.9rem; margin-bottom: 1rem;">Sektor unggulan desa dengan komoditas utama kelapa sawit, karet, dan padi sawah yang menjadi sumber penghasilan sebagian besar warga.</p>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                        <span style="background: #ecfdf5; color: #065f46; padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.75rem; font-weight: 600;">Kelapa Sawit</span>
                        <span style="background: #ecfdf5; color: #065f46; padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.75rem; font-weight: 600;">Karet</span>
                        <span style="background: #ecfdf5; color: #065f46; padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.75rem; font-weight: 600;">Padi</span>
                    </div>
                </div>

                <!-- UMKM & Ekonomi Lokal -->
                <div class="glass" style="padding: 2rem; border-radius: 16px; background: white; border: 1px solid #e2e8f0; border-top: 4px solid #d97706; box-shadow: 0 4px 20px rgba(0,0,0,0.04);">
                    <div style="width: 50px; height: 50px; background: #fffbeb; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.25rem;">
                        <svg width="26" height="26" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    </div>
                    <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 0.75rem;">UMKM & Ekonomi Lokal</h3>
                    <p style="color: var(--text-light); line-height: 1.7; font-size: 0.9rem; margin-bottom: 1rem;">Berbagai usaha mikro, kecil, dan menengah yang dikelola warga desa untuk meningkatkan perekonomian keluarga secara mandiri dan berkelanjutan.</p>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                        <span style="background: #fffbeb; color: #92400e; padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.75rem; font-weight: 600;">Kuliner</span>
                        <span style="background: #fffbeb; color: #92400e; padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.75rem; font-weight: 600;">Kerajinan</span>
                        <span style="background: #fffbeb; color: #92400e; padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.75rem; font-weight: 600;">Perdagangan</span>
                    </div>
                </div>

                <!-- Sumber Daya Alam -->
                <div class="glass" style="padding: 2rem; border-radius: 16px; background: white; border: 1px solid #e2e8f0; border-top: 4px solid var(--primary-color); box-shadow: 0 4px 20px rgba(0,0,0,0.04);">
                    <div style="width: 50px; height: 50px; background: #eff6ff; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.25rem;">
                        <svg width="26" height="26" fill="none" stroke="#1e40af" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path></svg>
                    </div>
                    <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 0.75rem;">Sumber Daya Alam</h3>
                    <p style="color: var(--text-light); line-height: 1.7; font-size: 0.9rem; margin-bottom: 1rem;">Wilayah desa yang luas dengan lahan subur berpotensi untuk dikembangkan sebagai kawasan pertanian terpadu dan hortikultura unggulan.</p>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                        <span style="background: #eff6ff; color: #1e40af; padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.75rem; font-weight: 600;">Lahan Subur</span>
                        <span style="background: #eff6ff; color: #1e40af; padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.75rem; font-weight: 600;">Air Bersih</span>
                    </div>
                </div>

                <!-- Budaya & Sosial -->
                <div class="glass" style="padding: 2rem; border-radius: 16px; background: white; border: 1px solid #e2e8f0; border-top: 4px solid #7c3aed; box-shadow: 0 4px 20px rgba(0,0,0,0.04);">
                    <div style="width: 50px; height: 50px; background: #f5f3ff; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.25rem;">
                        <svg width="26" height="26" fill="none" stroke="#7c3aed" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 0.75rem;">Budaya & Sosial</h3>
                    <p style="color: var(--text-light); line-height: 1.7; font-size: 0.9rem; margin-bottom: 1rem;">Tradisi gotong royong yang kuat dan kearifan lokal yang masih terjaga menjadi modal sosial yang sangat berharga bagi pembangunan desa.</p>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                        <span style="background: #f5f3ff; color: #5b21b6; padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.75rem; font-weight: 600;">Gotong Royong</span>
                        <span style="background: #f5f3ff; color: #5b21b6; padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.75rem; font-weight: 600;">Tradisi Lokal</span>
                    </div>
                </div>
            </div>

            <!-- Komoditas Unggulan -->
            <div class="glass" style="padding: 3rem; border-radius: 20px; background: white; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
                <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 2rem; margin-top: 0;">Komoditas Unggulan Desa</h2>
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem;">
                    <div style="text-align: center; padding: 1.5rem; background: #f8fafc; border-radius: 12px;">
                        <div style="font-size: 2.5rem; margin-bottom: 0.75rem;">🌴</div>
                        <h4 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 0.5rem;">Kelapa Sawit</h4>
                        <p style="font-size: 0.85rem; color: var(--text-light); margin: 0;">Komoditas perkebunan utama dengan produktivitas tinggi</p>
                    </div>
                    <div style="text-align: center; padding: 1.5rem; background: #f8fafc; border-radius: 12px;">
                        <div style="font-size: 2.5rem; margin-bottom: 0.75rem;">🌿</div>
                        <h4 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 0.5rem;">Karet</h4>
                        <p style="font-size: 0.85rem; color: var(--text-light); margin: 0;">Sumber penghasilan utama bagi sebagian besar petani desa</p>
                    </div>
                    <div style="text-align: center; padding: 1.5rem; background: #f8fafc; border-radius: 12px;">
                        <div style="font-size: 2.5rem; margin-bottom: 0.75rem;">🌾</div>
                        <h4 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 0.5rem;">Padi Sawah</h4>
                        <p style="font-size: 0.85rem; color: var(--text-light); margin: 0;">Tanaman pangan yang mendukung ketahanan pangan lokal</p>
                    </div>
                </div>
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
                    <li style="margin-bottom: 0.5rem;"><a href="{{ route('visi-misi') }}" style="color: var(--text-color); text-decoration: none; padding: 0.5rem 0.75rem; border-radius: 8px; display: block; font-size: 0.95rem;">Visi & Misi</a></li>
                    <li><a href="{{ route('potensi') }}" style="color: var(--primary-color); background: rgba(30, 64, 175, 0.08); text-decoration: none; padding: 0.5rem 0.75rem; border-radius: 8px; display: block; font-weight: 600; font-size: 0.95rem;">Potensi Desa</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>

@endsection
