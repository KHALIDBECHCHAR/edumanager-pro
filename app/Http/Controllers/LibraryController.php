<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class LibraryController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return view('library.index', compact('books'));
    }

    public function create()
    {
        return view('library.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title'    => 'required|max:255',
            'author'   => 'required|max:255',
            'isbn'     => 'required|max:20|unique:books,isbn',
            'category' => 'required',
            'quantity' => 'required|integer|min:0',
            'image'    => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($image = $request->file('image')) {
            $destinationPath = public_path('image/');
            $profileImage    = date('YmdHis') . '.' . $image->getClientOriginalExtension();
            $image->move($destinationPath, $profileImage);
            $validatedData['image'] = $profileImage;
        }

        Book::create($validatedData);

        return redirect('/library')->with('success', 'Livre ajouté avec succès !');
    }

    public function show(Book $library)
    {
        $book = $library;
        return view('library.show', compact('book'));
    }

    public function edit(Book $library)
    {
        $book = $library;
        return view('library.edit', compact('book'));
    }

    public function update(Request $request, Book $library)
    {
        $validatedData = $request->validate([
            'title'    => 'required|max:255',
            'author'   => 'required|max:255',
            'isbn'     => 'required|max:20|unique:books,isbn,' . $library->id,
            'category' => 'required',
            'quantity' => 'required|integer|min:0',
            'image'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($image = $request->file('image')) {
            $destinationPath = public_path('image/');
            $profileImage    = date('YmdHis') . '.' . $image->getClientOriginalExtension();
            $image->move($destinationPath, $profileImage);
            $validatedData['image'] = $profileImage;
        } else {
            unset($validatedData['image']);
        }

        $library->update($validatedData);

        return redirect('/library')->with('success', 'Livre mis à jour avec succès !');
    }

    public function destroy(Book $library)
    {
        $library->delete();

        return redirect('/library')->with('success', 'Livre supprimé avec succès !');
    }
}
