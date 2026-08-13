<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    public static array $dusunList = [
        'Dusun Jimbaran',
        'Dusun Krasak',
        'Dusun Manggung',
        'Dusun Blater Lor',
        'Dusun Blater Kidul',
    ];

    public function index(Request $request)
    {
        $dusun = $request->get('dusun');

        $galleries = Gallery::active()
            ->withCount('images')
            ->when($dusun, fn ($q) => $q->where('dusun', $dusun))
            ->latest('event_date')
            ->paginate(12)
            ->withQueryString();

        return view('public.galeri.index', compact('galleries', 'dusun'));
    }

    public function show(string $slug)
    {
        $gallery = Gallery::with('images')->where('slug', $slug)->where('is_active', true)->firstOrFail();
        return view('public.galeri.show', compact('gallery'));
    }
}
