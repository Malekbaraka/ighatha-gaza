
<x-layouts.app :title="'طلاب المرحلة'">
  <x-flash/>
  <div class="card">
    <h2>طلاب: {{ $grade->name }}</h2>
    <table class="table">
      <thead><tr><th>الهوية</th><th>الاسم</th><th>الفرع</th></tr></thead>
      <tbody>
      @foreach($students as $st)
        <tr><td>{{ $st->id_number }}</td><td>{{ $st->full_name }}</td><td>{{ $st->stream }}</td></tr>
      @endforeach
      </tbody>
    </table>
    {{ $students->links() }}
  </div>
</x-layouts.app>
