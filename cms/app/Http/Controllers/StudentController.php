<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function store(\Illuminate\Http\Request $request, \App\Models\Company $company)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'year' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $data['documentId'] = \Illuminate\Support\Str::random(24);
        $data['company_id'] = $company->id;

        \App\Models\Student::create($data);

        return back()->with('success', 'Student added successfully.');
    }

    public function update(\Illuminate\Http\Request $request, \App\Models\Student $student)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'year' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $student->update($data);

        return back()->with('success', 'Student updated successfully.');
    }
}
