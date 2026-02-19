
@if(session('ok'))<div class="alert">{{ session('ok') }}</div>@endif
@if(session('error'))<div class="alert" style="border-color:var(--bad)">{{ session('error') }}</div>@endif
