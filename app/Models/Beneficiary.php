<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beneficiary extends Model
{
    use HasFactory;

    // اسم الجدول إن احتجت تصريحه صراحة:
    // protected $table = 'beneficiaries';

    protected $fillable = [
        'full_name',
        'national_id',
        'phone',
        'birth_date',
        'governorate',
        'family_members',
        'status',

        // حقول قديمة موجودة في جدولك (للتوافق)
        'area',
        'household_size',
        'female_headed',
        'elderly',
        'disability',
        'meta',
    ];

    protected $casts = [
        'birth_date'     => 'date',
        'family_members' => 'integer',
        'female_headed'  => 'boolean',
        'elderly'        => 'boolean',
        'disability'     => 'boolean',
    ];

    public function aidRequests()
    {
        return $this->hasMany(AidRequest::class);
    }
}
