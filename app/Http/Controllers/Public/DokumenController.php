<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DokumenController extends Controller
{
    public function index(Request $request)
    {
        $query = Document::active();

        if ($request->filled('kategori')) {
            $query->where('category', $request->kategori);
        }

        if ($request->filled('q')) {
            $query->where('title', 'like', '%'.$request->q.'%');
        }

        $documents = $query->latest('published_at')->paginate(15)->withQueryString();

        return view('public.dokumen.index', compact('documents'));
    }

    public function download(Document $document): StreamedResponse
    {
        abort_if(! $document->is_active || ! Storage::exists($document->file_path), 404);

        return Storage::download($document->file_path, $document->original_filename ?? basename($document->file_path));
    }
}
