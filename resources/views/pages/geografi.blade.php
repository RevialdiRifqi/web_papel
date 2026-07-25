@extends('layouts.app')

@section('title', 'Geografi - Desa Padang Pelasan')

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
            <span style="color: white; font-weight: 600;">Geografi</span>
        </div>
        <h1 style="font-size: 3.5rem; font-weight: 800; color: white; margin-bottom: 1rem; letter-spacing: -0.5px;">Kondisi Geografis</h1>
        <p style="font-size: 1.15rem; color: rgba(255,255,255,0.8); font-weight: 400;">Letak wilayah, batas desa, dan peta Desa Padang Pelasan</p>
    </div>
</div>

<div class="page-content container" style="padding-top: 4rem; padding-bottom: 6rem;">
    <div style="display: flex; gap: 2.5rem; align-items: flex-start;">

        <!-- ===== KOLOM KIRI (Konten Utama) ===== -->
        <div style="flex: 1; min-width: 0;">

            <!-- Letak dan Aksesibilitas -->
            <div class="glass" style="padding: 2.5rem; border-radius: 20px; background: white; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px rgba(0,0,0,0.03); margin-bottom: 2rem;">
                <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 1.25rem; margin-top: 0;">Letak dan Aksesibilitas</h2>
                <p style="color: var(--text-color); line-height: 1.8; margin-bottom: 1rem;">Desa Padang Pelasan terletak di <strong>Kecamatan Air Periukan, Kabupaten Seluma, Provinsi Bengkulu</strong>, di sisi jalur jalan provinsi Bengkulu–Seluma. Jarak dari pusat Kota Bengkulu sekitar <strong>±32,5 kilometer</strong> dan dapat ditempuh melalui jalan darat dalam waktu lebih kurang satu jam.</p>
                <p style="color: var(--text-color); line-height: 1.8; margin-bottom: 0;">Posisi desa di pinggir jalur utama Bengkulu–Seluma memberikan kemudahan akses transportasi barang dan orang, termasuk untuk keperluan distribusi hasil pertanian ke pasar-pasar di kota. Akses ke fasilitas pemerintahan kabupaten dan layanan publik lainnya juga relatif terjangkau dari desa ini.</p>
            </div>

            <!-- Iklim dan Topografi -->
            <div class="glass" style="padding: 2.5rem; border-radius: 20px; background: white; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px rgba(0,0,0,0.03); margin-bottom: 2rem;">
                <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 1.25rem; margin-top: 0;">Iklim dan Topografi</h2>
                <p style="color: var(--text-color); line-height: 1.8; margin-bottom: 1rem;">Desa Padang Pelasan memiliki iklim tropis dengan curah hujan yang cukup merata sepanjang tahun. Suhu rata-rata harian berada di kisaran <strong>25°C – 33°C</strong> dengan kelembapan udara yang terjaga karena banyaknya vegetasi hijau berupa perkebunan sawit dan karet.</p>
                <p style="color: var(--text-color); line-height: 1.8; margin-bottom: 0;">Secara topografi, bentang alam desa ini berupa dataran rendah hingga sedikit bergelombang dengan kemiringan lahan yang relatif landai. Tekstur tanah yang gembur dan subur menjadikan wilayah ini sangat ideal untuk pengembangan tanaman industri dan pangan lokal.</p>
            </div>

            <!-- Peta Wilayah -->
            <div class="glass" style="border-radius: 20px; background: white; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px rgba(0,0,0,0.03); overflow: hidden;">
                <div style="padding: 1.5rem 2rem; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center;">
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <div style="width: 36px; height: 36px; background: #eff6ff; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                            <svg width="18" height="18" fill="none" stroke="#1e40af" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <p style="font-weight: 700; color: var(--primary-dark); margin: 0; font-size: 0.95rem;">Peta Wilayah Desa Padang Pelasan</p>
                            <p style="color: var(--text-light); font-size: 0.8rem; margin: 0;">Kec. Air Periukan · Kab. Seluma · Bengkulu</p>
                        </div>
                    </div>
                    <a href="https://www.google.com/maps/search/Desa+Padang+Pelasan,+Air+Periukan,+Seluma,+Bengkulu" target="_blank" style="display: flex; align-items: center; gap: 5px; color: var(--primary-color); text-decoration: none; font-size: 0.85rem; font-weight: 600;">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        Google Maps
                    </a>
                </div>
                <!-- Google Maps Embed - Desa Padang Pelasan, Kec. Air Periukan, Seluma, Bengkulu -->
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15929.34!2d102.5!3d-3.95!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e2097b2f1f3f3f3%3A0x0!2sPadang+Pelasan%2C+Air+Periukan%2C+Seluma%2C+Bengkulu!5e0!3m2!1sid!2sid!4v1690000000000!5m2!1sid!2sid"
                    width="100%"
                    height="420"
                    style="border: 0; display: block;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Peta Wilayah Desa Padang Pelasan">
                </iframe>
            </div>

        </div>

        <!-- ===== KOLOM KANAN (Sidebar) ===== -->
        <div style="width: 310px; flex-shrink: 0;">

            <!-- Batas Wilayah Card -->
            <div class="glass" style="padding: 2rem; border-radius: 16px; background: white; border: 1px solid #e2e8f0; box-shadow: 0 8px 25px rgba(0,0,0,0.04); margin-bottom: 1.5rem;">
                <h3 style="font-size: 0.85rem; font-weight: 800; color: var(--primary-dark); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 1.5rem;">BATAS WILAYAH</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
                    <div>
                        <p style="font-size: 0.7rem; font-weight: 700; color: var(--text-light); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.3rem;">UTARA</p>
                        <p style="font-weight: 700; color: var(--primary-dark); font-size: 0.9rem; margin: 0;">Desa Lubuk Betung</p>
                    </div>
                    <div>
                        <p style="font-size: 0.7rem; font-weight: 700; color: var(--text-light); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.3rem;">TIMUR</p>
                        <p style="font-weight: 700; color: var(--primary-dark); font-size: 0.9rem; margin: 0;">Desa Sukaraja</p>
                    </div>
                    <div>
                        <p style="font-size: 0.7rem; font-weight: 700; color: var(--text-light); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.3rem;">SELATAN</p>
                        <p style="font-weight: 700; color: var(--primary-dark); font-size: 0.9rem; margin: 0;">Desa Sukamaju</p>
                    </div>
                    <div>
                        <p style="font-size: 0.7rem; font-weight: 700; color: var(--text-light); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.3rem;">BARAT</p>
                        <p style="font-weight: 700; color: var(--primary-dark); font-size: 0.9rem; margin: 0;">Desa Air Periukan</p>
                    </div>
                </div>
            </div>

            <!-- Data Wilayah Card -->
            <div class="glass" style="padding: 2rem; border-radius: 16px; background: white; border: 1px solid #e2e8f0; box-shadow: 0 8px 25px rgba(0,0,0,0.04); margin-bottom: 1.5rem;">
                <h3 style="font-size: 0.85rem; font-weight: 800; color: var(--primary-dark); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 1.5rem;">DATA WILAYAH</h3>
                <div style="display: flex; flex-direction: column; gap: 0;">

                    <div style="display: flex; justify-content: space-between; padding: 0.65rem 0; border-bottom: 1px solid #f1f5f9;">
                        <span style="font-size: 0.85rem; color: var(--text-light);">Luas</span>
                        <span style="font-size: 0.85rem; font-weight: 700; color: var(--primary-dark);">543,09 ha</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 0.65rem 0; border-bottom: 1px solid #f1f5f9;">
                        <span style="font-size: 0.85rem; color: var(--text-light);">Jarak ke Ibukota</span>
                        <span style="font-size: 0.85rem; font-weight: 700; color: var(--primary-dark);">±32,5 km</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 0.65rem 0; border-bottom: 1px solid #f1f5f9;">
                        <span style="font-size: 0.85rem; color: var(--text-light);">Jalur Utama</span>
                        <span style="font-size: 0.85rem; font-weight: 700; color: var(--primary-dark);">Bengkulu–Seluma</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 0.65rem 0; border-bottom: 1px solid #f1f5f9;">
                        <span style="font-size: 0.85rem; color: var(--text-light);">Kecamatan</span>
                        <span style="font-size: 0.85rem; font-weight: 700; color: var(--primary-dark);">Air Periukan</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 0.65rem 0; border-bottom: 1px solid #f1f5f9;">
                        <span style="font-size: 0.85rem; color: var(--text-light);">Kabupaten</span>
                        <span style="font-size: 0.85rem; font-weight: 700; color: var(--primary-dark);">Seluma</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 0.65rem 0; border-bottom: 1px solid #f1f5f9;">
                        <span style="font-size: 0.85rem; color: var(--text-light);">Kode Pos</span>
                        <span style="font-size: 0.85rem; font-weight: 700; color: var(--primary-dark);">38881</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 0.65rem 0;">
                        <span style="font-size: 0.85rem; color: var(--text-light);">Dasar hukum batas</span>
                        <span style="font-size: 0.85rem; font-weight: 700; color: var(--primary-dark);">Perbup No. 87/2017</span>
                    </div>

                </div>
            </div>

            <!-- Halaman Terkait -->
            <div class="glass" style="padding: 2rem; border-radius: 16px; background: white; border: 1px solid #e2e8f0; box-shadow: 0 8px 25px rgba(0,0,0,0.04);">
                <h3 style="font-size: 0.85rem; font-weight: 800; color: var(--primary-dark); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 1.25rem;">Halaman Terkait</h3>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="margin-bottom: 0.4rem;"><a href="{{ route('profil') }}" style="color: var(--text-color); text-decoration: none; padding: 0.5rem 0.75rem; border-radius: 8px; display: block; font-size: 0.9rem; transition: background 0.2s;">Profil Desa</a></li>
                    <li style="margin-bottom: 0.4rem;"><a href="{{ route('sejarah') }}" style="color: var(--text-color); text-decoration: none; padding: 0.5rem 0.75rem; border-radius: 8px; display: block; font-size: 0.9rem;">Sejarah</a></li>
                    <li style="margin-bottom: 0.4rem;"><a href="{{ route('geografi') }}" style="color: var(--primary-color); background: rgba(30,64,175,0.08); text-decoration: none; padding: 0.5rem 0.75rem; border-radius: 8px; display: block; font-weight: 600; font-size: 0.9rem;">Geografi</a></li>
                    <li style="margin-bottom: 0.4rem;"><a href="{{ route('visi-misi') }}" style="color: var(--text-color); text-decoration: none; padding: 0.5rem 0.75rem; border-radius: 8px; display: block; font-size: 0.9rem;">Visi & Misi</a></li>
                    <li><a href="{{ route('potensi') }}" style="color: var(--text-color); text-decoration: none; padding: 0.5rem 0.75rem; border-radius: 8px; display: block; font-size: 0.9rem;">Potensi Desa</a></li>
                </ul>
            </div>

        </div>
    </div>
</div>

@endsection
