@extends('layouts.app')

@section('title', 'Profil - Desa Padang Pelasan')

@section('content')

<!-- Header Profil Desa -->
<div style="background: linear-gradient(to right, rgba(23, 37, 84, 1), rgba(30, 58, 138, 0.9)); padding: 8rem 5% 5rem; position: relative; overflow: hidden; margin-top: 70px;">
    <!-- Dekorasi Lingkaran ala desain -->
    <div style="position: absolute; top: -100px; right: -50px; width: 400px; height: 400px; background: rgba(255,255,255,0.03); border-radius: 50%;"></div>
    <div style="position: absolute; bottom: -150px; left: -100px; width: 350px; height: 350px; background: rgba(255,255,255,0.03); border-radius: 50%;"></div>
    
    <div class="container" style="position: relative; z-index: 1;">
        <!-- Breadcrumb -->
        <div style="margin-bottom: 1.5rem; color: rgba(255,255,255,0.7); font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
            <a href="{{ route('home') }}" style="color: rgba(255,255,255,0.7); text-decoration: none; transition: color 0.3s;">Beranda</a> 
            <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <span style="color: white; font-weight: 600;">Profil Desa</span>
        </div>
        
        <!-- Judul -->
        <h1 style="font-size: 3.5rem; font-weight: 800; color: white; margin-bottom: 1rem; letter-spacing: -0.5px;">Profil Desa Padang Pelasan</h1>
        <p style="font-size: 1.15rem; color: rgba(255,255,255,0.8); font-weight: 400;">Kecamatan Air Periukan, Kabupaten Seluma, Provinsi Bengkulu</p>
    </div>
</div>

