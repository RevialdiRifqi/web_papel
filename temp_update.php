<?php
$article = App\Models\Article::first();
if ($article) {
    $article->title = 'Kegiatan Anak KKN UNIB Membuat Sarana Bak Sampah Di kantor Desa';
    $article->slug = Str::slug($article->title);
    $article->save();
    echo "Judul berhasil diubah\n";
} else {
    echo "Tidak ada artikel\n";
}
