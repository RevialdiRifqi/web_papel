@extends('layouts.app')
@section('title', 'Kontak - Desa Padang Pelasan')
@section('content')

<!-- Header -->
<div style="background: linear-gradient(to right, rgba(23, 37, 84, 1), rgba(30, 58, 138, 0.9)); padding: 8rem 5% 5rem; position: relative; overflow: hidden; margin-top: 70px;">
    <div style="position: absolute; top: -100px; right: -50px; width: 400px; height: 400px; background: rgba(255,255,255,0.03); border-radius: 50%;"></div>
    <div style="position: absolute; bottom: -150px; left: -100px; width: 350px; height: 350px; background: rgba(255,255,255,0.03); border-radius: 50%;"></div>
    <div class="container" style="position: relative; z-index: 1;">
        <div style="margin-bottom: 1.5rem; color: rgba(255,255,255,0.7); font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
            <a href="{{ route('home') }}" style="color: rgba(255,255,255,0.7); text-decoration: none; transition: color 0.3s;">Beranda</a>
            <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <span style="color: white; font-weight: 600;">Kontak Kami</span>
        </div>
        <h1 style="font-size: 3.5rem; font-weight: 800; color: white; margin-bottom: 1rem; letter-spacing: -0.5px;">Hubungi Kami</h1>
        <p style="font-size: 1.15rem; color: rgba(255,255,255,0.8); font-weight: 400;">Informasi layanan dan pengaduan masyarakat Desa Padang Pelasan</p>
    </div>
</div>

<div class="page-content container" style="padding-top: 4rem; padding-bottom: 6rem;">
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 3rem;">
        
        <!-- Informasi Kontak -->
        <div>
            <h2 style="font-size: 2rem; font-weight: 800; color: var(--primary-dark); margin-bottom: 1rem;">Kantor Desa Padang Pelasan</h2>
            <p style="color: var(--text-light); margin-bottom: 2.5rem; line-height: 1.8;">Silakan kunjungi kantor kami pada jam kerja untuk layanan administrasi, atau hubungi kontak di bawah ini jika ada pertanyaan dan pengaduan.</p>

            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <div style="display: flex; align-items: flex-start; gap: 1rem;">
                    <div style="width: 50px; height: 50px; border-radius: 12px; background: #eff6ff; display: flex; align-items: center; justify-content: center; color: var(--primary-color); flex-shrink: 0;">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <div>
                        <h4 style="font-size: 1.1rem; font-weight: 700; color: var(--primary-dark); margin: 0 0 0.25rem;">Alamat Lengkap</h4>
                        <p style="color: var(--text-light); margin: 0; line-height: 1.6;">Jl. Raya Bengkulu - Tais, Desa Padang Pelasan,<br>Kecamatan Air Priukan, Kabupaten Seluma,<br>Provinsi Bengkulu</p>
                    </div>
                </div>

                <div style="display: flex; align-items: flex-start; gap: 1rem;">
                    <div style="width: 50px; height: 50px; border-radius: 12px; background: #eff6ff; display: flex; align-items: center; justify-content: center; color: var(--primary-color); flex-shrink: 0;">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </div>
                    <div>
                        <h4 style="font-size: 1.1rem; font-weight: 700; color: var(--primary-dark); margin: 0 0 0.25rem;">Telepon / WhatsApp</h4>
                        <p style="color: var(--text-light); margin: 0; line-height: 1.6;">0812-XXXX-XXXX<br><span style="font-size: 0.85rem; color: #94a3b8;">*Jam operasional: 08:00 - 15:00 WIB</span></p>
                    </div>
                </div>

                <div style="display: flex; align-items: flex-start; gap: 1rem;">
                    <div style="width: 50px; height: 50px; border-radius: 12px; background: #eff6ff; display: flex; align-items: center; justify-content: center; color: var(--primary-color); flex-shrink: 0;">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <h4 style="font-size: 1.1rem; font-weight: 700; color: var(--primary-dark); margin: 0 0 0.25rem;">Email</h4>
                        <p style="color: var(--text-light); margin: 0; line-height: 1.6;">pemdes@padangpelasan.desa.id</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Peta -->
        <div class="glass" style="border-radius: 20px; background: white; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.08); padding: 1rem;">
            <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--primary-dark); margin: 0.5rem 0.5rem 1rem;">Peta Lokasi Desa</h3>
            <div style="width: 100%; height: 350px; border-radius: 12px; overflow: hidden; background: #f1f5f9;">
                <!-- Ganti src iframe ini dengan embed link dari Google Maps -->
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15891.134371727763!2d102.40836181755106!3d-3.9634731776993106!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e36b8e3925c4dbb%3A0xc0fb19cebf82eb5c!2sPadang%20Pelasan%2C%20Kec.%20Air%20Priukan%2C%20Kabupaten%20Seluma%2C%20Bengkulu!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
        
    </div>

</div>

@endsection
