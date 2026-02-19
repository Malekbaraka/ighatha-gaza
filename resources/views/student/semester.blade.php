
<x-layouts.app :title="'مواد الفصل'">
  <x-flash/>
  @include('components.subject_icon_map')
  <div class="card">
    <h2>مواد الفصل: {{ $semester === 'first' ? 'الأول' : 'الثاني' }}</h2>
    @if($subjects->isEmpty())
      <div class="alert">لا توجد مواد بعد.</div>
    @else
      <div class="grid cols-3" style="margin-top:12px;">
        @foreach($subjects as $s)
          @php $icon = $__icon($s->name); @endphp
          <div class="card" style="position:relative;overflow:hidden;">
            <div style="position:absolute;inset-inline-start:-8px;inset-block-start:-8px;opacity:.12;font-size:80px;pointer-events:none">{{ $icon }}</div>
            <div style="font-weight:800;font-size:18px;margin-bottom:6px;display:flex;align-items:center;gap:10px;">
              <span class="badge" style="font-size:14px;padding:6px 10px;min-width:38px;text-align:center">{{ $icon }}</span>
              <span>{{ $s->name }}</span>
            </div>
            <div class="text-muted">[{{ $s->grade->name }}]</div>
            <div class="pill" style="margin-top:6px;">{{ $s->semester==='first'?'الفصل الأول':'الفصل الثاني' }} @if($s->stream) • فرع: {{ $s->stream }} @endif</div>
            <div style="margin-top:10px;">
              <a class="btn" href="/subject/{{ $s->id }}">فتح المادة</a>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</x-layouts.app>
