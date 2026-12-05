@extends('layouts.master')
@section('title', 'M01: الكول سنتر والرد الآلي الذكي (IVR)')
@section('content')
<h4 class="text-info mb-3">M01: وحدة الكول سنتر والرد الآلي الذكي (IVR — Speakerphone & AI)</h4>
<ul class="nav nav-pills mb-3 gap-1" id="ivrTabs" role="tablist">
    <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-live">1. المتصلون الحاليون</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-tree">2. منشئ شجرة IVR</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-depts">3. الأقسام وساعات العمل</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-audio">4. مكتبة الصوتيات وTTS</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-recs">5. التسجيلات والتحليل الذكي</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-kpis">6. المؤشرات والفائتة</button></li>
</ul>
<div class="tab-content">
    <div class="tab-pane fade show active souly-card p-3" id="tab-live">
        <h6>المراقب الحي للمكالمات (تحديث تلقائي كل 2 ثانية)</h6>
        <form class="js-souly-ajax-form row g-2 mt-2" method="POST" action="{{ url('/api/v1/mobile/calls/incoming') }}">
            <div class="col-12 col-md-6"><input type="text" name="callerNumber" class="form-control bg-dark text-light border-secondary" placeholder="اختبار رقم متصل (مثال: +201277876006)" required></div>
            <div class="col-12 col-md-6"><button type="submit" class="btn btn-success w-100">محاكاة مكالمة واردة حية (IVR Routing)</button></div>
        </form>
    </div>
    <div class="tab-pane fade souly-card p-3" id="tab-tree">
        <h6>أشجار الرد الآلي النشطة ({{ count($records) }})</h6>
        @foreach($records as $tree)
            <div class="border border-secondary rounded p-2 mb-2">
                <strong>{{ $tree->name }}</strong>
                <span class="badge bg-success ms-2">{{ $tree->status }}</span>
                <span class="badge bg-info text-dark">VIP Bypass: {{ $tree->vip_bypass_enabled ? 'ON' : 'OFF' }}</span>
            </div>
        @endforeach
    </div>
    <div class="tab-pane fade souly-card p-3" id="tab-depts"><p class="mb-0">إدارة الأقسام التشغيلية (المبيعات، الدعم الفني، الحسابات) وربطها بوكلاء Gemini وأرقام التحويل.</p></div>
    <div class="tab-pane fade souly-card p-3" id="tab-audio"><p class="mb-0">مكتبة ملفات MP3/WAV ومولّد النصوص العربية والإنجليزية عبر محرك TTS.</p></div>
    <div class="tab-pane fade souly-card p-3" id="tab-recs"><p class="mb-0">أرشيف التسجيلات الصوتية M4A/AAC مع التفريغ النصي (Transcript) وتحليل المشاعر واستخراج المهام.</p></div>
    <div class="tab-pane fade souly-card p-3" id="tab-kpis"><p class="mb-0">مؤشرات الأداء اللحظية واسترداد المكالمات الفائتة تلقائياً عبر WhatsApp.</p></div>
</div>
@endsection
