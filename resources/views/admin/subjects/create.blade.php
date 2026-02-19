
<x-layouts.app :title="'إضافة مادة'">
  <x-flash/>
  <div class="card">
    <h2>إضافة مادة</h2>
    <form action="/admin/subjects" method="post" class="grid cols-3">@csrf
      <div>
        <label>الصف</label>
        <select name="grade_id" id="gradeId" onchange="toggleStream()" required>
          @foreach($grades as $g)
            <option value="{{ $g->id }}" data-number="{{ $g->number }}">{{ $g->name }}</option>
          @endforeach
        </select>
      </div>
      <div><label>اسم المادة</label><input name="name" required></div>
      <div>
        <label>الفصل</label>
        <select name="semester">
          <option value="first">الأول</option>
          <option value="second">الثاني</option>
        </select>
      </div>
      <div id="streamBox" style="display:none">
        <label>الفرع (11/12)</label>
        <select name="stream">
          <option value="">— لا شيء —</option>
          <option value="scientific">علمي</option>
          <option value="literary">أدبي</option>
          <option value="sharia">شرعي</option>
          <option value="entrepreneurial">ريادي</option>
          <option value="industrial">صناعي</option>
        </select>
      </div>
      <div><label>كود</label><input name="code"></div>
      <div style="grid-column: span 3;"><button class="btn">حفظ</button></div>
    </form>
  </div>
<script>
function toggleStream(){
  const s=document.getElementById('gradeId');const num=parseInt(s.options[s.selectedIndex].dataset.number);
  document.getElementById('streamBox').style.display=(num===11||num===12)?'block':'none';
}
toggleStream();
</script>
</x-layouts.app>
