<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Website Resmi Desa Padang Pelasan')</title>
    <meta name="description" content="Website Resmi Desa Padang Pelasan, Kabupaten Seluma, Provinsi Bengkulu.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar {{ !request()->routeIs('home') ? 'scrolled' : '' }}" id="navbar">
        <a href="{{ route('home') }}" class="navbar-brand">
            <svg style="width: 40px; height: 40px; color: var(--accent-color);" fill="currentColor" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/></svg>
            <div style="display: flex; flex-direction: column; line-height: 1.2;">
                <span style="font-size: 1.2rem;">Desa Padang Pelasan</span>
                <span style="font-size: 0.75rem; font-weight: 500; opacity: 0.8;">Kab. Seluma, Bengkulu</span>
            </div>
        </a>
        <button class="mobile-menu-toggle" id="mobile-toggle" aria-label="Toggle menu">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>
        <ul class="nav-links" id="nav-links">
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a></li>
            <li><a href="{{ route('berita') }}" class="{{ request()->routeIs('berita') || request()->routeIs('berita.show') ? 'active' : '' }}">Berita</a></li>
            <li class="dropdown">
                <a href="{{ route('profil') }}" class="{{ request()->routeIs('profil') ? 'active' : '' }}" style="display:flex; align-items:center; gap:4px;">
                    Profil Desa
                    <svg style="width:14px; height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </a>
                <div class="dropdown-content">
                    <a href="{{ route('profil') }}">Profil Desa Padang Pelasan</a>
                    <a href="{{ route('sejarah') }}">Sejarah</a>
                    <a href="{{ route('visi-misi') }}">Visi & Misi</a>
                    <a href="{{ route('geografi') }}">Geografi</a>
                    <a href="{{ route('potensi') }}">Potensi Desa</a>
                </div>
            </li>
            <li><a href="{{ route('pemerintahan') }}" class="{{ request()->routeIs('pemerintahan') ? 'active' : '' }}">Pemerintahan</a></li>
            <li class="dropdown">
                <a href="{{ route('fasilitas') }}" class="{{ request()->routeIs('fasilitas*') ? 'active' : '' }}" style="display:flex; align-items:center; gap:4px;">
                    Fasilitas
                    <svg style="width:14px; height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </a>
                <div class="dropdown-content">
                    <a href="{{ route('fasilitas') }}">Semua Fasilitas</a>
                    <a href="{{ route('fasilitas.umum') }}">Fasilitas Umum</a>
                    <a href="{{ route('fasilitas.kesehatan') }}">Fasilitas Kesehatan</a>
                    <a href="{{ route('fasilitas.pendidikan') }}">Fasilitas Pendidikan</a>
                </div>
            </li>
            <li><a href="{{ route('galeri') }}" class="{{ request()->routeIs('galeri') ? 'active' : '' }}">Galeri</a></li>
            <li>
                <a href="{{ route('kontak') }}" style="background: var(--accent-color); color: var(--primary-dark); padding: 0.6rem 1.5rem; border-radius: 50px; font-weight: 800; font-size: 0.9rem; box-shadow: 0 4px 10px rgba(251, 191, 36, 0.3);">Kontak Kami</a>
            </li>
        </ul>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <div class="container footer-content">
            <div class="footer-col">
                <h3>Desa Padang Pelasan</h3>
                <p>Website resmi pemerintah Desa Padang Pelasan, Kecamatan Air Periukan, Kabupaten Seluma, Provinsi Bengkulu.</p>
            </div>
            <div class="footer-col">
                <h3>Tautan Cepat</h3>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('profil') }}">Profil Desa</a></li>
                    <li><a href="{{ route('berita') }}">Berita & Informasi</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Kontak Kami</h3>
                <p>📍 Jl. Lintas Bengkulu-Tais, Padang Pelasan</p>
                <p>✉️ info@padangpelasan.desa.id</p>
                <p>📞 (0736) XXXXXXX</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} KKN UNIB KELOMPOK 24 PADANG PELASAN.</p>
        </div>
    </footer>

    <!-- Script to toggle navbar class on scroll -->
    <script>
        const isHomePage = {{ request()->routeIs('home') ? 'true' : 'false' }};
        window.addEventListener('scroll', function() {
            if (!isHomePage) return; // Only toggle class on homepage
            
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Mobile Menu Toggle
        const mobileToggle = document.getElementById('mobile-toggle');
        const navLinks = document.getElementById('nav-links');
        
        if(mobileToggle && navLinks) {
            mobileToggle.addEventListener('click', function() {
                navLinks.classList.toggle('active');
                
                // Change icon
                if(navLinks.classList.contains('active')) {
                    mobileToggle.innerHTML = '<svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>';
                } else {
                    mobileToggle.innerHTML = '<svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path></svg>';
                }
            });
        }
    </script>
</body>
</html>
