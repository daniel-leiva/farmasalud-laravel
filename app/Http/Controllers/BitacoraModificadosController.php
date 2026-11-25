<?php

namespace App\Http\Controllers;
use Http;
use Illuminate\Http\Request;

class BitacoraModificadosController extends Controller
{
    public function index()
    {
        $productos = Http::get('http://localhost:4000/api');
        $productos = $productos->json();

        return view('bitacora_modificados', compact('productos'));
    }

    public function destroy($id)
    {
        $productos = Http::delete('http://localhost:4000/api/'.$id);

        return redirect()->route('bitacora_modificados.index');
    }
}
