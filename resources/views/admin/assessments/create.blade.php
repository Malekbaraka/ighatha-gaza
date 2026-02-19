
<x-layouts.app :title="'إنشاء اختبار'">
  <x-flash/>
  <div class="card">
    <h2>إنشاء اختبار</h2>
    <form action="/admin/assessments" method="post" class="grid cols-3">@csrf
      <div>
        <label>المادة</label>
        <select name="subject_id" required>
          @foreach($subjects as $s)
            <option value="{{ $s->id }}" @selected(request('subject_id')==$s->id)>
              {{ $s->grade->name }} — {{ $s->name }} @if($s->stream) ({{ $s->stream }}) @endif — {{ $s->semester==='first'?'الأول':'الثاني' }}
            </option>
          @endforeach
        </select>
      </div>
      <div><label>العنوان</label><input name="title" value="{{ old('title') }}" required></div>
      <div>
        <label>النوع</label>
        <select name="kind">
          <option value="month1">شهر أول (10)</option>
          <option value="midterm">نصفي (3)</option>
          <option value="month3">شهر ثالث (10)</option>
          <option value="final">نهائي (40)</option>
          <option value="performance">تقييم أداء (10)</option>
        </select>
      </div>
      <div><label>طريقة الإنشاء</label>
        <select name="method"><option value="manual">يدوي</option><option value="bank">من بنك</option></select>
      </div>
      <div><label>عدد الأسئلة</label><input type="number" name="num_questions" value="5" min="1"></div>
      <div><label>علامة لكل سؤال</label><input type="number" name="per_question" value="2" min="1"></div>
      <div style="grid-column: span 3;"><button class="btn">حفظ</button></div>
    </form>
  </div>
</x-layouts.app>
