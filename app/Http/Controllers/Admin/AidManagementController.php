<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AidType;
use App\Models\AidRequest;
use App\Models\Beneficiary;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AidManagementController extends Controller
{
    // صفحة أنواع المساعدات + إضافة نوع جديد
    public function index()
    {
        $types = AidType::orderBy('id')->get();
        return view('admin.aid.index', compact('types'));
    }

    // إضافة نوع مساعدة جديد (زر من index)
    public function storeAidType(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:100'],
        ]);

        $name = trim($data['name']);
        $slug = $data['slug'] ?? Str::slug($name, '_');

        if (!$slug) {
            // لو الاسم عربي وطلع slug فاضي
            $slug = 'aid_' . substr(md5($name . microtime()), 0, 6);
        }

        // تأكد من فريدية الـ slug
        $base = $slug;
        $i = 1;
        while (AidType::where('slug', $slug)->exists()) {
            $slug = $base . '_' . $i++;
        }

        AidType::create(['name' => $name, 'slug' => $slug]);

        return back()->with('success', 'تم إضافة نوع المساعدة: ' . $name);
    }

    // عرض مستفيدين لذلك النوع + فلاتر + زر الزيادة الجماعية
    public function show(AidType $aidType, Request $request)
    {
        // Subquery لمجموع مرات الاستلام لهذا النوع
        $timesSub = AidRequest::selectRaw('beneficiary_id, SUM(times_received) as t')
            ->where('aid_type_id', $aidType->id)
            ->groupBy('beneficiary_id');

        $q = Beneficiary::query()
            ->leftJoinSub($timesSub, 'ar', 'ar.beneficiary_id', '=', 'beneficiaries.id')
            ->select('beneficiaries.*', DB::raw('COALESCE(ar.t,0) as received_times'));

        // فلاتر
        if ($g = $request->get('governorate')) {
            $q->where('governorate', $g);
        }
        if ($min = $request->get('family_min')) {
            $q->where('family_members', '>=', (int)$min);
        }
        if ($max = $request->get('family_max')) {
            $q->where('family_members', '<=', (int)$max);
        }
        if ($rmin = $request->get('received_min')) {
            $q->whereRaw('COALESCE(ar.t,0) >= ?', [(int)$rmin]);
        }
        if ($rmax = $request->get('received_max')) {
            $q->whereRaw('COALESCE(ar.t,0) <= ?', [(int)$rmax]);
        }

        $beneficiaries = $q->orderByDesc('id')->paginate(20)->withQueryString();

        // map مرات الاستلام لسهولة العرض بالأزرار الفردية
        $timesByBen = AidRequest::where('aid_type_id', $aidType->id)
            ->selectRaw('beneficiary_id, SUM(times_received) as total')
            ->groupBy('beneficiary_id')
            ->pluck('total', 'beneficiary_id');

        return view('admin.aid.show', compact('aidType', 'beneficiaries', 'timesByBen'));
    }

    // ضبط عدد المرات لمستفيد (فردي)
    public function setTimes(Request $request, AidType $aidType, Beneficiary $beneficiary)
    {
        $request->validate(['times' => ['required', 'integer', 'min:0']]);

        $ar = AidRequest::firstOrNew([
            'aid_type_id'   => $aidType->id,
            'beneficiary_id' => $beneficiary->id,
        ]);
        $ar->times_received = (int) $request->times;
        $ar->save();

        return back()->with('success', 'تم التحديث.');
    }

    // زيادة مرّة واحدة لمستفيد (فردي)
    public function increment(AidType $aidType, Beneficiary $beneficiary)
    {
        $ar = AidRequest::firstOrNew([
            'aid_type_id'   => $aidType->id,
            'beneficiary_id' => $beneficiary->id,
        ]);
        $ar->times_received = (int) ($ar->times_received ?? 0) + 1;
        $ar->save();

        return back()->with('success', 'تمت الزيادة.');
    }

    // زيادة جماعية لكل نتيجة التصفية الحالية
    public function bulkIncrement(Request $request, AidType $aidType)
    {
        $timesSub = AidRequest::selectRaw('beneficiary_id, SUM(times_received) as t')
            ->where('aid_type_id', $aidType->id)
            ->groupBy('beneficiary_id');

        $q = Beneficiary::query()
            ->leftJoinSub($timesSub, 'ar', 'ar.beneficiary_id', '=', 'beneficiaries.id');

        if ($g = $request->get('governorate')) $q->where('governorate', $g);
        if ($min = $request->get('family_min')) $q->where('family_members', '>=', (int)$min);
        if ($max = $request->get('family_max')) $q->where('family_members', '<=', (int)$max);
        if ($rmin = $request->get('received_min')) $q->whereRaw('COALESCE(ar.t,0) >= ?', [(int)$rmin]);
        if ($rmax = $request->get('received_max')) $q->whereRaw('COALESCE(ar.t,0) <= ?', [(int)$rmax]);

        $ids = $q->pluck('beneficiaries.id'); // كل الظاهرين (حسب الفلاتر)

        $count = 0;
        DB::transaction(function () use ($ids, $aidType, &$count) {
            foreach ($ids->chunk(300) as $chunk) {
                foreach ($chunk as $bid) {
                    $ar = AidRequest::firstOrNew([
                        'aid_type_id'   => $aidType->id,
                        'beneficiary_id' => $bid,
                    ]);
                    $ar->times_received = (int) ($ar->times_received ?? 0) + 1;
                    $ar->save();
                    $count++;
                }
            }
        });

        return back()->with('success', 'تمت إضافة مساعدة مرة واحدة لـ ' . $count . ' مستفيد/ـة حسب التصفية.');
    }

    // قائمة المستفيدين (الأدمن) مع فلاتر
    public function listBeneficiaries(Request $request)
    {
        $q = Beneficiary::query();

        if ($s = $request->get('q')) {
            $q->where(function ($w) use ($s) {
                $w->where('full_name', 'like', '%' . $s . '%')
                    ->orWhere('national_id', 'like', '%' . $s . '%');
            });
        }
        if ($g = $request->get('governorate')) $q->where('governorate', $g);
        if ($fm = $request->get('family_max')) $q->where('family_members', '<=', (int) $fm);
        if ($st = $request->get('status')) $q->where('status', $st);

        $beneficiaries = $q->latest()->paginate(15)->withQueryString();

        $timesTotals = AidRequest::selectRaw('beneficiary_id, SUM(times_received) as total')
            ->groupBy('beneficiary_id')
            ->pluck('total', 'beneficiary_id');

        return view('admin.beneficiaries.index', compact('beneficiaries', 'timesTotals'));
    }

    // تحديث الحالة
    public function updateStatus(Request $request, Beneficiary $beneficiary)
    {
        $request->validate([
            'status' => ['required', 'in:accepted,rejected,pending'],
        ]);

        $old = $beneficiary->status;
        $beneficiary->update(['status' => $request->status]);

        // تسجيل اختياري (يتخطى إذا الأعمدة مختلفة)
        if (Schema::hasTable('audit_logs')) {
            $changes = json_encode(['from' => $old, 'to' => $request->status], JSON_UNESCAPED_UNICODE);
            $row = ['action' => 'status_change', 'user_id' => optional(auth()->user())->id, 'created_at' => now(), 'updated_at' => now()];

            if (Schema::hasColumn('audit_logs', 'entity') && Schema::hasColumn('audit_logs', 'entity_id') && Schema::hasColumn('audit_logs', 'changes')) {
                $row += ['entity' => 'beneficiary', 'entity_id' => $beneficiary->id, 'changes' => $changes];
                DB::table('audit_logs')->insert($row);
            } elseif (Schema::hasColumn('audit_logs', 'table') && Schema::hasColumn('audit_logs', 'row_id') && Schema::hasColumn('audit_logs', 'data')) {
                $row += ['table' => 'beneficiaries', 'row_id' => $beneficiary->id, 'data' => $changes];
                DB::table('audit_logs')->insert($row);
            } elseif (Schema::hasColumn('audit_logs', 'model') && Schema::hasColumn('audit_logs', 'model_id') && Schema::hasColumn('audit_logs', 'payload')) {
                $row += ['model' => 'Beneficiary', 'model_id' => $beneficiary->id, 'payload' => $changes];
                DB::table('audit_logs')->insert($row);
            }
        }

        $msgMap = ['accepted' => 'تم قبول المستفيد.', 'rejected' => 'تم رفض المستفيد.', 'pending' => 'تم تحويل الحالة إلى قيد المراجعة.'];
        return back()->with('success', $msgMap[$request->status] ?? 'تم التحديث.');
    }

    // تصدير CSV
    public function exportCsv(Request $request)
    {
        $q = Beneficiary::query();
        if ($s = $request->get('q')) $q->where(function ($w) use ($s) {
            $w->where('full_name', 'like', "%$s%")->orWhere('national_id', 'like', "%$s%");
        });
        if ($g = $request->get('governorate')) $q->where('governorate', $g);
        if ($fm = $request->get('family_max')) $q->where('family_members', '<=', (int)$fm);
        if ($st = $request->get('status')) $q->where('status', $st);

        $rows = $q->orderBy('id', 'desc')->get(['id', 'full_name', 'national_id', 'phone', 'birth_date', 'governorate', 'family_members', 'status', 'created_at']);

        $filename = 'beneficiaries-' . now()->format('Ymd-His') . '.csv';
        $headers = ['Content-Type' => 'text/csv; charset=UTF-8', 'Content-Disposition' => 'attachment; filename="' . $filename . '"'];

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['ID', 'الاسم', 'الهوية', 'الجوال', 'الميلاد', 'المحافظة', 'الأفراد', 'الحالة', 'تاريخ الإنشاء']);
            foreach ($rows as $r) {
                $birth = $r->birth_date;
                if ($birth instanceof \Carbon\Carbon) $birth = $birth->format('Y-m-d');
                elseif (!is_string($birth) && !empty($birth)) {
                    try {
                        $birth = \Illuminate\Support\Carbon::parse($birth)->format('Y-m-d');
                    } catch (\Throwable $e) {
                        $birth = '';
                    }
                }
                fputcsv($out, [$r->id, $r->full_name, $r->national_id, $r->phone, $birth, $r->governorate, $r->family_members, $r->status, $r->created_at]);
            }
            fclose($out);
        }, $filename, $headers);
    }
}
