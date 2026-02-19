
<x-layouts.app :title="'تحرير اختبار'">
  <x-flash/>
  <div class="card">
    <h2>تحرير اختبار: {{ $assessment->title }}</h2>
    <form action="/admin/assessments/{{ $assessment->id }}/update" method="post" class="grid cols-3">@csrf
      <div><label>العنوان</label><input name="title" value="{{ $assessment->title }}"></div>
      <div>
        <label>النوع</label>
        <select name="kind">
          @foreach(['month1'=>'شهر أول','midterm'=>'نصفي','month3'=>'شهر ثالث','final'=>'نهائي','performance'=>'تقييم أداء'] as $k=>$v)
          <option value="{{ $k }}" @selected($assessment->kind===$k)>{{ $v }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label>طريقة الإنشاء</label>
        <select name="method"><option value="manual" @selected($assessment->method==='manual')>يدوي</option><option value="bank" @selected($assessment->method==='bank')>من بنك</option></select>
      </div>
      <div><label>عدد الأسئلة</label><input type="number" name="num_questions" value="{{ $assessment->num_questions }}"></div>
      <div><label>علامة لكل سؤال</label><input type="number" name="per_question" value="{{ $assessment->per_question }}"></div>
      <div style="grid-column: span 3;"><button class="btn">تحديث</button></div>
    </form>
  </div>

  <div class="card" style="margin-top:16px;">
    <h3>الأسئلة</h3>
    <form action="/admin/assessments/{{ $assessment->id }}/questions" method="post" class="grid cols-3">@csrf
      <div>
        <label>النوع</label>
        <select name="type">
          <option value="mcq">اختيار من متعدد</option>
          <option value="tf">صح/خطأ</option>
          <option value="short">إجابة قصيرة</option>
        </select>
      </div>
      <div><label>النص</label><input name="body" placeholder="نص السؤال" required></div>
      <div><label>الخيارات (JSON)</label><input name="options" placeholder='["أ","ب","ج","د"]'></div>
      <div><label>الإجابة الصحيحة</label><input name="correct" placeholder="مثال: ب أو true/false"></div>
      <div><label>الوزن</label><input type="number" name="weight" value="1" min="1" max="10"></div>
      <div style="grid-column: span 3;"><button class="btn">+ إضافة سؤال</button></div>
    </form>

    @if($assessment->questions->isEmpty())
      <div class="alert">لا توجد أسئلة بعد.</div>
    @else
      <ul>
        @foreach($assessment->questions as $q)
          <li style="margin-top:6px;">
            <span class="badge">{{ $q->type }}</span>
            {!! nl2br(e($q->body)) !!}
            @if($q->options)<span class="mono">خيارات: {{ json_encode($q->options, JSON_UNESCAPED_UNICODE) }}</span>@endif
            @if($q->correct)<span class="badge">صح: {{ $q->correct }}</span>@endif
            <form action="/admin/questions/{{ $q->id }}/delete" method="post" style="display:inline;">@csrf<button class="btn">حذف</button></form>
          </li>
        @endforeach
      </ul>
    @endif
  </div>

  <div class="card" style="margin-top:16px;">
    <h3>نتائج هذا الاختبار</h3>
    <a class="btn" href="/admin/assessments/{{ $assessment->id }}/results">عرض النتائج</a>
    <a class="btn ghost" href="/admin/assessments/{{ $assessment->id }}/export">تصدير CSV</a>
  </div>
</x-layouts.app>
