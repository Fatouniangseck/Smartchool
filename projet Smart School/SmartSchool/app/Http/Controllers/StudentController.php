<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
 // 1. LIRE TOUS LES ÉLÈVES (GET /api/students)
    public function index()
    {
        return response()->json(Student::all(), 200);
    }

    // 2. CRÉER UN ÉLÈVE (POST /api/students)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'Prenom' => 'required|string',
            'nom' => 'required|string',
            'student_code' => 'required|string|unique:students',
            'id_classe' => 'required|string',
            'numero de parent' => 'required|string',
        ]);

        $student = Student::create($validated);
        return response()->json($student, 201); // 201 = Created
    }

    // 3. LIRE UN SEUL ÉLÈVE (GET /api/students/{id})
    public function show(string $id)
    {
        $student = Student::findOrFail($id);
        return response()->json($student, 200);
    }

    // 4. MODIFIER UN ÉLÈVE (PUT/PATCH /api/students/{id})
    public function update(Request $request, string $id)
    {
        $student = Student::findOrFail($id);
        $student->update($request->all());
        return response()->json($student, 200);
    }

    // 5. SUPPRIMER UN ÉLÈVE (DELETE /api/students/{id})
    public function destroy(string $id)
    {
        $student = Student::findOrFail($id);
        $student->delete();
        return response()->json(['message' => 'Élève supprimé avec succès'], 200);
    }
}

