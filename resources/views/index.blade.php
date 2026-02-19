?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config('site.name_ar') }}</title>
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
    .step{display:flex;align-items:center;gap:8px;margin-bottom:16px}
    .ball{width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:bold}
    .ball.on{background:#000;color:#fff}.ball.off{background:#e5e7eb;color:#6b7280}
    .line{height:2px;background:#e5e7eb;flex:1}
    .line.on{background:#000}
  </style>
</head>
<body>
  <div class="container">
    <div class="card" x-data="flow()">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
        <div style="display:flex;gap:10px;align-items:center">
          <div style="width:44px;height:44px;border-radius:14px;background:#0f766e;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:bold">إغ</div>
          <div>
            <div style="font-weight:600">{{ config('site.name_ar') }}</div>
            <div style="color:#6b7280;font-size:.9rem">بوابة التسجيل للمستفيدين</div>
          </div>
        </div>
        <button class="btn-outline" @click="toggleLang()" x-text="lang==='ar'?'English':'العربية'"></button>
      </div>

      <div class="step">
        <template x-for="(s,idx) in steps" :key="idx">
          <div style="display:flex;align-items:center;gap:8px;flex:1">
            <div class="ball" :class="idx<=step?'on':'off'"><span x-text="idx+1"></span></div>
            <template x-if="idx<steps.length-1"><div class="line" :class="idx<step?'on':''"></div></template>
          </div>
        </template>
      </div>

      <div>
        <!-- Intro -->
        <section x-show="step===0" x-cloak>
          <h1 style="font-size:1.6rem;font-weight:700" x-text="t('introTitle')"></h1>
          <p style="color:#374151;margin:10px 0 18px" x-text="t('introBody')"></p>
          <button class="btn" @click="step=1" x-text="t('start')"></button>
        </section>

        <!-- Consent -->
        <section x-show="step===1" x-cloak>
          <h2 style="font-size:1.2rem;font-weight:600;margin-bottom:8px" x-text="t('consentTitle')"></h2>
          <p style="line-height:1.8;color:#374151" x-text="t('consentBody')"></p>
          <label style="display:flex;gap:10px;align-items:flex-start;margin-top:10px">
            <input type="checkbox" x-model="consent">
            <span x-text="t('acceptConsent')"></span>
          </label>
          <div class="error" x-show="errors.consent" x-text="errors.consent"></div>
          <div style="display:flex;gap:8px;margin-top:14px">
            <button class="btn-outline" @click="step=0" x-text="t('back')"></button>
            <button class="btn" @click="submitConsent()" x-text="t('next')"></button>
          </div>
        </section>

        <!-- Form -->
        <section x-show="step===2" x-cloak>
          <h2 style="font-size:1.2rem;font-weight:600;margin-bottom:8px" x-text="t('formTitle')"></h2>
          <div class="row">
            <div class="row-1">
              <label x-text="t('fullName')"></label>
              <input type="text" x-model="form.full_name">
              <div class="error" x-show="errors.full_name" x-text="errors.full_name"></div>
            </div>
            <div class="row-1">
              <label x-text="t('nationalId')"></label>
              <input type="text" x-model="form.national_id">
            </div>
            <div class="row-1">
              <label x-text="t('governorate')"></label>
              <select x-model="form.governorate">
                <option value="">—</option>
                <template x-for="g in govs"><option x-text="g"></option></template>
              </select>
              <div class="error" x-show="errors.governorate" x-text="errors.governorate"></div>
            </div>
            <div class="row-1">
              <label x-text="t('area')"></label>
              <input type="text" x-model="form.area">
              <div class="error" x-show="errors.area" x-text="errors.area"></div>
            </div>
            <div class="row-1">
              <label x-text="t('householdSize')"></label>
              <input type="number" min="1" x-model.number="form.household_size">
              <div class="error" x-show="errors.household_size" x-text="errors.household_size"></div>
            </div>
            <div class="row-1">
              <label x-text="t('vulnerabilities')"></label>
              <div style="display:flex;gap:12px;flex-wrap:wrap">
                <label><input type="checkbox" x-model="form.female_headed"> <span x-text="t('vFemaleHeaded')"></span></label>
                <label><input type="checkbox" x-model="form.elderly"> <span x-text="t('vElderly')"></span></label>
                <label><input type="checkbox" x-model="form.disability"> <span x-text="t('vDisability')"></span></label>
              </div>
            </div>
          </div>
          <div style="display:flex;gap:8px;margin-top:12px">
            <button class="btn-outline" @click="step=1" x-text="t('back')"></button>
            <button class="btn" @click="goReview()" x-text="t('next')"></button>
          </div>
        </section>

        <!-- Review -->
        <section x-show="step===3" x-cloak>
          <h2 style="font-size:1.2rem;font-weight:600;margin-bottom:8px" x-text="t('reviewTitle')"></h2>
          <div style="background:#f3f4f6;border:1px solid #e5e7eb;border-radius:12px;padding:12px">
            <div class="row">
              <div><div style="color:#6b7280;font-size:.8rem" x-text="t('fullName')"></div><div style="font-weight:600" x-text="form.full_name||'—'"></div></div>
              <div><div style="color:#6b7280;font-size:.8rem" x-text="t('nationalId')"></div><div style="font-weight:600" x-text="form.national_id||'—'"></div></div>
              <div><div style="color:#6b7280;font-size:.8rem">الهاتف</div><div style="font-weight:600" x-text="form.phone||'—'"></div></div>
              <div><div style="color:#6b7280;font-size:.8rem" x-text="t('governorate')"></div><div style="font-weight:600" x-text="form.governorate||'—'"></div></div>
              <div><div style="color:#6b7280;font-size:.8rem" x-text="t('area')"></div><div style="font-weight:600" x-text="form.area||'—'"></div></div>
              <div><div style="color:#6b7280;font-size:.8rem" x-text="t('householdSize')"></div><div style="font-weight:600" x-text="form.household_size||'—'"></div></div>
              <div class="row-1"><div style="color:#6b7280;font-size:.8rem" x-text="t('vulnerabilities')"></div><div style="font-weight:600" x-text="vulnsText()||'—'"></div></div>
            </div>
          </div>
          <div style="display:flex;gap:8px;margin-top:12px">
            <button class="btn-outline" @click="step=2" x-text="t('edit')"></button>
            <button class="btn" :disabled="submitting" @click="submitAll()" x-text="submitting?t('submitting'):t('submit')"></button>
          </div>
        </section>

        <!-- Success -->
        <section x-show="step===4" x-cloak style="text-align:center">
          <h2 style="font-size:1.4rem;font-weight:700" x-text="t('successTitle')"></h2>
          <p style="color:#374151" x-text="t('successBody')"></p>
          <button class="btn-outline" @click="reset()">⟲</button>
        </section>
      </div>

      <p style="text-align:center;color:#6b7280;font-size:.8rem;margin-top:12px">نسخة تجريبية – ليست نظامًا رسميًا</p>
    </div>
  </div>

<script>
function flow(){
  return {
    lang:'ar',
    dict:{
      ar:{ introTitle:'مرحباً بك', introBody:'هذه نسخة تجريبية تُحاكي تدفّق التسجيل والموافقة للمستفيدين في غزة.',
           start:'ابدأ', consentTitle:'الموافقة على جمع ومعالجة البيانات',
           consentBody:'باستمرارك فأنت توافق/ين على جمع بياناتك لغرض التحقق من الاستحقاق وتقديم الخدمات.',
           acceptConsent:'أوافق على جمع ومعالجة بياناتي', mustAccept:'يجب الموافقة للمتابعة',
           formTitle:'بيانات التسجيل الأساسية', fullName:'الاسم الكامل', nationalId:'رقم الهوية (اختياري)',
           governorate:'المحافظة', area:'المنطقة/الحي', householdSize:'حجم الأسرة',
           vulnerabilities:'حالات الاستضعاف (اختياري)', vFemaleHeaded:'أسرة تعيلها امرأة',
           vElderly:'كبير سن (60+)', vDisability:'إعاقة/مزمنة', back:'رجوع', next:'التالي',
           reviewTitle:'مراجعة البيانات', edit:'تعديل', submit:'تقديم الطلب', submitting:'جاري الإرسال...',
           successTitle:'تم تقديم الطلب بنجاح', successBody:'شكراً لك. تم استلام طلبك التجريبي.' },
      en:{ introTitle:'Welcome', introBody:'Demo flow for beneficiaries in Gaza.',
           start:'Get Started', consentTitle:'Consent to data processing',
           consentBody:'By continuing you agree to data processing for eligibility & service delivery.',
           acceptConsent:'I agree', mustAccept:'You must accept to continue',
           formTitle:'Basic Registration', fullName:'Full Name', nationalId:'National ID (optional)',
           governorate:'Governorate', area:'Area', householdSize:'Household Size',
           vulnerabilities:'Vulnerabilities (optional)', vFemaleHeaded:'Female-headed household',
           vElderly:'Elderly (60+)', vDisability:'Disability/chronic', back:'Back', next:'Next',
           reviewTitle:'Review', edit:'Edit', submit:'Submit', submitting:'Submitting...',
           successTitle:'Submitted', successBody:'Thank you. Your demo request was received.' }
    },
    t(k){ return this.dict[this.lang][k]; },
    toggleLang(){ this.lang=this.lang==='ar'?'en':'ar'; document.documentElement.dir=this.lang==='ar'?'rtl':'ltr'; },
    step:0, steps:['intro','consent','form','review','done'],
    consent:false, errors:{},
    govs:['غزة','شمال غزة','دير البلح','خانيونس','رفح'],
    form:{ full_name:'', national_id:'', phone:'', governorate:'', area:'', household_size:'', female_headed:false, elderly:false, disability:false },
    submitting:false,
    vulnsText(){ const t=this.t.bind(this); const a=[]; if(this.form.female_headed)a.push(t('vFemaleHeaded')); if(this.form.elderly)a.push(t('vElderly')); if(this.form.disability)a.push(t('vDisability')); return a.join('، '); },
    async submitConsent(){
      this.errors={};
      if(!this.consent){ this.errors.consent=this.t('mustAccept'); return; }
      await fetch('/api/consent',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({accepted:true})});
      this.step=2;
    },
    goReview(){
      this.errors={};
      if(!this.form.full_name) this.errors.full_name = this.lang==='ar' ? 'حقل مطلوب' : 'Required';
      if(!this.form.governorate) this.errors.governorate = this.lang==='ar' ? 'حقل مطلوب' : 'Required';
      if(!this.form.area) this.errors.area = this.lang==='ar' ? 'حقل مطلوب' : 'Required';
      if(!this.form.household_size || this.form.household_size<=0) this.errors.household_size = this.lang==='ar' ? 'حقل مطلوب' : 'Required';
      if(Object.keys(this.errors).length===0) this.step=3;
    },
    async submitAll(){
      this.submitting=true;
      const res = await fetch('/api/register',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(this.form)});
      this.submitting=false;
      if(res.ok){ this.step=4; } else { alert('تحقق من الحقول'); }
    },
    reset(){
      this.consent=false; this.form={ full_name:'', national_id:'', phone:'', governorate:'', area:'', household_size:'', female_headed:false, elderly:false, disability:false };
      this.step=0;
    }
  }
}
</script>
</body>
</html>
