
<x-layouts.app :title="'نتائج الاختبار'">
  <x-flash/>
  <div class="card">
    <h2>نتائج: {{ $ass->title }} — {{ $ass->subject->name }}</h2>
    <table class="table">
      <thead><tr><th>الهوية</th><th>الاسم</th><th>العلامة</th><th>تعديل</th><th>التاريخ</th></tr></thead>
      <tbody>
        @foreach($subs as $s)
          <tr>
            <td>{{ $s->user->id_number }}</td>
            <td>{{ $s->user->full_name }}</td>
            <td>{{ $s->score }}</td>
            <td>
              <form action="/admin/submissions/{{ $s->id }}/override" method="post" class="grid cols-2">@csrf
                <input type="number" step="0.01" name="score" value="{{ $s->score }}">
                <button class="btn">حفظ</button>
              </form>
            </td>
            <td>{{ $s->created_at }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</x-layouts.app>
