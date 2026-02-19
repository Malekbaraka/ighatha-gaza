
<x-layouts.app :title="'نتائجي'">
  <x-flash/>
  <div class="card">
    <h2>نتائجي</h2>
    <table class="table">
      <thead><tr><th>المادة</th><th>الاختبار</th><th>النوع</th><th>العلامة</th><th>التاريخ</th></tr></thead>
      <tbody>
        @foreach($subs as $s)
          <tr>
            <td>{{ $s->assessment->subject->name }}</td>
            <td>{{ $s->assessment->title }}</td>
            <td>{{ $s->assessment->kind }}</td>
            <td>{{ $s->score }}</td>
            <td>{{ $s->created_at }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</x-layouts.app>
