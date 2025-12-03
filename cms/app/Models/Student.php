<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'strapi_id',
        'documentId',
        'company_id',
        'name',
        'nameAndCompany',
        'year',
        'description',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
