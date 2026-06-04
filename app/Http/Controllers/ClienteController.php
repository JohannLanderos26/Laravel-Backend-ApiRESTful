<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {
    return Cliente::all();
    }

    public function store(Request $request) {
        $cliente = Cliente::create($request->only('nombre','email'));
        return response()->json($cliente, 201);
    }

    public function update(Request $request, $id) {
        $cliente = Cliente::findOrFail($id);
        $cliente->update($request->only('nombre','email'));
        return response()->json($cliente);
    }

    public function destroy($id) {
        Cliente::destroy($id);
        return response()->json(null, 204);
    }



    /**
     * Display the specified resource.
     */
    public function show(Cliente $cliente)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cliente $cliente)
    {
        //
    }

    
}
