<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreBeneficiaryRequest;
use App\Models\AidRequest;
use App\Models\Beneficiary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class BeneficiaryController extends Controller
{
    public function create() { return view('beneficiaries.create'); }

    public function store(StoreBeneficiaryRequest $request)
    {
        $nid   = strtr($request->input('national_id',''), '٠١٢٣٤٥٦٧٨٩', '0123456789');
        $nid   = preg_replace('/\D/','',$nid);
        $phone = strtr($request->input('phone',''), '٠١٢٣٤٥٦٧٨٩', '0123456789');
        $phone = preg_replace('/\D/','',$phone);
        $request->merge(['national_id'=>$nid,'phone'=>$phone]);

        $data = $request->validated();
        $data['status'] = 'pending';

        $exists = Beneficiary::where('national_id', $data['national_id'])
            ->orWhere('phone', $data['phone'])->first();
        if ($exists) {
            return back()->withErrors(['national_id' => 'هذا السجل موجود مسبقًا برقم الهوية أو الجوال.'])->withInput();
        }

        if (Schema::hasColumn('beneficiaries', 'household_size')) $data['household_size'] = (int)($data['family_members'] ?? 1);
        if (Schema::hasColumn('beneficiaries', 'area')) $data['area'] = $request->input('area', '');
        foreach (['female_headed','elderly','disability'] as $f) {
            if (Schema::hasColumn('beneficiaries', $f) && !isset($data[$f])) $data[$f] = 0;
        }
        if (Schema::hasColumn('beneficiaries', 'meta') && !isset($data['meta'])) $data['meta'] = null;

        Beneficiary::create($data);
        return redirect()->route('beneficiaries.inquiry.form')->with('success', 'تم تسجيل بياناتك بنجاح. يمكنك الآن الاستعلام عن حالتك.');
    }

    public function inquiryForm() { return view('beneficiaries.inquiry'); }

    public function inquiry(Request $request)
    {
        $nid = strtr((string)$request->input('national_id',''), '٠١٢٣٤٥٦٧٨٩', '0123456789');
        $nid = preg_replace('/\D/','',$nid);
        $request->merge(['national_id'=>$nid]);

        $request->validate(['national_id' => ['required', 'regex:/^\d{9,10}$/']], ['national_id.regex' => 'رقم الهوية يجب أن يكون 9 أو 10 أرقام.']);

        $candidates = [$nid];
        if (strlen($nid) === 9) $candidates[] = '0'.$nid;
        elseif (strlen($nid) === 10 && str_starts_with($nid,'0')) $candidates[] = substr($nid,1);

        $beneficiary = Beneficiary::whereIn('national_id', $candidates)->first();
        if (!$beneficiary) return back()->withErrors(['national_id'=>'لا يوجد مستفيد بهذا الرقم.'])->withInput();

        $totalTimes = AidRequest::where('beneficiary_id',$beneficiary->id)->sum('times_received');
        $byType = AidRequest::where('beneficiary_id',$beneficiary->id)
            ->join('aid_types','aid_types.id','=','aid_requests.aid_type_id')
            ->select('aid_types.name as type','times_received')->get();

        return view('beneficiaries.inquiry_result', compact('beneficiary','totalTimes','byType'));
    }
}
