<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\VillagePotential;
use Illuminate\Http\Request;

class PotensiController extends Controller
{
    public function index(Request $request)
    {
        $query = VillagePotential::active();

        if ($request->filled('kategori')) {
            $query->where('category', $request->kategori);
        }

        $potentials = $query->latest()->paginate(12)->withQueryString();

        return view('public.potensi.index', compact('potentials'));
    }

    public function show(string $slug)
    {
        $potential = VillagePotential::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $related   = VillagePotential::active()
            ->where('id', '!=', $potential->id)
            ->where('category', $potential->category)
            ->limit(3)->get();
        return view('public.potensi.show', compact('potential', 'related'));
    }
}
