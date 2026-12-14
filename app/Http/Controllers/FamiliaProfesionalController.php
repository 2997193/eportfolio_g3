<?php

namespace App\Http\Controllers;

use App\Http\Requests\FamiliaProfesionalRequest;
use App\Models\FamiliaProfesional;
use Illuminate\Http\Request;

class FamiliaProfesionalController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->query('buscar');

        $query = FamiliaProfesional::orderBy('nombre');

        if ($buscar) {
            $query->where('nombre', 'like', '%' . $buscar . '%');
        }

        $familiasProfesionales = $query->get();

        return view('familias-profesionales.index', [
            'familiasProfesionales' => $familiasProfesionales,
            'buscar' => $buscar,
        ]);
    }

    public function create()
    {
        return view('familias-profesionales.create');
    }

    public function store(FamiliaProfesionalRequest $request)
    {
        return redirect()
            ->route('familias-profesionales.index')
            ->with('mensaje', 'Familia profesional «' . $request->nombre . '» creada.');
    }

    public function show($id)
    {
        $familia = FamiliaProfesional::findOrFail($id);

        return view('familias-profesionales.show', [
            'familia' => $familia,
            'id' => $familia->id,
        ]);
    }

    public function edit($id)
    {
        $familia = FamiliaProfesional::findOrFail($id);

        return view('familias-profesionales.edit', [
            'familia' => $familia,
            'id' => $familia->id,
        ]);
    }

    public function update(FamiliaProfesionalRequest $request, $id)
    {
        $familia = FamiliaProfesional::findOrFail($id);

        return redirect()
            ->route('familias-profesionales.show', $familia->id)
            ->with('mensaje', 'Familia profesional «' . $request->nombre . '» actualizada.');
    }
}
