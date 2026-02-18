<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Imagen;
use Illuminate\Http\Request;

class ImagenController extends Controller
{
    public function index()
    {
        $imagenes = Imagen::with('categoria')->latest()->get();
        return view('imagenes.index', compact('imagenes'));
    }

    public function create()
    {
        $categorias = Categoria::orderBy('nombre')->get();
        return view('imagenes.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'id_categoria' => 'required|exists:categorias,id',
            'imagen' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $ruta = $request->file('imagen')->store('imagenes', 'public');

        Imagen::create([
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'imagen' => $ruta,
            'id_categoria' => $request->id_categoria,
        ]);

        return redirect()->route('imagenes.index')->with('success', 'Imagen subida correctamente');
    }
}
