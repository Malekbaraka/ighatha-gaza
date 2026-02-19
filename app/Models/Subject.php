<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model {
    use HasFactory;
    protected $fillable=['grade_id','name','code','semester','stream'];
    public function grade(){ return $this->belongsTo(Grade::class); }
    public function units(){ return $this->hasMany(Unit::class); }
    public function assessments(){ return $this->hasMany(Assessment::class); }
}
