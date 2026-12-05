<div class="souly-card p-2 mini-widget-card" id="mini-widget-{{ $engineCode }}" data-engine-code="{{ $engineCode }}">
    <div class="d-flex justify-content-between align-items-center mb-1">
        <strong class="small text-truncate">{{ $engineCode }}: {{ $engineName }}</strong>
        <div class="form-check form-switch m-0">
            <input class="form-check-input js-engine-toggle" type="checkbox" data-code="{{ $engineCode }}" checked>
        </div>
    </div>
    <div class="d-flex align-items-center justify-content-between gap-2 small">
        <span>
            <span class="status-dot bg-success me-1"></span>
            <span class="status-text fw-semibold">ONLINE</span>
        </span>
        <span class="binding-badge">
            @if(($binding ?? '') === 'APK Bound')
                <span class="badge bg-success">APK Bound</span>
            @elseif(($binding ?? '') === 'Termux Bound')
                <span class="badge bg-warning text-dark">Termux Bound</span>
            @else
                <span class="badge bg-info text-dark">Cloud Only</span>
            @endif
        </span>
    </div>
    <div class="d-flex align-items-center justify-content-between mt-2 small text-secondary">
        <span><span class="last-pulse">الآن</span> · <span class="ping-value">18ms</span></span>
        <button type="button" class="btn btn-outline-info btn-sm py-0 px-2 js-engine-ping" data-code="{{ $engineCode }}" style="min-height:30px;">
            <i class="bi bi-arrow-clockwise"></i> Ping
        </button>
    </div>
</div>
