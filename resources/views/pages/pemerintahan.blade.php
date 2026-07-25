@extends('layouts.app')
@section('title', 'Pemerintahan - Desa Padang Pelasan')
@section('content')

<!-- Header -->
<div style="background: linear-gradient(to right, rgba(23, 37, 84, 1), rgba(30, 58, 138, 0.9)); padding: 8rem 5% 5rem; position: relative; overflow: hidden; margin-top: 70px;">
    <div style="position: absolute; top: -100px; right: -50px; width: 400px; height: 400px; background: rgba(255,255,255,0.03); border-radius: 50%;"></div>
    <div style="position: absolute; bottom: -150px; left: -100px; width: 350px; height: 350px; background: rgba(255,255,255,0.03); border-radius: 50%;"></div>
    <div class="container" style="position: relative; z-index: 1;">
        <div style="margin-bottom: 1.5rem; color: rgba(255,255,255,0.7); font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
            <a href="{{ route('home') }}" style="color: rgba(255,255,255,0.7); text-decoration: none; transition: color 0.3s;">Beranda</a>
            <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <span style="color: white; font-weight: 600;">Pemerintahan</span>
        </div>
        <h1 style="font-size: 3.5rem; font-weight: 800; color: white; margin-bottom: 1rem; letter-spacing: -0.5px;">Pemerintahan Desa</h1>
        <p style="font-size: 1.15rem; color: rgba(255,255,255,0.8); font-weight: 400;">Struktur Organisasi dan Aparatur Pemerintahan Desa Padang Pelasan</p>
    </div>
</div>

