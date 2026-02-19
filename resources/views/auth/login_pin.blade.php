
<x-layouts.app :title="'دخول بالهوية + PIN'">
  <x-flash/>
  <div class="card">
    <h2>دخول الطالب/الإدمن</h2>
    <form method="post" action="/login-pin" class="grid cols-3">@csrf
      <div><label>رقم الهوية</label><input name="id_number" required></div>
      <div><label>PIN (4 أرقام)</label><input name="pin" minlength="4" maxlength="4" required></div>
      <div style="align-self:end"><button class="btn">دخول</button></div>
    </form>
    <div style="margin-top:8px"><a class="btn ghost" href="/register">تسجيل طالب جديد</a></div>
  </div>
</x-layouts.app>
