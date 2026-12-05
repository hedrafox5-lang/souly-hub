@extends('layouts.master')
@section('title', 'E01: محرك الاتصالات والـ IVR')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h4 class="mb-0 text-info">E01: محرك الاتصالات والـ IVR</h4>
        <small class="text-secondary">بوابة API: <code>/api/v1/engines/e01</code></small>
    </div>
    <button class="btn btn-info btn-sm js-engine-ping" data-code="E01"><i class="bi bi-activity"></i> اختبار حي (Ping)</button>
</div>

<div class="row g-2 mb-3">
    <div class="col-6 col-md-4 col-xl-2"><div class="souly-card p-2 small d-flex align-items-center gap-2"><span class="status-dot bg-success"></span><span>Auto-Answer</span></div></div><div class="col-6 col-md-4 col-xl-2"><div class="souly-card p-2 small d-flex align-items-center gap-2"><span class="status-dot bg-success"></span><span>Audio Recorder</span></div></div><div class="col-6 col-md-4 col-xl-2"><div class="souly-card p-2 small d-flex align-items-center gap-2"><span class="status-dot bg-success"></span><span>DTMF Decoder</span></div></div><div class="col-6 col-md-4 col-xl-2"><div class="souly-card p-2 small d-flex align-items-center gap-2"><span class="status-dot bg-success"></span><span>STT Engine</span></div></div><div class="col-6 col-md-4 col-xl-2"><div class="souly-card p-2 small d-flex align-items-center gap-2"><span class="status-dot bg-success"></span><span>Speakerphone Control</span></div></div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-5">
        <div class="souly-card p-3">
            <h6 class="text-info mb-3">إجراء مباشر على E01</h6>
            <form class="js-souly-ajax-form" method="POST" action="{{ url('/api/v1/engines/e01') }}">
                <div class="mb-2">
                    <label class="form-label small">البيان / المعامل الرئيسي</label>
                    <input type="text" name="name" class="form-control bg-dark text-light border-secondary" placeholder="أدخل البيانات..." required>
                </div>
                <button type="submit" class="btn btn-primary w-100">تنفيذ عبر AJAX</button>
            </form>
        </div>
    </div>
    <div class="col-12 col-lg-7">
        <div class="souly-card p-3">
            <h6 class="text-info mb-3">أحدث السجلات الحية ({ count($records) })</h6>
            <div class="table-responsive">
                <table class="table table-dark table-sm align-middle mb-0">
                    <thead><tr><th>#</th><th>المعرف</th><th>التفاصيل</th><th>الوقت</th></tr></thead>
                    <tbody>
                    @forelse($records as $rec)
                        <tr>
                            <td>{ $rec->id }</td>
                            <td><code>{ $rec->uuid ?? $rec->code ?? $rec->id }</code></td>
                            <td class="small">{ \Illuminate\Support\Str::limit(json_encode($rec->toArray(), JSON_UNESCAPED_UNICODE), 90) }</td>
                            <td class="small text-secondary">{ optional($rec->created_at)->diffForHumans() }</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-secondary py-3">لا توجد سجلات بعد — استخدم النموذج أو الـ API لإضافة بيانات حية.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
