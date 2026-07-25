<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class PageController extends Controller
{
    public function home()
    {
        $latestArticles = Article::latest()->take(3)->get();
        return view('pages.home', compact('latestArticles'));
    }

    public function profil()
    {
        return view('pages.profil');
    }

    public function geografi()
    {
        return view('pages.geografi');
    }

    public function sejarah()
    {
        return view('pages.sejarah');
    }

    public function visiMisi()
    {
        return view('pages.visi-misi');
    }

    public function potensi()
    {
        return view('pages.potensi');
    }

    public function fasilitas()
    {
        return view('pages.fasilitas');
    }

    public function fasilitasUmum()
    {
        return view('pages.fasilitas-umum');
    }

    public function fasilitasKesehatan()
    {
        return view('pages.fasilitas-kesehatan');
    }

    public function fasilitasPendidikan()
    {
        return view('pages.fasilitas-pendidikan');
    }

    public function pemerintahan()
    {
        return view('pages.pemerintahan');
    }

    public function galeri()
    {
        return view('pages.galeri');
    }

    public function kontak()
    {
        return view('pages.kontak');
    }

    public function berita()
    {
        $articles = Article::latest()->paginate(6);
        return view('pages.berita', compact('articles'));
    }

    public function showBerita($slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail();
        return view('pages.berita_show', compact('article'));
    }
}
