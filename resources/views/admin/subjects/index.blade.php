
<x-layouts.app :title="'المواد'">
  <x-flash/>
  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center">
      <h2>المواد</h2>
      <a class="btn" href="/admin/subjects/create">+ مادة جديدة</a>
    </div>
    <table class="table" style="margin-top:10px">
      <thead><tr><th>الصف</th><th>الاسم</th><th>الفصل</th><th>الفرع</th><th></th></tr></thead>
      <tbody>
        @foreach($subjects as $s)
          <tr>
            <td>{{ $s->grade->name }}</td>
            <td>{{ $s->name }}</td>
            <td>{{ $s->semester==='first'?'الأول':'الثاني' }}</td>
            <td>{{ $s->stream }}</td>
            <td><a class="btn" href="/admin/subjects/{{ $s->id }}/edit">تحرير</a></td>
          </tr>
        @endforeach
      </tbody>
    </table>
    {{ $subjects->links() }}
  </div>
</x-layouts.app>
