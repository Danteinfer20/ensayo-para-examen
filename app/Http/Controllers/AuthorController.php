<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $authors = Author::all();
        return response()->json($authors);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $author = Author::create($validatedData);
        return response()->json($author, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
       // 1. Buscamos el autor por su ID e inyectamos sus libros anidados
        $author = Author::with('books')->find($id);

        // 2. Verificamos si el autor existe para que no de error 500
        if (!$author) {
            return response()->json(['message' => 'Autor no encontrado'], 404);
        }

        $author = Author::with('books.categories')->find($id);

    if (!$author) {
        return response()->json(['message' => 'Autor no encontrado'], 404);
    }

    return response()->json($author);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Author $author)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Author $author)
    {
        //
    }
}