<div class="page-content container" style="padding-top: 4rem; padding-bottom: 6rem;">
    
    <div style="text-align: center; margin-bottom: 4rem;">
        <h2 style="font-size: 2.2rem; font-weight: 800; color: var(--primary-dark); margin-bottom: 1rem;">Struktur Organisasi</h2>
        <div style="width: 80px; height: 4px; background: var(--accent-color); margin: 0 auto; border-radius: 2px;"></div>
        <p style="color: var(--text-light); margin-top: 1.5rem; max-width: 700px; margin-left: auto; margin-right: auto; line-height: 1.8;">Pemerintahan Desa Padang Pelasan dipimpin oleh Kepala Desa dan dibantu oleh perangkat desa yang terdiri dari Sekretariat Desa, Pelaksana Teknis, dan Pelaksana Kewilayahan.</p>
    </div>

    @php
    $aparatur = [
        [
            'jabatan' => 'Kepala Desa',
            'nama' => 'Nama Kepala Desa',
            'foto' => 'kades.jpg',
            'tipe' => 'utama'
        ],
        [
            'jabatan' => 'Sekretaris Desa',
            'nama' => 'Nama Sekdes',
            'foto' => 'sekdes.jpg',
            'tipe' => 'utama'
        ],
        [
            'jabatan' => 'Kaur Keuangan',
            'nama' => 'Nama Kaur',
            'foto' => 'kaur-keuangan.jpg',
            'tipe' => 'staf'
        ],
        [
            'jabatan' => 'Kaur Umum & Perencanaan',
            'nama' => 'Nama Kaur',
            'foto' => 'kaur-umum.jpg',
            'tipe' => 'staf'
        ],
        [
            'jabatan' => 'Kasi Pemerintahan',
            'nama' => 'Nama Kasi',
            'foto' => 'kasi-pem.jpg',
            'tipe' => 'staf'
        ],
        [
            'jabatan' => 'Kasi Kesejahteraan & Pelayanan',
            'nama' => 'Nama Kasi',
            'foto' => 'kasi-kesra.jpg',
            'tipe' => 'staf'
        ],
        [
            'jabatan' => 'Kepala Dusun I',
            'nama' => 'Nama Kadus',
            'foto' => 'kadus-1.jpg',
            'tipe' => 'staf'
        ],
        [
            'jabatan' => 'Kepala Dusun II',
            'nama' => 'Nama Kadus',
            'foto' => 'kadus-2.jpg',
            'tipe' => 'staf'
        ],
        [
            'jabatan' => 'Kepala Dusun III',
            'nama' => 'Nama Kadus',
            'foto' => 'kadus-3.jpg',
            'tipe' => 'staf'
        ]
    ];
    @endphp

    <!-- Pimpinan -->
    <div style="display: flex; justify-content: center; gap: 2rem; flex-wrap: wrap; margin-bottom: 3rem;">
        @foreach($aparatur as $a)
            @if($a['tipe'] == 'utama')
            <div class="glass" style="width: 320px; border-radius: 20px; background: white; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: center; padding-bottom: 2rem; transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform=''">
                <div style="height: 120px; background: linear-gradient(135deg, var(--primary-dark), var(--primary-color)); margin-bottom: 80px; position: relative;">
                    <div style="width: 150px; height: 150px; border-radius: 50%; background: #f1f5f9; border: 5px solid white; position: absolute; bottom: -75px; left: 50%; transform: translateX(-50%); overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1); display: flex; align-items: center; justify-content: center;">
                        @if(file_exists(public_path('images/aparatur/' . $a['foto'])))
                            <img src="{{ asset('images/aparatur/' . $a['foto']) }}" alt="{{ $a['nama'] }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <svg style="width: 60px; height: 60px; color: #cbd5e1;" fill="currentColor" viewBox="0 0 24 24"><path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                        @endif
                    </div>
                </div>
                <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--primary-dark); margin: 0 0 0.25rem;">{{ $a['nama'] }}</h3>
                <p style="color: var(--accent-color); font-weight: 700; font-size: 0.95rem; margin: 0; text-transform: uppercase; letter-spacing: 1px;">{{ $a['jabatan'] }}</p>
            </div>
            @endif
        @endforeach
    </div>

    <!-- Staf dan Perangkat Lainnya -->
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 2rem;">
        @foreach($aparatur as $a)
            @if($a['tipe'] == 'staf')
            <div class="glass" style="border-radius: 16px; background: white; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.03); text-align: center; padding: 2rem 1rem; transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform=''">
                <div style="width: 120px; height: 120px; border-radius: 50%; background: #f8fafc; border: 4px solid #e0e7ff; margin: 0 auto 1.5rem; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                    @if(file_exists(public_path('images/aparatur/' . $a['foto'])))
                        <img src="{{ asset('images/aparatur/' . $a['foto']) }}" alt="{{ $a['nama'] }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <svg style="width: 50px; height: 50px; color: #cbd5e1;" fill="currentColor" viewBox="0 0 24 24"><path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    @endif
                </div>
                <h3 style="font-size: 1.1rem; font-weight: 700; color: var(--primary-dark); margin: 0 0 0.25rem;">{{ $a['nama'] }}</h3>
                <p style="color: var(--primary-color); font-weight: 600; font-size: 0.85rem; margin: 0; text-transform: uppercase;">{{ $a['jabatan'] }}</p>
            </div>
            @endif
        @endforeach
    </div>

</div>

<!-- Panduan Upload Foto -->
<div style="background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 2rem 5%;">
    <div class="container">
        <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 12px; padding: 1.25rem 1.5rem; display: flex; align-items: flex-start; gap: 0.75rem;">
            <svg width="20" height="20" fill="none" stroke="#1e40af" viewBox="0 0 24 24" style="flex-shrink:0; margin-top: 2px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <div>
                <p style="font-weight: 700; color: #1e40af; margin: 0 0 0.25rem; font-size: 0.9rem;">Cara Menambahkan Foto Perangkat Desa</p>
                <p style="color: #3b82f6; font-size: 0.85rem; margin: 0;">Buat folder <code style="background: #dbeafe; padding: 0 4px; border-radius: 4px;">public/images/aparatur/</code> lalu simpan foto dengan nama: <code style="background: #dbeafe; padding: 0 4px; border-radius: 4px;">kades.jpg</code>, <code style="background: #dbeafe; padding: 0 4px; border-radius: 4px;">sekdes.jpg</code>, <code style="background: #dbeafe; padding: 0 4px; border-radius: 4px;">kaur-keuangan.jpg</code>, dll. Jika butuh mengubah nama/jabatan, Anda bisa mengeditnya langsung di file <code style="background: #dbeafe; padding: 0 4px; border-radius: 4px;">pemerintahan.blade.php</code>.</p>
            </div>
        </div>
    </div>
</div>

@endsection
