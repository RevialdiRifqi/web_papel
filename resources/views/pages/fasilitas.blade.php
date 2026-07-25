@extends('layouts.app')

@section('title', 'Fasilitas - Desa Padang Pelasan')

@section('content')

<!-- Header -->
<div style="background: linear-gradient(to right, rgba(23, 37, 84, 1), rgba(30, 58, 138, 0.9)); padding: 8rem 5% 5rem; position: relative; overflow: hidden; margin-top: 70px;">
    <div style="position: absolute; top: -100px; right: -50px; width: 400px; height: 400px; background: rgba(255,255,255,0.03); border-radius: 50%;"></div>
    <div style="position: absolute; bottom: -150px; left: -100px; width: 350px; height: 350px; background: rgba(255,255,255,0.03); border-radius: 50%;"></div>
    <div class="container" style="position: relative; z-index: 1;">
        <div style="margin-bottom: 1.5rem; color: rgba(255,255,255,0.7); font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
            <a href="{{ route('home') }}" style="color: rgba(255,255,255,0.7); text-decoration: none;">Beranda</a>
            <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <span style="color: white; font-weight: 600;">Fasilitas</span>
        </div>
        <h1 style="font-size: 3.5rem; font-weight: 800; color: white; margin-bottom: 1rem; letter-spacing: -0.5px;">Fasilitas Desa</h1>
        <p style="font-size: 1.15rem; color: rgba(255,255,255,0.8); font-weight: 400;">Sarana dan prasarana yang tersedia untuk masyarakat Desa Padang Pelasan</p>
    </div>
</div>

