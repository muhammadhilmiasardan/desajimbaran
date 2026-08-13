<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Agenda;

class AgendaController extends Controller
{
    public function index()
    {
        $agendas = Agenda::where('status', 'scheduled')
            ->orderBy('start_at')
            ->paginate(12);
        return view('public.agenda.index', compact('agendas'));
    }
}
