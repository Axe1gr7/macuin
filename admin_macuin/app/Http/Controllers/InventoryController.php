<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    protected $api;

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    public function index()
    {
        $response = $this->api->get('inv/inventario');
        $raw = $response->json() ?? [];

        $productos = array_filter($raw, function ($p) {
            return !isset($p['activo']) || $p['activo'] === true;
        });

        return view('inventario', compact('productos'));
    }

    public function create()
    {
        return view('crearproducto');
    }

    public function store(Request $request)
    {
        $data = $request->except(['_token', '_method', 'imagen_archivo']);
        if ($request->hasFile('imagen_archivo')) {
            $file = $request->file('imagen_archivo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $data['url_imagen'] = url('uploads/' . $filename);
        }

        $response = $this->api->post('inv/productos', $data);
        if ($response->successful()) {
            return redirect()->route('inventario.index')->with('success', 'Producto creado exitosamente');
        }
        $error = $response->json('detail') ?? 'El SKU ya existe o los datos son inválidos.';
        return redirect()->back()->withInput()->withErrors(['api_error' => $error]);
    }

    public function edit($id)
    {
        $response = $this->api->get("inv/productos/{$id}");
        $producto = $response->json();
        return view('editarproduct', compact('producto'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->except(['_token', '_method', 'imagen_archivo']);
        if ($request->hasFile('imagen_archivo')) {
            $file = $request->file('imagen_archivo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $data['url_imagen'] = url('uploads/' . $filename);
        }

        $response = $this->api->put("inv/productos/{$id}", $data);
        if ($response->successful()) {
            return redirect()->route('inventario.index')->with('success', 'Producto actualizado');
        }
        $error = $response->json('detail') ?? 'No se pudo actualizar. El SKU ya existe o los datos son inválidos.';
        return redirect()->back()->withInput()->withErrors(['api_error' => $error]);
    }

    public function destroy($id)
    {
        $this->api->delete("inv/productos/{$id}");
        return redirect()->route('inventario.index')->with('success', 'Producto eliminado');
    }
}