<div class="page-content container" style="padding-top: 4rem; padding-bottom: 6rem;">

    <!-- Filter / Navigasi Kategori -->
    <div style="display: flex; gap: 1rem; margin-bottom: 3rem; flex-wrap: wrap;">
        <a href="{{ route('fasilitas') }}" style="padding: 0.6rem 1.5rem; border-radius: 50px; font-weight: 700; font-size: 0.9rem; text-decoration: none; background: var(--primary-dark); color: white; box-shadow: 0 4px 12px rgba(23,37,84,0.2);">Semua</a>
        <a href="{{ route('fasilitas.umum') }}" style="padding: 0.6rem 1.5rem; border-radius: 50px; font-weight: 600; font-size: 0.9rem; text-decoration: none; background: white; color: var(--text-color); border: 1px solid #e2e8f0; transition: all 0.2s;">Fasilitas Umum</a>
        <a href="{{ route('fasilitas.kesehatan') }}" style="padding: 0.6rem 1.5rem; border-radius: 50px; font-weight: 600; font-size: 0.9rem; text-decoration: none; background: white; color: var(--text-color); border: 1px solid #e2e8f0; transition: all 0.2s;">Fasilitas Kesehatan</a>
        <a href="{{ route('fasilitas.pendidikan') }}" style="padding: 0.6rem 1.5rem; border-radius: 50px; font-weight: 600; font-size: 0.9rem; text-decoration: none; background: white; color: var(--text-color); border: 1px solid #e2e8f0; transition: all 0.2s;">Fasilitas Pendidikan</a>
    </div>

    <!-- ===== FASILITAS UMUM ===== -->
    <div style="margin-bottom: 4rem;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <div style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--primary-dark), var(--primary-color)); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                    <svg width="20" height="20" fill="none" stroke="white" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--primary-dark); margin: 0;">Fasilitas Umum</h2>
            </div>
            <a href="{{ route('fasilitas.umum') }}" style="font-size: 0.9rem; color: var(--primary-color); font-weight: 600; text-decoration: none;">Lihat Semua →</a>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem;">
            @php
            $fasilitasUmum = [
                ['nama' => 'Masjid Al-Mujahidin', 'deskripsi' => 'Masjid utama Desa Padang Pelasan yang menjadi pusat kegiatan ibadah dan sosial keagamaan masyarakat desa.', 'icon' => '🕌', 'foto' => 'fasilitas/masjid-almujahidin.jpg'],
                ['nama' => 'Masjid Al-Mukhlisin', 'deskripsi' => 'Masjid Al-Mukhlisin di pinggir jalan utama desa untuk kegiatan ibadah warga sekitar.', 'icon' => '🕌', 'foto' => 'fasilitas/masjid-almukhlisin.jpg'],
                ['nama' => 'Masjid Al-Hasani', 'deskripsi' => 'Masjid beratap merah khas yang menjadi tempat ibadah warga di dusun wilayah desa.', 'icon' => '🕌', 'foto' => 'fasilitas/masjid-alhasani.jpg'],
                ['nama' => 'Kantor Desa', 'deskripsi' => 'Kantor pelayanan administrasi desa tempat warga mengurus berbagai keperluan surat-menyurat dan kependudukan.', 'icon' => '🏢', 'foto' => 'fasilitas/kantor-desa.jpg'],
            ];
            @endphp
            @foreach($fasilitasUmum as $f)
            <div class="glass" style="border-radius: 16px; background: white; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.04); transition: transform 0.3s, box-shadow 0.3s;" onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 12px 30px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='';this.style.boxShadow='0 4px 20px rgba(0,0,0,0.04)'">
                <div style="height: 200px; background: linear-gradient(135deg, #e0e7ff, #c7d2fe); display: flex; flex-direction: column; align-items: center; justify-content: center; font-size: 4rem; position: relative;">
                    @if(file_exists(public_path('images/' . $f['foto'])))
                        <img src="{{ asset('images/' . $f['foto']) }}" alt="{{ $f['nama'] }}" style="width:100%; height:100%; object-fit:cover; position:absolute; top:0; left:0;">
                    @else
                        <span>{{ $f['icon'] }}</span>
                        <p style="font-size: 0.75rem; color: #6b7280; margin: 0.5rem 0 0; font-weight: 500;">Foto belum tersedia</p>
                    @endif
                </div>
                <div style="padding: 1.25rem 1.5rem;">
                    <h3 style="font-size: 1rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 0.5rem;">{{ $f['nama'] }}</h3>
                    <p style="font-size: 0.875rem; color: var(--text-light); line-height: 1.6; margin: 0;">{{ $f['deskripsi'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- ===== FASILITAS KESEHATAN ===== -->
    <div style="margin-bottom: 4rem;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #059669, #34d399); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                    <svg width="20" height="20" fill="none" stroke="white" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                </div>
                <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--primary-dark); margin: 0;">Fasilitas Kesehatan</h2>
            </div>
            <a href="{{ route('fasilitas.kesehatan') }}" style="font-size: 0.9rem; color: var(--primary-color); font-weight: 600; text-decoration: none;">Lihat Semua →</a>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem;">
            @php
            $fasilitasKesehatan = [
                ['nama' => 'Puskesmas Pembantu', 'deskripsi' => 'Layanan kesehatan dasar bagi masyarakat desa, buka setiap hari kerja.', 'icon' => '🏥', 'foto' => 'fasilitas/puskesmas.jpg'],
                ['nama' => 'Posyandu', 'deskripsi' => 'Pos layanan terpadu untuk ibu hamil, balita, dan lansia di setiap dusun.', 'icon' => '🩺', 'foto' => 'fasilitas/posyandu.jpg'],
            ];
            @endphp
            @foreach($fasilitasKesehatan as $f)
            <div class="glass" style="border-radius: 16px; background: white; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.04); transition: transform 0.3s, box-shadow 0.3s;" onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 12px 30px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='';this.style.boxShadow='0 4px 20px rgba(0,0,0,0.04)'">
                <div style="height: 200px; background: linear-gradient(135deg, #d1fae5, #a7f3d0); display: flex; flex-direction: column; align-items: center; justify-content: center; font-size: 4rem; position: relative;">
                    @if(file_exists(public_path('images/' . $f['foto'])))
                        <img src="{{ asset('images/' . $f['foto']) }}" alt="{{ $f['nama'] }}" style="width:100%; height:100%; object-fit:cover; position:absolute; top:0; left:0;">
                    @else
                        <span>{{ $f['icon'] }}</span>
                        <p style="font-size: 0.75rem; color: #6b7280; margin: 0.5rem 0 0; font-weight: 500;">Foto belum tersedia</p>
                    @endif
                </div>
                <div style="padding: 1.25rem 1.5rem;">
                    <h3 style="font-size: 1rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 0.5rem;">{{ $f['nama'] }}</h3>
                    <p style="font-size: 0.875rem; color: var(--text-light); line-height: 1.6; margin: 0;">{{ $f['deskripsi'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- ===== FASILITAS PENDIDIKAN ===== -->
    <div>
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #d97706, #fbbf24); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                    <svg width="20" height="20" fill="none" stroke="white" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
                </div>
                <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--primary-dark); margin: 0;">Fasilitas Pendidikan</h2>
            </div>
            <a href="{{ route('fasilitas.pendidikan') }}" style="font-size: 0.9rem; color: var(--primary-color); font-weight: 600; text-decoration: none;">Lihat Semua →</a>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem;">
            @php
            $fasilitasPendidikan = [
                ['nama' => 'SDN Padang Pelasan', 'deskripsi' => 'Sekolah Dasar Negeri yang melayani pendidikan wajib bagi anak-anak desa.', 'icon' => '🏫', 'foto' => 'fasilitas/sd.jpg'],
                ['nama' => 'PAUD/TK Desa', 'deskripsi' => 'Pendidikan anak usia dini untuk mempersiapkan generasi penerus desa.', 'icon' => '🧒', 'foto' => 'fasilitas/paud.jpg'],
            ];
            @endphp
            @foreach($fasilitasPendidikan as $f)
            <div class="glass" style="border-radius: 16px; background: white; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.04); transition: transform 0.3s, box-shadow 0.3s;" onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 12px 30px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='';this.style.boxShadow='0 4px 20px rgba(0,0,0,0.04)'">
                <div style="height: 200px; background: linear-gradient(135deg, #fef3c7, #fde68a); display: flex; flex-direction: column; align-items: center; justify-content: center; font-size: 4rem; position: relative;">
                    @if(file_exists(public_path('images/' . $f['foto'])))
                        <img src="{{ asset('images/' . $f['foto']) }}" alt="{{ $f['nama'] }}" style="width:100%; height:100%; object-fit:cover; position:absolute; top:0; left:0;">
                    @else
                        <span>{{ $f['icon'] }}</span>
                        <p style="font-size: 0.75rem; color: #6b7280; margin: 0.5rem 0 0; font-weight: 500;">Foto belum tersedia</p>
                    @endif
                </div>
                <div style="padding: 1.25rem 1.5rem;">
                    <h3 style="font-size: 1rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 0.5rem;">{{ $f['nama'] }}</h3>
                    <p style="font-size: 0.875rem; color: var(--text-light); line-height: 1.6; margin: 0;">{{ $f['deskripsi'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>

<!-- Panduan Upload Foto -->
<div style="background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 2rem 5%;">
    <div class="container">
        <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 12px; padding: 1.25rem 1.5rem; display: flex; align-items: flex-start; gap: 0.75rem;">
            <svg width="20" height="20" fill="none" stroke="#1e40af" viewBox="0 0 24 24" style="flex-shrink:0; margin-top: 2px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <div>
                <p style="font-weight: 700; color: #1e40af; margin: 0 0 0.25rem; font-size: 0.9rem;">Cara Menambahkan Foto Fasilitas</p>
                <p style="color: #3b82f6; font-size: 0.85rem; margin: 0;">Simpan foto di folder <code style="background: #dbeafe; padding: 0 4px; border-radius: 4px;">public/images/fasilitas/</code> dengan nama file seperti: <code style="background: #dbeafe; padding: 0 4px; border-radius: 4px;">masjid.jpg</code>, <code style="background: #dbeafe; padding: 0 4px; border-radius: 4px;">balai-desa.jpg</code>, <code style="background: #dbeafe; padding: 0 4px; border-radius: 4px;">sd.jpg</code>, <code style="background: #dbeafe; padding: 0 4px; border-radius: 4px;">puskesmas.jpg</code>, dll. Foto akan otomatis tampil menggantikan ikon placeholder.</p>
            </div>
        </div>
    </div>
</div>

@endsection
