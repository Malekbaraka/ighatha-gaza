<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model {
    protected $table = 'audit_logs';
    protected $fillable = ['actor_type','actor_id','action','ip','meta'];
    protected $casts = ['meta'=>'array'];
    public $timestamps = true;
}
