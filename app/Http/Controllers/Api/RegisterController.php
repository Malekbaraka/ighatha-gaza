<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Registration;
use App\Models\AuditLog;

class RegisterController extends Controller {
    public function store(Request $req) {
        $json = $req->json()->all();
        $in = $json ?: $req->all();

        if (!$in || !(is_array($in))) {
            return response()->json(['ok'=>false,'error'=>'bad input'], 400);
        }
        foreach (['full_name','governorate','area','household_size'] as $k) {
            if (empty($in[$k])) return response()->json(['ok'=>false,'error'=> $k.' required'], 422);
        }
        $govs = ['غزة','شمال غزة','دير البلح','خانيونس','رفح'];
        if (!in_array($in['governorate'], $govs, true)) {
            return response()->json(['ok'=>false,'error'=>'invalid governorate'], 422);
        }

        $reg = Registration::create([
            'session_key'=>$req->session()->getId(),
            'status'=>'submitted',
            'submitted_at'=>now(),
            'full_name'=>$in['full_name'] ?? null,
            'national_id'=>$in['national_id'] ?? null,
            'phone'=>$in['phone'] ?? null,
            'governorate'=>$in['governorate'] ?? null,
            'area'=>$in['area'] ?? null,
            'household_size'=>(int)($in['household_size'] ?? 1),
            'female_headed'=>!empty($in['female_headed']),
            'elderly'=>!empty($in['elderly']),
            'disability'=>!empty($in['disability']),
            'payload'=>$in
        ]);

        AuditLog::create([
            'actor_type'=>'guest',
            'actor_id'=>null,
            'action'=>'registration.create',
            'ip'=>$req->ip(),
            'meta'=>['id'=>$reg->id]
        ]);

        return response()->json(['ok'=>true,'id'=>$reg->id]);
    }
}
