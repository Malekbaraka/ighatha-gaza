<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Subject,Assessment,Question,StudentSubmission};
class AdminAssessmentsController extends Controller
{
    public function index(){ $assessments=Assessment::with('subject')->orderBy('id','desc')->paginate(20); return view('admin.assessments.index', compact('assessments')); }
    public function create(Request $request){ $subjects=Subject::with('grade')->orderBy('grade_id')->orderBy('name')->get(); return view('admin.assessments.create', compact('subjects')); }
    public function store(Request $request){
        $data=$request->validate([
            'subject_id'=>'required|exists:subjects,id','title'=>'required|string|max:255','method'=>'required|in:manual,bank',
            'per_question'=>'required|integer|min:1|max:100','num_questions'=>'required|integer|min:1|max:200','kind'=>'required|in:month1,midterm,month3,final,performance'
        ]);
        $data['total']=$data['per_question']*$data['num_questions'];
        $ass=Assessment::create($data);
        return redirect('/admin/assessments/'.$ass->id.'/edit')->with('ok','تم إنشاء الاختبار.');
    }
    public function edit($id){ $assessment=Assessment::with('subject','questions')->findOrFail($id); return view('admin.assessments.edit', compact('assessment')); }
    public function update(Request $request, $id){
        $ass=Assessment::findOrFail($id);
        $data=$request->validate([
            'title'=>'required|string|max:255','method'=>'required|in:manual,bank','per_question'=>'required|integer|min:1|max:100',
            'num_questions'=>'required|integer|min:1|max:200','kind'=>'required|in:month1,midterm,month3,final,performance'
        ]);
        $data['total']=$data['per_question']*$data['num_questions'];
        $ass->update($data);
        return back()->with('ok','تم تحديث الاختبار.');
    }
    public function storeQuestion(Request $request, $assessmentId){
        $assessment=Assessment::findOrFail($assessmentId);
        $data=$request->validate([
            'type'=>'required|in:mcq,tf,short','body'=>'required|string','options'=>'nullable|string','correct'=>'nullable|string','weight'=>'nullable|integer|min:1|max:10'
        ]);
        $options = $data['options'] ? json_decode($data['options'], true) : null;
        \App\Models\Question::create([
            'assessment_id'=>$assessment->id,'type'=>$data['type'],'body'=>$data['body'],'options'=>$options,'correct'=>$data['correct'] ?? null,'weight'=>$data['weight'] ?? 1
        ]);
        return back()->with('ok','تمت إضافة السؤال.');
    }
    public function deleteQuestion($questionId){ \App\Models\Question::findOrFail($questionId)->delete(); return back()->with('ok','تم حذف السؤال.'); }
    public function results($id){ $ass=Assessment::with('subject')->findOrFail($id); $subs=StudentSubmission::with('user')->where('assessment_id',$ass->id)->orderBy('created_at','desc')->get(); return view('admin.assessments.results', compact('ass','subs')); }
    public function overrideScore(Request $request, $submissionId){
        $data=$request->validate(['score'=>'required|numeric|min:0|max:1000']);
        $sub=StudentSubmission::findOrFail($submissionId);
        $sub->score=$data['score']; $sub->graded_at=now(); $sub->save();
        return back()->with('ok','تم تعديل علامة الطالب.');
    }
    public function exportCsv($id){
        $ass=Assessment::with('subject')->findOrFail($id);
        $subs=StudentSubmission::with('user')->where('assessment_id',$ass->id)->get();
        $headers=['Content-Type'=>'text/csv; charset=UTF-8','Content-Disposition'=>'attachment; filename="assessment_'+$ass->id+'_results.csv"'];
        $callback=function() use($subs){
            $out=fopen('php://output','w');
            fputcsv($out,['Student ID','Full Name','Score','Graded At']);
            foreach($subs as $s){ fputcsv($out,[$s->user->id_number,$s->user->full_name,$s->score,$s->graded_at]); }
            fclose($out);
        };
        return response()->stream($callback,200,$headers);
    }
}
