<?php

namespace App\Http\Controllers;

use App\Models\crud;
use Illuminate\Http\Request;

class CrudController extends Controller
{
    // Muestra la vista con todos los usuarios
    public function vistaIndex()
    {
        $usuarios = crud::all();
        return view('cruds.index', compact('usuarios'));
    }

    // Muestra el formulario para crear un usuario
    public function create()
    {
        return view('cruds.create');
    }

    // Guarda un nuevo usuario (WEB)
    public function storeWeb(Request $request)
    {
        crud::create($request->all());
        return redirect()->route('usuarios.index');
    }

    // Muestra el formulario de edición
    public function edit($codigo)
    {
        $usuario = crud::findOrFail($codigo);
        return view('cruds.edit', compact('usuario'));
    }

    // Actualiza un usuario (WEB)
    public function updateWeb(Request $request, $codigo)
    {
        $usuario = crud::findOrFail($codigo);
        $usuario->update($request->all());
        return redirect()->route('usuarios.index');
    }

    // Elimina un usuario (WEB)
    public function destroyWeb($codigo)
    {
        $usuario = crud::findOrFail($codigo);
        $usuario->delete();
        return redirect()->route('usuarios.index');
    }
}