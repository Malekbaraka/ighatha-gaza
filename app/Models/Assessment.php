<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assessment extends Model {
    use HasFactory;
    protected $fillable=['subject_id','title','method','total','per_question','num_questions','kind'];
    public function subject(){ return $this->belongsTo(Subject::class); }
    public function questions(){ return $this->hasMany(Question::class); }
}
