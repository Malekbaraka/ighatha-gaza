<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model {
    use HasFactory;
    protected $fillable=['unit_id','title','body'];
    public function unit(){ return $this->belongsTo(Unit::class); }
    public function resources(){ return $this->hasMany(ResourceItem::class,'lesson_id'); }
}
