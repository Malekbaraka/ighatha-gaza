
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>إغاثة غزة</title>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <style>
    body{background:#f6f8f9;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Noto Sans Arabic",Arial}
    .container{max-width:960px;margin:20px auto;padding:16px}
    .card{background:#fff;border-radius:16px;box-shadow:0 8px 24px rgba(0,0,0,.06);padding:24px}
    .btn{background:#000;color:#fff;border-radius:12px;padding:10px 16px;border:none;cursor:pointer}
    .btn-outline{background:#fff;color:#000;border:1px solid #ddd;border-radius:12px;padding:10px 16px;cursor:pointer}
    .row{display:grid;grid-template-columns:1fr 1fr;gap:16px}
    .row-1{display:grid;grid-template-columns:1fr;gap:16px}
    input,select{width:100%;padding:10px 12px;border:1px solid #ddd;border-radius:12px}
    label{display:block;margin-bottom:6px;font-size:.9rem}
    .error{color:#c1121f;font-size:.85rem;margin-top:4px}
    .ball{width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:bold}
    .ball.on{background:#000;color:#fff}.ball.off{background:#e5e7eb;color:#6b7280}
    .line{height:2px;background:#e5e7eb;flex:1}.line.on{background:#000}
  </style>
</head>
<body>
  <div class="container">
    <div class="card" x-data="flow()">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
        <div style="display:flex;gap:10px;align-items:center">
          <div style="width:44px;height:44px;border-radius:14px;background:#0f766e;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:bold">إغ</div>
          <div>
            <div style="font-weight:600">إغاثة غزة</div>
            <div style="color:#6b7280;font-size:.9rem">بوابة التسجيل للمستفيدين</div>
          </div>
        </div>
      </div>

      <div class="step" style="display:flex;align-items:center;gap:8px;margin-bottom:16px">
        <template x-for="(s,idx) in steps" :key="idx">
          <div style="display:flex;align-items:center;gap:8px;flex:1">
            <div class="ball" :class="idx<=step?'on':'off'"><span x-text="idx+1"></span></div>
            <template x-if="idx<steps.length-1"><div class="line" :class="idx<step?'on':''"></div></template>
          </div>
        </template>
      </div>

      <section x-show="step===0" x-cloak>
        <h1 style="font-size:1.6rem;font-weight:700">مرحباً بك</h1>
        <p style="color:#374151;margin:10px 0 18px">هذه نسخة تجريبية تُحاكي تدفّق التسجيل والموافقة للمستفيدين في غزة.</p>
        <button class="btn" @click="step=1">ابدأ</button>
      </section>

      <section x-show="step===1" x-cloak>
        <h2 style="font-size:1.2rem;font-weight:600;margin-bottom:8px">الموافقة على جمع ومعالجة البيانات</h2>
        <p style="line-height:1.8;color:#374151">باستمرارك فأنت توافق/ين على جمع بياناتك لغرض التحقق من الاستحقاق وتقديم الخدمات.</p>
        <label style="display:flex;gap:10px;align-items:flex-start;margin-top:10px">
          <input type="checkbox" x-model="consent">
          <span>أوافق على جمع ومعالجة بياناتي</span>
        </label>
        <div class="error" x-show="errors.consent" x-text="errors.consent"></div>
        <div style="display:flex;gap:8px;margin-top:14px">
          <button class="btn-outline" @click="step=0">رجوع</button>
          <button class="btn" @click="submitConsent()">التالي</button>
        </div>
      </section>

      <section x-show="step===2" x-cloak>
        <h2 style="font-size:1.2rem;font-weight:600;margin-bottom:8px">بيانات التسجيل الأساسية</h2>
        <div class="row">
          <div class="row-1"><label>الاسم الكامل</label><input x-model="form.full_name"><div class="error" x-show="errors.full_name" x-text="errors.full_name"></div></div>
          <div class="row-1"><label>رقم الهوية (اختياري)</label><input x-model="form.national_id"></div>
          <div class="row-1"><label>المحافظة</label>
            <select x-model="form.governorate"><option value="">—</option><template x-for="g in govs"><option x-text="g"></option></template></select>
            <div class="error" x-show="errors.governorate" x-text="errors.governorate"></div>
          </div>
          <div class="row-1"><label>المنطقة/الحي</label><input x-model="form.area"><div class="error" x-show="errors.area" x-text="errors.area"></div></div>
          <div class="row-1"><label>حجم الأسرة</label><input type="number" min="1" x-model.number="form.household_size"><div class="error" x-show="errors.household_size" x-text="errors.household_size"></div></div>
          <div class="row-1"><label>حالات الاستضعاف (اختياري)</label>
            <label><input type="checkbox" x-model="form.female_headed"> أسرة تعيلها امرأة</label>
            <label><input type="checkbox" x-model="form.elderly"> كبير سن (60+)</label>
            <label><input type="checkbox" x-model="form.disability"> إعاقة/مزمنة</label>
          </div>
        </div>
        <div style="display:flex;gap:8px;margin-top:12px">
          <button class="btn-outline" @click="step=1">رجوع</button>
          <button class="btn" @click="goReview()">التالي</button>
        </div>
      </section>

      <section x-show="step===3" x-cloak>
        <h2 style="font-size:1.2rem;font-weight:600;margin-bottom:8px">مراجعة البيانات</h2>
        <div style="background:#f3f4f6;border:1px solid #e5e7eb;border-radius:12px;padding:12px">
          <div class="row">
            <div><div style="color:#6b7280;font-size:.8rem">الاسم الكامل</div><div style="font-weight:600" x-text="form.full_name||'—'"></div></div>
            <div><div style="color:#6b7280;font-size:.8rem">رقم الهوية</div><div style="font-weight:600" x-text="form.national_id||'—'"></div></div>
            <div><div style="color:#6b7280;font-size:.8rem">الهاتف</div><div style="font-weight:600" x-text="form.phone||'—'"></div></div>
            <div><div style="color:#6b7280;font-size:.8rem">المحافظة</div><div style="font-weight:600" x-text="form.governorate||'—'"></div></div>
            <div><div style="color:#6b7280;font-size:.8rem">المنطقة</div><div style="font-weight:600" x-text="form.area||'—'"></div></div>
            <div><div style="color:#6b7280;font-size:.8rem">حجم الأسرة</div><div style="font-weight:600" x-text="form.household_size||'—'"></div></div>
          </div>
        </div>
        <div style="display:flex;gap:8px;margin-top:12px">
          <button class="btn-outline" @click="step=2">تعديل</button>
          <button class="btn" :disabled="submitting" @click="submitAll()" x-text="submitting?'جاري الإرسال...':'تقديم الطلب'"></button>
        </div>
      </section>

      <section x-show="step===4" x-cloak style="text-align:center">
        <h2 style="font-size:1.4rem;font-weight:700">تم تقديم الطلب بنجاح</h2>
        <p style="color:#374151">شكراً لك. تم استلام طلبك التجريبي.</p>
        <button class="btn-outline" @click="reset()">⟲</button>
      </section>

      <p style="text-align:center;color:#6b7280;font-size:.8rem;margin-top:12px">نسخة تجريبية – ليست نظامًا رسميًا</p>
    </div>
  </div>

<script>
function flow(){
  const base = location.origin + '/api';
  return {
    step:0, steps:['intro','consent','form','review','done'],
    consent:false, errors:{},
    govs:['غزة','شمال غزة','دير البلح','خانيونس','رفح'],
    form:{ full_name:'', national_id:'', phone:'', governorate:'', area:'', household_size:'', female_headed:false, elderly:false, disability:false },
    submitting:false,
    async submitConsent(){ this.errors={}; if(!this.consent){ this.errors.consent='يجب الموافقة للمتابعة'; return;} await fetch(base + '/consent',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({accepted:true})}); this.step=2; },
    goReview(){ this.errors={}; if(!this.form.full_name) this.errors.full_name='حقل مطلوب'; if(!this.form.governorate) this.errors.governorate='حقل مطلوب'; if(!this.form.area) this.errors.area='حقل مطلوب'; if(!this.form.household_size || this.form.household_size<=0) this.errors.household_size='حقل مطلوب'; if(Object.keys(this.errors).length===0) this.step=3; },
    async submitAll(){ this.submitting=true; const res=await fetch(base + '/register',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(this.form)}); this.submitting=false; if(res.ok){ this.step=4; } else { alert('تحقق من الحقول'); } },
    reset(){ this.consent=false; this.form={ full_name:'', national_id:'', phone:'', governorate:'', area:'', household_size:'', female_headed:false, elderly:false, disability:false }; this.step=0; }
  }
}
</script>
</body>
</html>
