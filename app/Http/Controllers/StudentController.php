<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\{Subject,Assessment,Question,StudentSubmission,Lesson,Unit};

class StudentController extends Controller
{
    public function home(){
        $user = auth()->user();
        if(!$user) return redirect('/login-pin');
        return view('student.index',compact('user'));
    }
    public function semester($semester){
        $user = auth()->user();
        if(!$user) return redirect('/login-pin');
        $q = Subject::with('grade')->where('grade_id',$user->grade_id)
            ->where('semester',$semester);
        if(in_array($user->grade->number,[11,12])){
            $q->where(function($qq) use($user){
                $qq->whereNull('stream')->orWhere('stream',$user->stream);
            });
        }
        $subjects = $q->orderBy('name')->get();
        return view('student.semester', compact('subjects','semester'));
    }
    public function subject($id){
        $subject = Subject::with(['units.lessons.resources','assessments'])->findOrFail($id);
        return view('student.subject', compact('subject'));
    }
    public function take($id){
        $ass = Assessment::with('questions')->findOrFail($id);
        $user = auth()->user();
        // منع تكرار التقديم
        $exists = StudentSubmission::where('assessment_id',$ass->id)->where('user_id',$user->id)->first();
        if($exists) return redirect('/results')->with('ok','لقد قدمت هذا الاختبار سابقًا.');
        return view('student.take', compact('ass'));
    }
    public function submit(Request $req, $id){
        $ass = Assessment::with('questions')->findOrFail($id);
        $user = auth()->user();
        $answers = $req->input('a',[]);
        $score = 0;
        foreach($ass->questions as $idx=>$q){
            $ans = $answers[$q->id] ?? null;
            if($q->type==='mcq' && $ans!==null){
                if(trim($ans)===trim((string)$q->correct)) $score += ($ass->per_question * ($q->weight ?? 1));
            } elseif($q->type==='tf' && $ans!==null){
                if(strtolower($ans)===strtolower((string)$q->correct)) $score += ($ass->per_question * ($q->weight ?? 1));
            } // short يُصحح إدويًا
        }
        $sub = StudentSubmission::create([
            'assessment_id'=>$ass->id,
            'user_id'=>$user->id,
            'score'=>$score,
            'details'=>$answers,
            'graded_at'=>null,
        ]);
        return redirect('/results')->with('ok','تم الإرسال. علامتك الأولية: '.$score);
    }
    public function results(){
        $user = auth()->user();
        $subs = StudentSubmission::with(['assessment.subject'])->where('user_id',$user->id)->orderBy('created_at','desc')->get();
        return view('student.results', compact('subs'));
    }
}
