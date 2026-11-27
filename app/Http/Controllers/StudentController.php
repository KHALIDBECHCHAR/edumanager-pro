<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name'    => 'required|max:255',
            'email'   => 'required|email|max:255|unique:students,email',
            'phone'   => 'required',
            'section' => 'required',
            'image'   => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($image = $request->file('image')) {
            $destinationPath = public_path('image/');
            $profileImage    = date('YmdHis') . '.' . $image->getClientOriginalExtension();
            $image->move($destinationPath, $profileImage);
            $validatedData['image'] = $profileImage;
        }

        Student::create($validatedData);

        return redirect('/students')->with('success', 'Étudiant ajouté avec succès !');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validatedData = $request->validate([
            'name'    => 'required|max:255',
            'email'   => 'required|email|max:255|unique:students,email,' . $student->id,
            'phone'   => 'required',
            'section' => 'required',
            'image'   => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($image = $request->file('image')) {
            $destinationPath = public_path('image/');
            $profileImage    = date('YmdHis') . '.' . $image->getClientOriginalExtension();
            $image->move($destinationPath, $profileImage);
            $validatedData['image'] = $profileImage;
        } else {
            unset($validatedData['image']);
        }

        $student->update($validatedData);

        return redirect('/students')->with('success', 'Étudiant mis à jour avec succès !');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect('/students')->with('success', 'Étudiant supprimé avec succès !');
    }
}
