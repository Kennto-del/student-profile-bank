<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'school_number',
        'profile_photo',
        'last_name',
        'first_name',
        'middle_name',
        'birthdate',
        'gender',
        'civil_status',
        'card_number',
        'place_birth',
        'current_address',
        'nationality',
        'religion',
        'mobile_number',
        'email',
        'father_name',
        'father_occupation',
        'mother_name',
        'mother_occupation',
        'parents_address',
        'parents_tel',
        'guardian_name',
        'guardian_address',
        'guardian_tel',
        'basis_of_admission',
        'date_of_admission',
        'encoded_by',
        'last_updated_by',
    ];

    public function documents()
    {
        return $this->hasMany(StudentDocument::class);
    }
}
