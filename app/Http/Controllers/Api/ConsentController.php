<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Consent;
use App\Models\AuditLog;

class ConsentController extends Controller {
    public function store(Request $req) {
        $json = $req->json()->all();
        $data = $json ?: $req->all();

        if (!$data || empty($data['accepted'])) {
            return response()->json(['ok'=>false,'error'=>'Consent required'], 422);
        }

        $session = $req->session()->getId();
        $consent = Consent::where('session_key',$session)->first();
        if ($consent) {
            $consent->update([
                'accepted'=>true,
                'accepted_at'=>now(),
                'ip'=>$req->ip(),
                'meta'=>array_merge($consent->meta??[], ['ua'=>$req->userAgent()])
            ]);
        } else {
            $consent = Consent::create([
                'session_key'=>$session,
                'accepted'=>true,
                'accepted_at'=>now(),
                'ip'=>$req->ip(),
                'meta'=>['ua'=>$req->userAgent()]
            ]);
        }

        AuditLog::create([
            'actor_type'=>'guest',
            'action'=>'consent.accepted',
            'ip'=>$req->ip(),
            'meta'=>null
        ]);

        return response()->json(['ok'=>true]);
    }
}
