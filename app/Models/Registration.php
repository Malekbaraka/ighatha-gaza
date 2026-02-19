<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model {
    protected $table = 'registrations';
    protected $fillable = [
        'session_key','status','submitted_at','full_name','national_id','phone',
        'governorate','area','household_size','female_headed','elderly','disability',
        'beneficiary_id','payload'
    ];
    protected $casts = [
        'payload'=>'array','female_headed'=>'boolean','elderly'=>'boolean','disability'=>'boolean','submitted_at'=>'datetime'
    ];
    public $timestamps = true;
}
