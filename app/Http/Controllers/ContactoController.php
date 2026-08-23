<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lugar;

class ContactoController extends Controller
{
    public function create($id)
    {
        $lugar = Lugar::find($id);
        return view('contacto.create', compact('lugar'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'correo' => 'required|email',
            'telefono' => 'nullable|string|max:20',
            'mensaje' => 'required|string',
        ]);

        return view('contacto.confirmacion', [
            'nombre' => $request->nombre,
        ]);
    }
}