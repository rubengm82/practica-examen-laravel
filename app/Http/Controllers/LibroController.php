<?php

namespace App\Http\Controllers;

use App\Models\Biblioteca;
use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $bibliotecas = Biblioteca::all();

        return view('libros.libroCreate', compact('bibliotecas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        request()->validate([
            'nombre' => 'nullable|string',
            'paginas' => 'nullable|string',
            'biblioteca_id' => 'integer|string'
        ]);
        
        /***** INSERCIONES *****/
        // Insercion a manual
        // Centro::create([
        //     'name' => request('name'),
        //     'address' => request('address'),
        // ]);
        
        // Insercion de todo lo que tenga el form y en filleable
            Libro::create(request()->all());
        
        // Insercion de los campos name y address sin hacerlo a mano
        //      Centro::create(request()->only(['name', 'address']));
        
        /***** INSERCIONES FIN *****/
        
        
        $success = 'Centro creado con exito!';
        
        return redirect()->route('libros.create')->with(['success' => $success]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Libro $libro)
    {
        return view('libros.libroShow')->with([
            'libro' => $libro
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Libro $libro)
    {
        return view('libros.libroEdit')->with(
            ['libro' => $libro]
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Libro $libro)
    {
        $request->validate([
            'nombre' => 'nullable|string',
            'paginas' => 'nullable|string'
        ]);
        
        /***** UPDATES *****/
        
        // Update manual
        // $centro->update([
            // 'name' => request('name'),
            // 'address' => request('address'),
        // ]);
        
        // Update de todo lo que tenga el form y en filleable
             $libro->update(request()->all());
        
        // Update de los campos name y address sin hacerlo a mano
        //       $centro->update(request()->only(['name', 'address']));
        
        /***** UPDATES FIN *****/
        
        $success = 'Libro actualizado con exito!';
        
        return redirect()->route('libros.edit', $libro)->with(['success' => $success]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Libro $libro)
    {
        $libro->delete();
        
        return redirect()->route('bibliotecas.index');
    }
}
