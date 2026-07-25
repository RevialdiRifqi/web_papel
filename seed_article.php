<?php
$article = new App\Models\Article();
$article->title = 'Kegiatan Anak KKN UNIB Membuat Sarana Bak Sampah Di kantor Desa';
$article->slug = Str::slug($article->title);
$article->content = '<p>Mahasiswa KKN dari Universitas Bengkulu (UNIB) melaksanakan program kerja pembuatan sarana bak sampah di lingkungan Kantor Desa Padang Pelasan. Kegiatan ini bertujuan untuk meningkatkan kebersihan dan kesadaran masyarakat tentang pentingnya pengelolaan sampah yang baik.</p>';
$article->image = null; // you can add image later
$article->save();

echo "Artikel berhasil ditambahkan ke database MySQL\n";
