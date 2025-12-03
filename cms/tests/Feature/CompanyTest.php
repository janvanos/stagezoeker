<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CompanyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_companies_index_screen_can_be_rendered(): void
    {
        \App\Models\Company::create([
            'documentId' => 'test_doc_id',
            'companyName' => 'Test Company',
        ]);

        $response = $this->get('/companies');

        $response->assertStatus(200);
        $response->assertSee('Companies');
        $response->assertSee('Test Company');
    }

    public function test_companies_edit_screen_can_be_rendered(): void
    {
        $company = \App\Models\Company::create([
            'documentId' => 'test_doc_id_2',
            'companyName' => 'Test Company 2',
        ]);

        $response = $this->get("/companies/{$company->id}/edit");
        $response->assertStatus(200);
        $response->assertSee($company->companyName);
    }

    public function test_companies_can_be_created(): void
    {
        $response = $this->post('/companies', [
            'companyName' => 'New Test Company',
            'city' => 'Test City',
            'email' => 'test@example.com',
        ]);

        $response->assertRedirect('/companies');
        $this->assertDatabaseHas('companies', [
            'companyName' => 'New Test Company',
            'city' => 'Test City',
        ]);
    }
}
