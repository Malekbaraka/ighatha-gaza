<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class StudentSubmission extends Model {
    use HasFactory;
    protected $fillable=['assessment_id','user_id','score','details','graded_at'];
    protected $casts=['details'=>'array','graded_at'=>'datetime'];
    public function user(){ return $this->belongsTo(User::class); }
    public function assessment(){ return $this->belongsTo(Assessment::class); }
}
