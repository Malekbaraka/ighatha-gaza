<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model {
    use HasFactory;
    protected $fillable=['assessment_id','type','body','options','correct','weight'];
    protected $casts=['options'=>'array'];
    public function assessment(){ return $this->belongsTo(Assessment::class); }
}
