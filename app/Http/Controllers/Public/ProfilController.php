<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Official;
use App\Models\Page;

class ProfilController extends Controller
{
    public function sejarah()
    {
        $page = Page::getByKey('sejarah');
        return view('public.profil.page', ['page' => $page, 'title' => 'Sejarah Desa']);
    }

    public function visiMisi()
    {
        $page = Page::getByKey('visi-misi');
        return view('public.profil.page', ['page' => $page, 'title' => 'Visi dan Misi']);
    }

    public function geografis()
    {
        $page = Page::getByKey('geografis');
        return view('public.profil.page', ['page' => $page, 'title' => 'Kondisi Geografis']);
    }

    public function demografi()
    {
        $page = Page::getByKey('demografi');
        return view('public.profil.page', ['page' => $page, 'title' => 'Data Demografi']);
    }

    public function strukturOrganisasi()
    {
        $officials = Official::active()->orderBy('sort_order')->get();
        return view('public.profil.struktur', compact('officials'));
    }
}