<div class="page-content container" style="padding-top: 4rem;">
    
    <!-- Baris Pertama: Gambaran Umum & Data Administratif -->
    <div style="display: flex; gap: 3rem; align-items: flex-start; margin-bottom: 4rem;">
        
        <!-- Bagian Kiri (Gambaran Umum) -->
        <div style="flex: 1;">
            <div class="prose" style="max-width: 100%;">
                <h2 style="font-size: 1.8rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 1.5rem; margin-top: 0;">Gambaran Umum</h2>
                <p>Desa Padang Pelasan merupakan salah satu desa yang terletak di Kecamatan Air Periukan, Kabupaten Seluma, Provinsi Bengkulu. Desa ini memiliki sejarah panjang yang berkaitan dengan kearifan lokal masyarakat adat setempat.</p>
                <p>Masyarakat Desa Padang Pelasan mayoritas bermata pencaharian sebagai petani, dengan komoditas unggulan seperti kelapa sawit, karet, dan padi sawah. Desa ini terus berkembang dengan semangat gotong royong warga.</p>
                
                <h3 style="font-size: 1.3rem; margin-top: 2rem; margin-bottom: 1rem; color: var(--primary-dark);">Visi</h3>
                <p><em>"Terwujudnya Desa Padang Pelasan yang Maju, Mandiri, Religius, dan Sejahtera Berbasis Potensi Lokal dan Kegotongroyongan."</em></p>
                
                <h3 style="font-size: 1.3rem; margin-top: 2rem; margin-bottom: 1rem; color: var(--primary-dark);">Misi</h3>
                <ul style="padding-left: 1.5rem; margin-bottom: 1.5rem; color: var(--text-color);">
                    <li style="margin-bottom: 0.5rem;">Meningkatkan kualitas sumber daya manusia melalui pendidikan dan keagamaan.</li>
                    <li style="margin-bottom: 0.5rem;">Meningkatkan tata kelola pemerintahan desa yang transparan, akuntabel, dan melayani.</li>
                    <li style="margin-bottom: 0.5rem;">Mendorong pertumbuhan ekonomi masyarakat melalui pengembangan sektor pertanian dan UMKM.</li>
                    <li style="margin-bottom: 0.5rem;">Memelihara dan mengembangkan budaya serta kearifan lokal.</li>
                    <li style="margin-bottom: 0.5rem;">Meningkatkan pembangunan infrastruktur desa yang berkualitas dan merata.</li>
                </ul>
            </div>
        </div>

        <!-- Bagian Kanan (Data Administratif) -->
        <div style="width: 380px; flex-shrink: 0;">
            <div class="glass" style="padding: 2.5rem 2rem; border-radius: 20px; border: 1px solid #e2e8f0; background: white; box-shadow: 0 15px 35px rgba(0,0,0,0.03);">
                <h3 style="font-size: 0.95rem; color: var(--primary-dark); font-weight: 800; margin-bottom: 2rem; letter-spacing: 1px; text-transform: uppercase;">DATA ADMINISTRATIF</h3>
                
                <div style="margin-bottom: 1.25rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.75rem;">
                    <p style="font-size: 0.7rem; color: var(--text-light); font-weight: 700; text-transform: uppercase; margin-bottom: 0.25rem; letter-spacing: 0.5px;">Nama Desa</p>
                    <p style="font-weight: 600; color: var(--text-color); font-size: 0.95rem; margin: 0;">Padang Pelasan</p>
                </div>
                
                <div style="margin-bottom: 1.25rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.75rem;">
                    <p style="font-size: 0.7rem; color: var(--text-light); font-weight: 700; text-transform: uppercase; margin-bottom: 0.25rem; letter-spacing: 0.5px;">Kecamatan</p>
                    <p style="font-weight: 600; color: var(--text-color); font-size: 0.95rem; margin: 0;">Air Periukan</p>
                </div>
                
                <div style="margin-bottom: 1.25rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.75rem;">
                    <p style="font-size: 0.7rem; color: var(--text-light); font-weight: 700; text-transform: uppercase; margin-bottom: 0.25rem; letter-spacing: 0.5px;">Kabupaten</p>
                    <p style="font-weight: 600; color: var(--text-color); font-size: 0.95rem; margin: 0;">Seluma</p>
                </div>

                <div style="margin-bottom: 1.25rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.75rem;">
                    <p style="font-size: 0.7rem; color: var(--text-light); font-weight: 700; text-transform: uppercase; margin-bottom: 0.25rem; letter-spacing: 0.5px;">Provinsi</p>
                    <p style="font-weight: 600; color: var(--text-color); font-size: 0.95rem; margin: 0;">Bengkulu</p>
                </div>

                <div style="margin-bottom: 1.25rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.75rem;">
                    <p style="font-size: 0.7rem; color: var(--text-light); font-weight: 700; text-transform: uppercase; margin-bottom: 0.25rem; letter-spacing: 0.5px;">Kode Pos</p>
                    <p style="font-weight: 600; color: var(--text-color); font-size: 0.95rem; margin: 0;">38881</p>
                </div>

                <div style="margin-bottom: 1.25rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.75rem;">
                    <p style="font-size: 0.7rem; color: var(--text-light); font-weight: 700; text-transform: uppercase; margin-bottom: 0.25rem; letter-spacing: 0.5px;">Dasar Hukum Batas</p>
                    <p style="font-weight: 600; color: var(--text-color); font-size: 0.95rem; margin: 0;">Perbup Seluma No. 87/2017</p>
                </div>

                <div style="margin-bottom: 1.25rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.75rem;">
                    <p style="font-size: 0.7rem; color: var(--text-light); font-weight: 700; text-transform: uppercase; margin-bottom: 0.25rem; letter-spacing: 0.5px;">Luas Wilayah</p>
                    <p style="font-weight: 600; color: var(--text-color); font-size: 0.95rem; margin: 0;">543,09 hektar</p>
                </div>

                <div style="margin-bottom: 0;">
                    <p style="font-size: 0.7rem; color: var(--text-light); font-weight: 700; text-transform: uppercase; margin-bottom: 0.25rem; letter-spacing: 0.5px;">Status Desa</p>
                    <p style="font-weight: 600; color: var(--text-color); font-size: 0.95rem; margin: 0;">Berkembang</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Baris Kedua: Data Kependudukan -->
    <div style="margin-bottom: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--primary-dark); margin: 0;">Data Kependudukan</h2>
            <span style="font-size: 0.85rem; color: var(--text-light);">Sumber: Data Desa Tahun 2024</span>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1.5rem;">
            <!-- Jiwa Card -->
            <div class="glass" style="padding: 1.5rem; border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: 0 4px 15px rgba(0,0,0,0.03); text-align: left; background: white;">
                <div style="width: 45px; height: 45px; border-radius: 50%; border: 1px solid #10b981; color: #10b981; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;">
                    <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <h3 style="font-size: 2.2rem; color: #059669; font-weight: 800; line-height: 1; margin-bottom: 0.5rem;">1.224</h3>
                <p style="color: var(--text-light); font-size: 0.9rem; margin: 0; font-weight: 500;">Jiwa</p>
            </div>

            <!-- KK Card -->
            <div class="glass" style="padding: 1.5rem; border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: 0 4px 15px rgba(0,0,0,0.03); text-align: left; background: white;">
                <div style="width: 45px; height: 45px; border-radius: 50%; border: 1px solid #64748b; color: #475569; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;">
                    <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <h3 style="font-size: 2.2rem; color: var(--primary-dark); font-weight: 800; line-height: 1; margin-bottom: 0.5rem;">512</h3>
                <p style="color: var(--text-light); font-size: 0.9rem; margin: 0; font-weight: 500;">Kepala Keluarga</p>
            </div>
            
            <!-- Laki-laki -->
            <div class="glass" style="padding: 1.5rem; border-radius: 16px; border: 1px solid #fde68a; border-top: 3px solid #f59e0b; box-shadow: 0 4px 15px rgba(245, 158, 11, 0.05); text-align: left; background: white;">
                <div style="width: 45px; height: 45px; border-radius: 50%; background: #fffbeb; color: #d97706; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;">
                    <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
                <h3 style="font-size: 2.2rem; color: #d97706; font-weight: 800; line-height: 1; margin-bottom: 0.5rem;">860</h3>
                <p style="color: var(--text-light); font-size: 0.9rem; margin: 0; font-weight: 500;">Laki-laki</p>
            </div>

            <!-- Perempuan -->
            <div class="glass" style="padding: 1.5rem; border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: 0 4px 15px rgba(0,0,0,0.03); text-align: left; background: white;">
                <div style="width: 45px; height: 45px; border-radius: 50%; background: #f8fafc; color: #64748b; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;">
                    <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
                <h3 style="font-size: 2.2rem; color: var(--primary-dark); font-weight: 800; line-height: 1; margin-bottom: 0.5rem;">856</h3>
                <p style="color: var(--text-light); font-size: 0.9rem; margin: 0; font-weight: 500;">Perempuan</p>
            </div>
        </div>
    </div>
</div>
@endsection
