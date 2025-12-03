<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'strapi_id',
        'documentId',
        'companyName',
        'description',
        'address',
        'city',
        'lat',
        'lon',
        'email',
        'website',
        'phone',
        'tags',
    ];

    public function students()
    {
        return $this->hasMany(Student::class);
    }
}
