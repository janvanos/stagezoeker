<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Company::with('students')->get();
        
        $data = $companies->map(function ($company) {
            return [
                'id' => $company->strapi_id ?? $company->id,
                'documentId' => $company->documentId,
                'companyName' => $company->companyName,
                'description' => $company->description,
                'address' => $company->address,
                'city' => $company->city,
                'lat' => $company->lat,
                'lon' => $company->lon,
                'email' => $company->email,
                'website' => $company->website,
                'phone' => $company->phone,
                'createdAt' => $company->created_at?->toIso8601String(),
                'updatedAt' => $company->updated_at?->toIso8601String(),
                'publishedAt' => $company->updated_at?->toIso8601String(),
                'tags' => $company->tags,
                'studenten' => $company->students->map(function ($student) {
                    return [
                        'id' => $student->strapi_id ?? $student->id,
                        'documentId' => $student->documentId,
                        'nameAndCompany' => $student->nameAndCompany,
                        'name' => $student->name,
                        'year' => $student->year,
                        'description' => $student->description,
                        'createdAt' => $student->created_at?->toIso8601String(),
                        'updatedAt' => $student->updated_at?->toIso8601String(),
                        'publishedAt' => $student->updated_at?->toIso8601String(),
                    ];
                })->toArray(),
            ];
        });

        return response()->json([
            'data' => $data,
            'meta' => [
                'pagination' => [
                    'page' => 1,
                    'pageSize' => $companies->count(),
                    'pageCount' => 1,
                    'total' => $companies->count(),
                ],
            ],
        ]);
    }
}
