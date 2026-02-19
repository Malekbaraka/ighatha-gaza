<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\{Subject,Grade,Unit,Lesson,ResourceItem};

class AdminSubjectsController extends Controller
{
    public function index(){
        $subjects = Subject::with('grade')->orderBy('grade_id')->orderBy('name')->paginate(30);
        return view('admin.subjects.index', compact('subjects'));
    }
    public function create(){
        $grades = Grade::orderBy('number')->get();
        return view('admin.subjects.create', compact('grades'));
    }
    public function store(Request $request){
        $data = $request->validate([
            'grade_id'=>'required|exists:grades,id',
            'name'=>'required|string|max:255',
            'semester'=>['required',Rule::in(['first','second'])],
            'stream'=>'nullable|string|max:50',
            'code'=>'nullable|string|max:50',
        ]);
        Subject::create($data);
        return redirect('/admin/subjects')->with('ok','تمت إضافة المادة.');
    }
    public function edit($id){
        $subject = Subject::with(['units.lessons.resources','assessments'])->findOrFail($id);
        $grades = Grade::orderBy('number')->get();
        return view('admin.subjects.edit', compact('subject','grades'));
    }
    public function update(Request $request, $id){
        $subject = Subject::findOrFail($id);
        $data = $request->validate([
            'grade_id'=>'required|exists:grades,id',
            'name'=>'required|string|max:255',
            'semester'=>['required',Rule::in(['first','second'])],
            'stream'=>'nullable|string|max:50',
            'code'=>'nullable|string|max:50',
        ]);
        $subject->update($data);
        return back()->with('ok','تم تحديث المادة.');
    }
    // Units
    public function addUnit(Request $request, $subjectId){
        $subject = Subject::findOrFail($subjectId);
        $data = $request->validate(['title'=>'required|string|max:255','order'=>'nullable|integer']);
        $subject->units()->create($data);
        return back()->with('ok','تمت إضافة الوحدة.');
    }
    public function updateUnit(Request $request, $unitId){
        $u = Unit::findOrFail($unitId);
        $data = $request->validate(['title'=>'required','order'=>'nullable|integer']);
        $u->update($data);
        return back()->with('ok','تم حفظ الوحدة.');
    }
    public function deleteUnit($unitId){
        Unit::findOrFail($unitId)->delete();
        return back()->with('ok','تم حذف الوحدة.');
    }
    // Lessons
    public function addLesson(Request $request, $unitId){
        $u = Unit::findOrFail($unitId);
        $data=$request->validate(['title'=>'required','body'=>'nullable']);
        $u->lessons()->create($data);
        return back()->with('ok','تمت إضافة الدرس.');
    }
    public function updateLesson(Request $request, $lessonId){
        $l = Lesson::findOrFail($lessonId);
        $data=$request->validate(['title'=>'required','body'=>'nullable']);
        $l->update($data);
        return back()->with('ok','تم حفظ الدرس.');
    }
    // Resources
    public function addResource(Request $request, $lessonId){
        $l = Lesson::findOrFail($lessonId);
        $data=$request->validate([
            'type'=>'required|in:file,pdf,video,youtube,link',
            'title'=>'required|string|max:255',
            'url'=>'nullable|url',
            'file'=>'nullable|file|mimes:pdf,mp4,jpeg,jpg,png,gif,webp|max:51200'
        ]);
        $path=null;
        if(in_array($data['type'],['youtube','link'])){
            $path=$data['url'];
        } else if($request->hasFile('file')){
            $path = $request->file('file')->store('resources','public');
        }
        ResourceItem::create(['lesson_id'=>$l->id,'type'=>$data['type'],'path'=>$path,'title'=>$data['title']]);
        return back()->with('ok','تمت إضافة المورد.');
    }
    public function deleteResource($id){
        ResourceItem::findOrFail($id)->delete();
        return back()->with('ok','تم حذف المورد.');
    }
}
