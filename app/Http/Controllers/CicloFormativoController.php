<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\CicloFormativoRequest;
use App\Models\CicloFormativo;
use App\Models\FamiliaProfesional;

class CicloFormativoController extends Controller
{
    public function index(Request $request){
        /* La anterior consulta eralizaba varias, teniendo en cuenta lo que nos indico el profeosr de n+1, he intentado mejorar esta consula, he usado ejemplos de stack overflow */
        $ciclos = CicloFormativo::with('familia')
        ->when(
            $request->filled('grado'),
            fn ($query) => $query->where('grado', $request->input('grado'))
        )
        ->get();
        
        return view('ciclos-formativos.index', ['ciclos' => $ciclos, 'Cantidad' => $ciclos->count()]);
    }
    public function show($id){
        $ciclo = CicloFormativo::with(['familia', 'modulos'])->findOrFail($id);
        return view('ciclos-formativos.show', ['ciclo' => $ciclo, 'id' => $id]);
    }
    public function create(){
        return view('ciclos-formativos.create');
    }
    public function edit($id){
        $ciclo = CicloFormativo::with('familia')->findOrFail($id);
        return view('ciclos-formativos.edit', ['id' => $id, 'ciclo' => $ciclo]);
    }
    public function store(CicloFormativoRequest $request){
        $nombre = $request->input('nombre');
        return redirect()->route('ciclos-formativos.index')->with('mensaje', 'Ciclo formativo «' . $nombre . '» creado.');
    }
    public function update(CicloFormativoRequest $request, $id){
        $ciclo = CicloFormativo::findorFail($id);
        $ciclo->nombre = $request->input('nombre');
        return redirect()->route('ciclos-formativos.show', ['id' => $id])->with('mensaje', 'Ciclo formativo «' . $ciclo['nombre'] . '» actualizado.');
    }
}
