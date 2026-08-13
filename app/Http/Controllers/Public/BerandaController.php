<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\Post;
use App\Models\VillagePotential;

class BerandaController extends Controller
{
    public function index()
    {
        $posts         = Post::published()->latest('published_at')->limit(6)->get();
        $announcements = Announcement::active()->latest()->limit(4)->get();
        $agendas       = Agenda::upcoming()->limit(6)->get();
        $potentials    = VillagePotential::featured()->limit(4)->get();

        return view('public.beranda', compact('posts', 'announcements', 'agendas', 'potentials'));
    }
}
