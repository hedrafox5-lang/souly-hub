@extends('layouts.master')
@section('title', 'M12: غرفة القيادة والمصنع الذاتي')
@section('content')
<div class="row g-3">
    <div class="col-12 col-xl-8">
        <div class="souly-card p-3 mb-3">
            <h5 class="text-info mb-3"><i class="bi bi-grid-3x3-gap-fill"></i> مصفوفة الصحة الحية (14 محركاً + 12 وحدة)</h5>
            <div class="row g-2">
                @foreach($allModules as $mod)
                    <div class="col-6 col-md-4">
                        <div class="border border-secondary rounded p-2 small d-flex justify-content-between align-items-center">
                            <span class="text-truncate"><strong>{{ $mod->code }}</strong> {{ $mod->name }}</span>
                            <span class="status-dot {{ $mod->status === 'online' ? 'bg-success' : 'bg-warning' }}"></span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-4">
        <div class="souly-card p-3 mb-3">
            <h5 class="text-warning mb-3"><i class="bi bi-shield-exclamation"></i> الموافقات البشرية المعلقة (HITL)</h5>
            @forelse($pendingHitl as $h)
                <div class="border border-warning rounded p-2 mb-2">
                    <div class="fw-semibold small">{{ $h->title }}</div>
                    <div class="d-flex gap-2 mt-2">
                        <button class="btn btn-success btn-sm flex-fill js-hitl-decide" data-uuid="{{ $h->uuid }}" data-decision="approved">موافقة</button>
                        <button class="btn btn-danger btn-sm flex-fill js-hitl-decide" data-uuid="{{ $h->uuid }}" data-decision="rejected">رفض</button>
                    </div>
                </div>
            @empty
                <p class="text-secondary small mb-0">لا توجد موافقات بشرية معلقة حالياً.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
