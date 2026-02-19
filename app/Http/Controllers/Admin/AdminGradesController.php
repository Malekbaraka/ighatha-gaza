<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Grade,Subject,User,StudentSubmission};

class AdminGradesController extends Controller
{
    public function show($gradeId, Request $request){
        $grade = Grade::findOrFail($gradeId);
        $subjects = Subject::with('grade')
            ->where('grade_id',$gradeId)
            ->when(in_array($grade->number,[11,12]) && $request->stream, fn($q)=>$q->where('stream',$request->stream))
            ->orderBy('semester')->orderBy('name')->get();
        return view('admin.grades.show', compact('grade','subjects'));
    }
    public function students($gradeId, Request $request){
        $grade = Grade::findOrFail($gradeId);
        $q = User::where('grade_id',$gradeId);
        if(in_array($grade->number,[11,12]) && $request->stream){
            $q->where('stream',$request->stream);
        }
        $students = $q->orderBy('full_name')->paginate(30);
        // اجمع أحدث نتيجة لكل طالب لكل اختبار (ممكن تحسين لاحقًا)
        $subs = StudentSubmission::with(['user','assessment'])->whereIn('user_id',$students->pluck('id'))->get();
        return view('admin.grades.students', compact('grade','students','subs'));
    }
    public function export($gradeId, Request $request){
        $grade = Grade::findOrFail($gradeId);
        $q = User::where('grade_id',$gradeId);
        if(in_array($grade->number,[11,12]) && $request->stream){
            $q->where('stream',$request->stream);
        }
        $students = $q->orderBy('full_name')->get();
        $headers=['Content-Type'=>'text/csv; charset=UTF-8','Content-Disposition'=>'attachment; filename="grade_'+$gradeId+'_students.csv"'];
        $callback=function() use($students){
            $out=fopen('php://output','w');
            fputcsv($out,['ID Number','Full Name','Stream']);
            foreach($students as $s){
                fputcsv($out,[$s->id_number,$s->full_name,$s->stream]);
            }
            fclose($out);
        };
        return response()->stream($callback,200,$headers);
    }
}
