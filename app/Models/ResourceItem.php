<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResourceItem extends Model {
    use HasFactory;
    protected $table='resources';
    protected $fillable=['lesson_id','type','path','title'];
    protected $appends=['is_external'];
    public function lesson(){ return $this->belongsTo(Lesson::class); }
    public function getIsExternalAttribute(){
        return in_array($this->type, ['youtube','link']);
    }
}
