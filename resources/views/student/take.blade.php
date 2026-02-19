
<x-layouts.app :title="'بدء اختبار'">
  <x-flash/>
  <div class="card">
    <h2>{{ $ass->title }}</h2>
    <div class="pill">الأسئلة: {{ $ass->num_questions }} × {{ $ass->per_question }} = {{ $ass->total }}</div>
  </div>
  <form method="post" action="/assessment/{{ $ass->id }}/submit">@csrf
    @foreach($ass->questions as $q)
      <div class="card">
        <strong>س{{ $loop->iteration }}.</strong> {!! nl2br(e($q->body)) !!}
        @if($q->type==='mcq' && is_array($q->options))
          @foreach($q->options as $opt)
            <div><label><input type="radio" name="a[{{ $q->id }}]" value="{{ $opt }}"> {{ $opt }}</label></div>
          @endforeach
        @elseif($q->type==='tf')
          <div><label><input type="radio" name="a[{{ $q->id }}]" value="true"> صح</label></div>
          <div><label><input type="radio" name="a[{{ $q->id }}]" value="false"> خطأ</label></div>
        @else
          <textarea name="a[{{ $q->id }}]" placeholder="إجابتك"></textarea>
        @endif
      </div>
    @endforeach
    <button class="btn">إرسال</button>
  </form>
</x-layouts.app>
