
<x-layouts.app :title="'الاختبارات'">
  <x-flash/>
  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;">
      <h2>قائمة الاختبارات</h2>
      <a class="btn" href="/admin/assessments/create">إنشاء اختبار</a>
    </div>
    <table class="table" style="margin-top:10px;">
      <thead><tr><th>المادة</th><th>العنوان</th><th>النوع</th><th>طريقة الإنشاء</th><th>أسئلة</th><th>الإجراءات</th></tr></thead>
      <tbody>
      @foreach($assessments as $a)
        <tr>
          <td>{{ $a->subject->name }}</td>
          <td>{{ $a->title }}</td>
          <td>{{ $a->kind }}</td>
          <td>{{ $a->method }}</td>
          <td>{{ $a->num_questions }} × {{ $a->per_question }} = {{ $a->total }}</td>
          <td>
            <a class="btn" href="/admin/assessments/{{ $a->id }}/edit">تحرير</a>
            <a class="btn ghost" href="/admin/assessments/{{ $a->id }}/results">نتائج</a>
          </td>
        </tr>
      @endforeach
      </tbody>
    </table>
    {{ $assessments->links() }}
  </div>
</x-layouts.app>
