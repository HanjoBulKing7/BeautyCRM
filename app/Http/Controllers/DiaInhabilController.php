<?php

namespace App\Http\Controllers;

use App\Models\DiaInhabil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DiaInhabilController extends Controller
{
    public function index()
    {
        $dias = DiaInhabil::orderBy('fecha')->get();

        // Citas activas que ya estaban agendadas en algún día cerrado (para reacomodarlas)
        $citasEnDiasCerrados = DB::table('citas as c')
            ->join('dias_inhabiles as d', 'd.fecha', '=', 'c.fecha_cita')
            ->leftJoin('clientes as cl', 'cl.id', '=', 'c.cliente_id')
            ->whereIn('c.estado_cita', ['pendiente', 'confirmada'])
            ->orderBy('c.fecha_cita')->orderBy('c.hora_cita')
            ->get(['c.id_cita', 'c.fecha_cita', 'c.hora_cita', 'd.motivo', 'cl.nombre']);

        return view('admin.dias-inhabiles.index', compact('dias', 'citasEnDiasCerrados'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'fecha'  => ['required', 'date', 'unique:dias_inhabiles,fecha'],
            'motivo' => ['required', 'string', 'max:150'],
        ], [
            'fecha.unique' => 'Ese día ya está cerrado.',
        ]);

        DiaInhabil::create($data);

        return back()->with('success', 'Día cerrado: ya no se puede agendar en esa fecha.');
    }

    public function destroy(DiaInhabil $diaInhabil)
    {
        $diaInhabil->delete();

        return back()->with('success', 'Día abierto otra vez para agendar.');
    }
}
