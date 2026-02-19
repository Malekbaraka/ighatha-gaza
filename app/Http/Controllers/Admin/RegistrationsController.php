<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Registration;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RegistrationsController extends Controller {
    public function index(Request $r) {
        $q = Registration::orderByDesc('id');
        if ($status = $r->query('status')) $q->where('status',$status);
        $regs = $q->paginate(50);
        return view('admin.registrations', compact('regs'));
    }
    public function updateStatus(Request $r) {
        $id = (int)$r->input('id');
        $status = $r->input('status','submitted');
        if (!in_array($status, ['submitted','approved','rejected'])) $status='submitted';
        Registration::where('id',$id)->update(['status'=>$status]);
        return redirect()->route('admin.registrations');
    }
    public function exportCsv(): StreamedResponse {
        $response = new StreamedResponse(function() {
            $out = fopen('php://output','w');
            fputcsv($out, ['id','status','submitted_at','full_name','governorate','area','household_size','female_headed','elderly','disability','phone','national_id']);
            Registration::orderBy('id')->chunk(500, function($chunk) use ($out){
                foreach ($chunk as $r) {
                    fputcsv($out, [$r->id,$r->status,$r->submitted_at,$r->full_name,$r->governorate,$r->area,$r->household_size,$r->female_headed,$r->elderly,$r->disability,$r->phone,$r->national_id]);
                }
            });
            fclose($out);
        });
        $response->headers->set('Content-Type','text/csv; charset=utf-8');
        $response->headers->set('Content-Disposition','attachment; filename="registrations.csv"');
        return $response;
    }
}
