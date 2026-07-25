@extends('layouts.app')
@section('title', 'Fasilitas Umum - Desa Padang Pelasan')
@section('content')
<div style="background: linear-gradient(to right, rgba(23, 37, 84, 1), rgba(30, 58, 138, 0.9)); padding: 8rem 5% 5rem; position: relative; overflow: hidden; margin-top: 70px;">
    <div style="position: absolute; top: -100px; right: -50px; width: 400px; height: 400px; background: rgba(255,255,255,0.03); border-radius: 50%;"></div>
    <div class="container" style="position: relative; z-index: 1;">
        <div style="margin-bottom: 1.5rem; color: rgba(255,255,255,0.7); font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
            <a href="{{ route('home') }}" style="color: rgba(255,255,255,0.7); text-decoration: none;">Beranda</a>
            <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <a href="{{ route('fasilitas') }}" style="color: rgba(255,255,255,0.7); text-decoration: none;">Fasilitas</a>
            <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <span style="color: white; font-weight: 600;">Fasilitas Umum</span>
        </div>
        <h1 style="font-size: 3.5rem; font-weight: 800; color: white; margin-bottom: 1rem; letter-spacing: -0.5px;">Fasilitas Umum</h1>
        <p style="font-size: 1.15rem; color: rgba(255,255,255,0.8);">Sarana umum yang tersedia untuk keperluan masyarakat desa</p>
    </div>
</div>
<div class="page-content container" style="padding-top: 4rem; padding-bottom: 6rem;">
    <div style="display: flex; gap: 1rem; margin-bottom: 3rem; flex-wrap: wrap;">
        <a href="{{ route('fasilitas') }}" style="padding: 0.6rem 1.5rem; border-radius: 50px; font-weight: 600; font-size: 0.9rem; text-decoration: none; background: white; color: var(--text-color); border: 1px solid #e2e8f0;">Semua</a>
        <a href="{{ route('fasilitas.umum') }}" style="padding: 0.6rem 1.5rem; border-radius: 50px; font-weight: 700; font-size: 0.9rem; text-decoration: none; background: var(--primary-dark); color: white;">Fasilitas Umum</a>
        <a href="{{ route('fasilitas.kesehatan') }}" style="padding: 0.6rem 1.5rem; border-radius: 50px; font-weight: 600; font-size: 0.9rem; text-decoration: none; background: white; color: var(--text-color); border: 1px solid #e2e8f0;">Fasilitas Kesehatan</a>
        <a href="{{ route('fasilitas.pendidikan') }}" style="padding: 0.6rem 1.5rem; border-radius: 50px; font-weight: 600; font-size: 0.9rem; text-decoration: none; background: white; color: var(--text-color); border: 1px solid #e2e8f0;">Fasilitas Pendidikan</a>
    </div>
    @php
    $items = [
        ['nama' => 'Masjid Al-Mujahidin', 'deskripsi' => 'Masjid utama Desa Padang Pelasan yang menjadi pusat kegiatan ibadah, pengajian rutin, dan berbagai kegiatan sosial keagamaan masyarakat desa.', 'icon' => '🕌', 'foto' => 'fasilitas/masjid-almujahidin.jpg', 'warna' => '#e0e7ff'],
        ['nama' => 'Masjid Al-Mukhlisin', 'deskripsi' => 'Masjid Al-Mukhlisin yang terletak di pinggir jalan utama desa, melayani warga sekitar untuk kegiatan ibadah dan keagamaan sehari-hari.', 'icon' => '🕌', 'foto' => 'fasilitas/masjid-almukhlisin.jpg', 'warna' => '#e0e7ff'],
        ['nama' => 'Masjid Al-Hasani', 'deskripsi' => 'Masjid dengan atap merah khas yang menjadi tempat ibadah bagi warga di dusun wilayah Desa Padang Pelasan.', 'icon' => '🕌', 'foto' => 'fasilitas/masjid-alhasani.jpg', 'warna' => '#e0e7ff'],
        ['nama' => 'Kantor Desa', 'deskripsi' => 'Kantor pelayanan administrasi desa tempat warga mengurus berbagai keperluan surat-menyurat dan administrasi kependudukan.', 'icon' => '🏢', 'foto' => 'fasilitas/kantor-desa.jpg', 'warna' => '#e0e7ff'],
        ['nama' => 'Posyandu', 'deskripsi' => 'Pos pelayanan terpadu yang menyelenggarakan pemeriksaan kesehatan rutin bagi ibu hamil, balita, dan warga desa.', 'icon' => '🏥', 'foto' => null, 'warna' => '#d1fae5'],
        ['nama' => 'Lapangan Olahraga', 'deskripsi' => 'Lapangan serbaguna yang dimanfaatkan untuk kegiatan olahraga seperti sepak bola, voli, dan acara kemasyarakatan desa.', 'icon' => '⚽', 'foto' => 'fasilitas/lapangan.jpg', 'warna' => '#e0e7ff'],
    ];
    @endphp
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.75rem;">
        @foreach($items as $f)
        <div class="glass" style="border-radius: 16px; background: white; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.04); transition: transform 0.3s, box-shadow 0.3s;" onmouseover="this.style.transform='translateY(-6px)';this.style.boxShadow='0 16px 35px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='';this.style.boxShadow='0 4px 20px rgba(0,0,0,0.04)'">
            <div style="height: 220px; background: linear-gradient(135deg, {{ $f['warna'] }}, #c7d2fe); display: flex; flex-direction: column; align-items: center; justify-content: center; font-size: 4.5rem; position: relative;">
                @if(file_exists(public_path('images/' . $f['foto'])))
                    <img src="{{ asset('images/' . $f['foto']) }}" alt="{{ $f['nama'] }}" style="width:100%; height:100%; object-fit:cover; position:absolute; top:0; left:0;">
                @else
                    <span>{{ $f['icon'] }}</span>
                    <p style="font-size: 0.72rem; color: #6b7280; margin: 0.5rem 0 0; font-weight: 500; position: relative;">Foto belum tersedia</p>
                @endif
            </div>
            <div style="padding: 1.5rem;">
                <h3 style="font-size: 1.05rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 0.6rem;">{{ $f['nama'] }}</h3>
                <p style="font-size: 0.875rem; color: var(--text-light); line-height: 1.6; margin: 0;">{{ $f['deskripsi'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
