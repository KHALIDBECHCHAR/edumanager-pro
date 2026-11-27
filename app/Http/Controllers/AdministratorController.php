<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Administrator;

class AdministratorController extends Controller
{
    public function index()
    {
        $administrators = Administrator::all();
        return view('administrators.index', compact('administrators'));
    }

    public function create()
    {
        return view('administrators.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name'       => 'required|max:255',
            'email'      => 'required|email|max:255|unique:administrators,email',
            'phone'      => 'required',
            'role'       => 'required',
            'department' => 'required|max:255',
            'image'      => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($image = $request->file('image')) {
            $destinationPath = public_path('image/');
            $profileImage    = date('YmdHis') . '.' . $image->getClientOriginalExtension();
            $image->move($destinationPath, $profileImage);
            $validatedData['image'] = $profileImage;
        }

        Administrator::create($validatedData);

        return redirect('/administrators')->with('success', 'Administrateur ajouté avec succès !');
    }

    public function show(Administrator $administrator)
    {
        return view('administrators.show', compact('administrator'));
    }

    public function edit(Administrator $administrator)
    {
        return view('administrators.edit', compact('administrator'));
    }

    public function update(Request $request, Administrator $administrator)
    {
        $validatedData = $request->validate([
            'name'       => 'required|max:255',
            'email'      => 'required|email|max:255|unique:administrators,email,' . $administrator->id,
            'phone'      => 'required',
            'role'       => 'required',
            'department' => 'required|max:255',
            'image'      => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($image = $request->file('image')) {
            $destinationPath = public_path('image/');
            $profileImage    = date('YmdHis') . '.' . $image->getClientOriginalExtension();
            $image->move($destinationPath, $profileImage);
            $validatedData['image'] = $profileImage;
        } else {
            unset($validatedData['image']);
        }

        $administrator->update($validatedData);

        return redirect('/administrators')->with('success', 'Administrateur mis à jour avec succès !');
    }

    public function destroy(Administrator $administrator)
    {
        $administrator->delete();

        return redirect('/administrators')->with('success', 'Administrateur supprimé avec succès !');
    }
}
