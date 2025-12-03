<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = \App\Models\Company::all();
        return view('companies.index', compact('companies'));
    }

    public function edit(\App\Models\Company $company)
    {
        return view('companies.edit', compact('company'));
    }

    public function create()
    {
        return view('companies.create');
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $data = $request->validate([
            'companyName' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'email' => 'nullable|email',
            'website' => 'nullable|string',
            'phone' => 'nullable|string',
            'tags' => 'nullable|array',
            'lat' => 'nullable|numeric',
            'lon' => 'nullable|numeric',
        ]);

        $data['documentId'] = \Illuminate\Support\Str::random(24);
        
        // Convert tags array to comma-separated string
        if (isset($data['tags']) && is_array($data['tags'])) {
            $data['tags'] = implode(', ', $data['tags']);
        }

        \App\Models\Company::create($data);

        return redirect()->route('companies.index')->with('success', 'Company created successfully.');
    }

    public function update(\Illuminate\Http\Request $request, \App\Models\Company $company)
    {
        $data = $request->validate([
            'companyName' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'email' => 'nullable|email',
            'website' => 'nullable|string',
            'phone' => 'nullable|string',
            'tags' => 'nullable|array',
            'lat' => 'nullable|numeric',
            'lon' => 'nullable|numeric',
        ]);
        
        // Convert tags array to comma-separated string
        if (isset($data['tags']) && is_array($data['tags'])) {
            $data['tags'] = implode(', ', $data['tags']);
        }

        $company->update($data);

        return redirect()->route('companies.index')->with('success', 'Company updated successfully.');
    }
}
