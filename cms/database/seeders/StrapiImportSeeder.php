<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StrapiImportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = base_path('../dataFromStrapi.json');
        if (!file_exists($jsonPath)) {
            $this->command->error("File not found: $jsonPath");
            return;
        }

        $json = file_get_contents($jsonPath);
        $data = json_decode($json, true);

        if (!isset($data['data'])) {
            $this->command->error("Invalid JSON structure");
            return;
        }

        foreach ($data['data'] as $item) {
            $company = \App\Models\Company::updateOrCreate(
                ['documentId' => $item['documentId']],
                [
                    'strapi_id' => $item['id'],
                    'companyName' => $item['companyName'],
                    'description' => $item['description'],
                    'address' => $item['address'],
                    'city' => $item['city'],
                    'lat' => $item['lat'],
                    'lon' => $item['lon'],
                    'email' => $item['email'],
                    'website' => $item['website'],
                    'phone' => $item['phone'],
                    'tags' => $item['tags'],
                ]
            );

            if (isset($item['studenten']) && is_array($item['studenten'])) {
                foreach ($item['studenten'] as $studentData) {
                    \App\Models\Student::updateOrCreate(
                        ['documentId' => $studentData['documentId']],
                        [
                            'company_id' => $company->id,
                            'strapi_id' => $studentData['id'],
                            'name' => $studentData['name'],
                            'nameAndCompany' => $studentData['nameAndCompany'],
                            'year' => $studentData['year'],
                            'description' => $studentData['description'],
                        ]
                    );
                }
            }
        }
    }
}
