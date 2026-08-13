<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Announcement;

class PengumumanController extends Controller
{
    public function index()
    {
        $announcements = Announcement::active()->latest()->paginate(10);
        return view('public.pengumuman.index', compact('announcements'));
    }

    public function show(string $slug)
    {
        $announcement = Announcement::where('slug', $slug)->where('is_active', true)->firstOrFail();
        return view('public.pengumuman.show', compact('announcement'));
    }
}
