@extends('layouts.master')
@section('title', 'M03: المهام والأهداف ومقاييس النجاح (G01–G10)')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="text-info mb-0">M03: المهام والأهداف ومقاييس النجاح (G01–G10)</h4>
        <small class="text-secondary">REST API: <code>/api/v1/modules/tasks</code></small>
    </div>
    <span class="badge bg-success px-3 py-2">إجمالي السجلات: { $summary['total_records'] ?? 0 }</span>
</div>
<div class="souly-card p-3">
    <div class="table-responsive">
        <table class="table table-dark table-sm align-middle mb-0">
            <thead><tr><th>#</th><th>البيانات</th><th>آخر تحديث</th></tr></thead>
            <tbody>
            @forelse($records as $rec)
                <tr>
                    <td>{ $rec->id }</td>
                    <td class="small">{ \Illuminate\Support\Str::limit(json_encode($rec->toArray(), JSON_UNESCAPED_UNICODE), 120) }</td>
                    <td class="small text-secondary">{ optional($rec->updated_at)->diffForHumans() }</td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center text-secondary py-3">جاهز للعمل — أضف أول سجل عبر API أو النموذج.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
