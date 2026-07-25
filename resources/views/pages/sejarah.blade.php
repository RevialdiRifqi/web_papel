@extends('layouts.app')

@section('title', 'Sejarah - Desa Padang Pelasan')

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
            <span style="color: white; font-weight: 600;">Sejarah</span>
        </div>
        <h1 style="font-size: 3.5rem; font-weight: 800; color: white; margin-bottom: 1rem; letter-spacing: -0.5px;">Sejarah Desa</h1>
        <p style="font-size: 1.15rem; color: rgba(255,255,255,0.8); font-weight: 400;">Perjalanan panjang terbentuknya Desa Padang Pelasan</p>
    </div>
</div>

<div class="page-content container" style="padding-top: 4rem; padding-bottom: 6rem;">
    
    <!-- Timeline section -->
    <div style="display: flex; gap: 3rem; flex-wrap: wrap; align-items: flex-start;">
        
        <!-- Konten Utama -->
        <div style="flex: 1; min-width: 0;">
            <div class="glass" style="padding: 3rem; border-radius: 20px; background: white; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px rgba(0,0,0,0.03); margin-bottom: 2rem;">
                <h2 style="font-size: 1.8rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 1.5rem; margin-top: 0; display: flex; align-items: center; gap: 10px;">
                    <svg width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: var(--primary-color); flex-shrink: 0;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Asal-Usul Nama Desa
                </h2>
                <p style="color: var(--text-color); line-height: 1.8; margin-bottom: 1.5rem;">Desa Padang Pelasan merupakan salah satu desa tertua di Kecamatan Air Periukan, Kabupaten Seluma. Nama "Padang Pelasan" berasal dari kondisi geografis wilayah yang dahulunya berupa padang terbuka luas yang dihuni oleh tanaman pelasan — sejenis tumbuhan liar khas daerah tersebut.</p>
                <p style="color: var(--text-color); line-height: 1.8; margin-bottom: 1.5rem;">Wilayah ini mulai dibuka dan dihuni secara permanen oleh para pemukim yang berasal dari daerah sekitar Bengkulu, yang kemudian membuka lahan untuk pertanian dan membangun komunitas yang solid. Semangat kebersamaan dan gotong royong telah menjadi landasan kuat sejak berdirinya desa ini.</p>
                <p style="color: var(--text-color); line-height: 1.8;">Generasi demi generasi terus mewarisi nilai-nilai luhur para pendiri desa. Hingga kini, Desa Padang Pelasan terus berkembang menjadi desa yang semakin mandiri dengan tetap menjaga kearifan lokal dan identitas budayanya.</p>
            </div>

            <div class="glass" style="padding: 3rem; border-radius: 20px; background: white; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px rgba(0,0,0,0.03); margin-bottom: 2rem;">
                <h2 style="font-size: 1.8rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 2rem; margin-top: 0; display: flex; align-items: center; gap: 10px;">
                    <svg width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: var(--primary-color); flex-shrink: 0;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    Linimasa Perkembangan Desa
                </h2>

                <!-- Timeline items -->
                <div style="position: relative; padding-left: 2rem;">
                    <div style="position: absolute; left: 0; top: 0; bottom: 0; width: 2px; background: linear-gradient(to bottom, var(--primary-color), var(--primary-light));"></div>

                    <div style="position: relative; margin-bottom: 2.5rem;">
                        <div style="position: absolute; left: -2.4rem; top: 4px; width: 14px; height: 14px; background: var(--primary-dark); border-radius: 50%; border: 3px solid white; box-shadow: 0 0 0 2px var(--primary-color);"></div>
                        <p style="font-size: 0.8rem; font-weight: 700; color: var(--primary-color); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.25rem;">Masa Awal Pendirian</p>
                        <h3 style="font-size: 1.1rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 0.5rem;">Pembukaan Lahan & Permukiman</h3>
                        <p style="color: var(--text-light); line-height: 1.7;">Para pemukim pertama membuka hutan dan membangun rumah-rumah sederhana. Kegiatan bercocok tanam mulai dilakukan untuk memenuhi kebutuhan hidup sehari-hari.</p>
                    </div>

                    <div style="position: relative; margin-bottom: 2.5rem;">
                        <div style="position: absolute; left: -2.4rem; top: 4px; width: 14px; height: 14px; background: var(--primary-dark); border-radius: 50%; border: 3px solid white; box-shadow: 0 0 0 2px var(--primary-color);"></div>
                        <p style="font-size: 0.8rem; font-weight: 700; color: var(--primary-color); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.25rem;">Pembentukan Pemerintahan Desa</p>
                        <h3 style="font-size: 1.1rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 0.5rem;">Terbentuknya Struktur Desa</h3>
                        <p style="color: var(--text-light); line-height: 1.7;">Desa Padang Pelasan resmi mendapatkan pengakuan administratif dan dipimpin oleh seorang Kepala Desa yang dipilih oleh masyarakat. Berbagai lembaga desa mulai dibentuk untuk memperlancar tata kelola pemerintahan.</p>
                    </div>

                    <div style="position: relative; margin-bottom: 2.5rem;">
                        <div style="position: absolute; left: -2.4rem; top: 4px; width: 14px; height: 14px; background: var(--primary-dark); border-radius: 50%; border: 3px solid white; box-shadow: 0 0 0 2px var(--primary-color);"></div>
                        <p style="font-size: 0.8rem; font-weight: 700; color: var(--primary-color); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.25rem;">Era Pembangunan</p>
                        <h3 style="font-size: 1.1rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 0.5rem;">Infrastruktur & Fasilitas Publik</h3>
                        <p style="color: var(--text-light); line-height: 1.7;">Pembangunan fasilitas umum seperti jalan desa, balai desa, dan tempat ibadah mulai dilaksanakan secara bertahap. Pertanian sawit dan karet berkembang pesat menjadi komoditas utama desa.</p>
                    </div>

                    <div style="position: relative;">
                        <div style="position: absolute; left: -2.4rem; top: 4px; width: 14px; height: 14px; background: var(--accent-color); border-radius: 50%; border: 3px solid white; box-shadow: 0 0 0 2px var(--accent-color);"></div>
                        <p style="font-size: 0.8rem; font-weight: 700; color: #d97706; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.25rem;">Saat Ini</p>
                        <h3 style="font-size: 1.1rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 0.5rem;">Desa yang Terus Berkembang</h3>
                        <p style="color: var(--text-light); line-height: 1.7;">Desa Padang Pelasan kini berstatus <strong>Desa Berkembang</strong> dengan jumlah penduduk lebih dari 1.700 jiwa. Berbagai program pembangunan terus dijalankan untuk menuju desa yang mandiri dan sejahtera.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div style="width: 300px; flex-shrink: 0;">
            <div class="glass" style="padding: 2rem; border-radius: 16px; background: white; border: 1px solid #e2e8f0; margin-bottom: 1.5rem; position: sticky; top: 100px;">
                <h3 style="font-size: 0.85rem; font-weight: 800; color: var(--primary-dark); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 1.5rem;">Halaman Profil</h3>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="margin-bottom: 0.5rem;"><a href="{{ route('profil') }}" style="color: var(--text-color); text-decoration: none; padding: 0.5rem 0.75rem; border-radius: 8px; display: block; transition: all 0.2s; font-size: 0.95rem;">Profil Desa</a></li>
                    <li style="margin-bottom: 0.5rem;"><a href="{{ route('sejarah') }}" style="color: var(--primary-color); background: rgba(30, 64, 175, 0.08); text-decoration: none; padding: 0.5rem 0.75rem; border-radius: 8px; display: block; font-weight: 600; font-size: 0.95rem;">Sejarah</a></li>
                    <li style="margin-bottom: 0.5rem;"><a href="{{ route('geografi') }}" style="color: var(--text-color); text-decoration: none; padding: 0.5rem 0.75rem; border-radius: 8px; display: block; transition: all 0.2s; font-size: 0.95rem;">Geografi</a></li>
                    <li style="margin-bottom: 0.5rem;"><a href="{{ route('visi-misi') }}" style="color: var(--text-color); text-decoration: none; padding: 0.5rem 0.75rem; border-radius: 8px; display: block; transition: all 0.2s; font-size: 0.95rem;">Visi & Misi</a></li>
                    <li><a href="{{ route('potensi') }}" style="color: var(--text-color); text-decoration: none; padding: 0.5rem 0.75rem; border-radius: 8px; display: block; transition: all 0.2s; font-size: 0.95rem;">Potensi Desa</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>

@endsection
