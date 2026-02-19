
<x-layouts.app :title="'المرحلة'">
  <x-flash/>
  <div class="card">
    <h2>المرحلة: {{ $grade->name }}</h2>
    @if(in_array($grade->number,[11,12]))
      <form method="get" class="grid cols-3" style="margin-top:8px;">
        <div><label>اختر الفرع</label>
          <select name="stream">
            <option value="">— جميع الفروع —</option>
            @foreach(['scientific'=>'علمي','literary'=>'أدبي','sharia'=>'شرعي','entrepreneurial'=>'ريادي','industrial'=>'صناعي'] as $k=>$v)
              <option value="{{ $k }}" @selected(request('stream')===$k)>{{ $v }}</option>
            @endforeach
          </select>
        </div>
        <div style="align-self:end;"><button class="btn">تصفية</button></div>
      </form>
    @endif
  </div>

  <div class="grid cols-3" style="margin-top:16px;">
    <div class="card">
      <h3>المواد ({{ $subjects->count() }})</h3>
      <a class="btn" href="/admin/subjects/create">إضافة مادة</a>
      <ul>
        @foreach($subjects as $s)
          <li style="margin-top:10px;">
            <span class="badge">{{ $s->semester==='first'?'الأول':'الثاني' }}</span>
            @if($s->stream) <span class="badge">فرع: {{ $s->stream }}</span> @endif
            <strong>{{ $s->name }}</strong>
            <a class="btn" href="/admin/subjects/{{ $s->id }}/edit">تحرير</a>
            <a class="btn ghost" href="/admin/assessments/create?subject_id={{ $s->id }}">إضافة اختبار</a>
          </li>
        @endforeach
      </ul>
    </div>
    <div class="card">
      <h3>الطلاب</h3>
      <a class="btn" href="/admin/grades/{{ $grade->id }}/students{{ request('stream') ? ('?stream='.request('stream')) : '' }}">إدارة الطلاب والدرجات</a>
    </div>
    <div class="card">
      <h3>تصدير</h3>
      <a class="btn" href="/admin/grades/{{ $grade->id }}/export{{ request('stream') ? ('?stream='.request('stream')) : '' }}">تصدير CSV للدرجات</a>
    </div>
  </div>
</x-layouts.app>
