
<x-layouts.app :title="'المادة'">
  <x-flash/>
  <div class="card">
    <h2>{{ $subject->name }}</h2>
    <div class="pill">الصف: {{ $subject->grade->name }} • الفصل: {{ $subject->semester==='first'?'الأول':'الثاني' }} @if($subject->stream) • الفرع: {{ $subject->stream }} @endif</div>
  </div>

  <div class="grid cols-2">
    <div class="card">
      <h3>الوحدات</h3>
      @foreach($subject->units as $u)
        <div class="card" style="margin-bottom:8px;">
          <h4>{{ $u->title }}</h4>
          @foreach($u->lessons as $l)
            <div class="card" style="margin:6px 0;">
              <strong>{{ $l->title }}</strong>
              @if($l->body)<div class="text-muted">{{ $l->body }}</div>@endif
              @foreach($l->resources as $r)
                <div>
                  <span class="badge">{{ $r->type }}</span>
                  @if($r->is_external)
                    <a href="{{ $r->path }}" target="_blank">{{ $r->title }}</a>
                  @else
                    <a href="{{ asset('storage/'.$r->path) }}" target="_blank">{{ $r->title }}</a>
                  @endif
                </div>
              @endforeach
            </div>
          @endforeach
        </div>
      @endforeach
    </div>

    <div class="card">
      <h3>الاختبارات</h3>
      @if($subject->assessments->isEmpty())
        <div class="alert">لا توجد اختبارات بعد.</div>
      @else
        <ul>
          @foreach($subject->assessments as $a)
            <li style="margin-top:6px;">
              <span class="badge">{{ $a->kind }}</span>
              <strong>{{ $a->title }}</strong>
              <a class="btn" href="/assessment/{{ $a->id }}/take">بدء</a>
            </li>
          @endforeach
        </ul>
      @endif
    </div>
  </div>
</x-layouts.app>
