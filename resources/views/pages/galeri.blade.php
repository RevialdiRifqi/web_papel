@extends('layouts.app')
@section('title', 'Galeri - Desa Padang Pelasan')
@section('content')

<!-- Header -->
<div style="background: linear-gradient(to right, rgba(23, 37, 84, 1), rgba(30, 58, 138, 0.9)); padding: 8rem 5% 5rem; position: relative; overflow: hidden; margin-top: 70px;">
    <div style="position: absolute; top: -100px; right: -50px; width: 400px; height: 400px; background: rgba(255,255,255,0.03); border-radius: 50%;"></div>
    <div style="position: absolute; bottom: -150px; left: -100px; width: 350px; height: 350px; background: rgba(255,255,255,0.03); border-radius: 50%;"></div>
    <div class="container" style="position: relative; z-index: 1;">
        <div style="margin-bottom: 1.5rem; color: rgba(255,255,255,0.7); font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
            <a href="{{ route('home') }}" style="color: rgba(255,255,255,0.7); text-decoration: none; transition: color 0.3s;">Beranda</a>
            <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <span style="color: white; font-weight: 600;">Galeri</span>
        </div>
        <h1 style="font-size: 3.5rem; font-weight: 800; color: white; margin-bottom: 1rem; letter-spacing: -0.5px;">Galeri Desa</h1>
        <p style="font-size: 1.15rem; color: rgba(255,255,255,0.8); font-weight: 400;">Dokumentasi kegiatan dan pesona alam Desa Padang Pelasan</p>
    </div>
</div>

<div class="page-content container" style="padding-top: 4rem; padding-bottom: 6rem;">
    
    <div style="text-align: center; margin-bottom: 4rem;">
        <h2 style="font-size: 2.2rem; font-weight: 800; color: var(--primary-dark); margin-bottom: 1rem;">Dokumentasi Foto</h2>
        <div style="width: 80px; height: 4px; background: var(--accent-color); margin: 0 auto; border-radius: 2px;"></div>
    </div>

    @php
    $galeri = [
        ['judul' => 'Kegiatan Gotong Royong Warga', 'foto' => 'kegiatan-1.jpg', 'kategori' => 'Kegiatan'],
        ['judul' => 'Pemandangan Area Persawahan', 'foto' => 'alam-1.jpg', 'kategori' => 'Alam'],
        ['judul' => 'Acara Peringatan HUT RI', 'foto' => 'kegiatan-2.jpg', 'kategori' => 'Acara'],
        ['judul' => 'Musyawarah Desa (Musdes)', 'foto' => 'kegiatan-3.jpg', 'kategori' => 'Pemerintahan'],
        ['judul' => 'Keindahan Sungai Padang Pelasan', 'foto' => 'alam-2.jpg', 'kategori' => 'Alam'],
        ['judul' => 'Pembagian Bantuan Sosial', 'foto' => 'kegiatan-4.jpg', 'kategori' => 'Kegiatan']
    ];
    @endphp

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
        @foreach($galeri as $item)
        <div class="glass" style="border-radius: 16px; background: white; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.04); transition: transform 0.3s, box-shadow 0.3s;" onmouseover="this.style.transform='translateY(-6px)';this.style.boxShadow='0 16px 35px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='';this.style.boxShadow='0 4px 20px rgba(0,0,0,0.04)'">
            <div style="height: 250px; background: #f1f5f9; position: relative;">
                @if(file_exists(public_path('images/galeri/' . $item['foto'])))
                    <img src="{{ asset('images/galeri/' . $item['foto']) }}" alt="{{ $item['judul'] }}" style="width:100%; height:100%; object-fit:cover;">
                @else
                    <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; flex-direction:column; color:#94a3b8;">
                        <svg style="width:50px; height:50px; margin-bottom:0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span style="font-size:0.85rem;">Foto Belum Tersedia</span>
                    </div>
                @endif
                
                <div style="position: absolute; top: 1rem; left: 1rem; background: rgba(30, 58, 138, 0.8); backdrop-filter: blur(4px); color: white; padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.75rem; font-weight: 600;">
                    {{ $item['kategori'] }}
                </div>
            </div>
            <div style="padding: 1.25rem;">
                <h3 style="font-size: 1.05rem; font-weight: 700; color: var(--primary-dark); margin: 0;">{{ $item['judul'] }}</h3>
            </div>
        </div>
        @endforeach
    </div>

</div>

<!-- Panduan Upload Foto -->
<div style="background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 2rem 5%;">
    <div class="container">
        <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 12px; padding: 1.25rem 1.5rem; display: flex; align-items: flex-start; gap: 0.75rem;">
            <svg width="20" height="20" fill="none" stroke="#1e40af" viewBox="0 0 24 24" style="flex-shrink:0; margin-top: 2px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <div>
                <p style="font-weight: 700; color: #1e40af; margin: 0 0 0.25rem; font-size: 0.9rem;">Cara Menambahkan Foto Galeri</p>
                <p style="color: #3b82f6; font-size: 0.85rem; margin: 0;">Buat folder <code style="background: #dbeafe; padding: 0 4px; border-radius: 4px;">public/images/galeri/</code> lalu simpan foto-foto Anda di sana sesuai dengan nama file yang tertera pada kode di <code style="background: #dbeafe; padding: 0 4px; border-radius: 4px;">galeri.blade.php</code>, atau tambahkan foto baru dengan mengubah file tersebut.</p>
            </div>
        </div>
    </div>
</div>
@endsection
