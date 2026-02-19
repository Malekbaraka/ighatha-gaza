<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Consent extends Model {
    protected $table = 'consents';
    protected $fillable = ['session_key','accepted','accepted_at','ip','meta'];
    protected $casts = ['accepted'=>'boolean','accepted_at'=>'datetime','meta'=>'array'];
    public $timestamps = true;
}
