<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::all();
        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name'          => 'required|max:255',
            'email'         => 'required|email|max:255|unique:teachers,email',
            'phone'         => 'required',
            'subject'       => 'required',
            'qualification' => 'required|max:255',
            'image'         => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($image = $request->file('image')) {
            $destinationPath = public_path('image/');
            $profileImage    = date('YmdHis') . '.' . $image->getClientOriginalExtension();
            $image->move($destinationPath, $profileImage);
            $validatedData['image'] = $profileImage;
        }

        Teacher::create($validatedData);

        return redirect('/teachers')->with('success', 'Enseignant ajouté avec succès !');
    }

    public function show(Teacher $teacher)
    {
        return view('teachers.show', compact('teacher'));
    }

    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $validatedData = $request->validate([
            'name'          => 'required|max:255',
            'email'         => 'required|email|max:255|unique:teachers,email,' . $teacher->id,
            'phone'         => 'required',
            'subject'       => 'required',
            'qualification' => 'required|max:255',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($image = $request->file('image')) {
            $destinationPath = public_path('image/');
            $profileImage    = date('YmdHis') . '.' . $image->getClientOriginalExtension();
            $image->move($destinationPath, $profileImage);
            $validatedData['image'] = $profileImage;
        } else {
            unset($validatedData['image']);
        }

        $teacher->update($validatedData);

        return redirect('/teachers')->with('success', 'Enseignant mis à jour avec succès !');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();

        return redirect('/teachers')->with('success', 'Enseignant supprimé avec succès !');
    }
}
