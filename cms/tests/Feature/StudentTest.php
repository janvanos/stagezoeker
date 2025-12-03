<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class StudentTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_can_be_added_to_company(): void
    {
        $company = \App\Models\Company::create([
            'documentId' => 'test_doc_id',
            'companyName' => 'Test Company',
        ]);

        $response = $this->post("/companies/{$company->id}/students", [
            'name' => 'New Student',
            'year' => '2025',
            'description' => 'Test Description',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('students', [
            'name' => 'New Student',
            'company_id' => $company->id,
        ]);
    }
}
