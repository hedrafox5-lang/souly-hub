<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Souly Hub') — منظومة سولي</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-main: #0f172a;
            --bg-card: #1e293b;
            --text-main: #f1f5f9;
            --text-muted: #94a3b8;
            --border-color: #334155;
            --accent: #0ea5e9;
        }
        [data-theme="light"] {
            --bg-main: #f8fafc;
            --bg-card: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
        }
        html, body, main { overflow-x: hidden; background: var(--bg-main); color: var(--text-main); font-family: system-ui, -apple-system, sans-serif; }
        .souly-card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; }
        .btn, .form-control, .form-select, .form-check-input { min-height: 44px; }
        .form-check-input { min-height: 22px; width: 44px; cursor: pointer; }
        .status-dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }
        .status-dot.bg-success { animation: pulse-green 1.8s infinite; }
        @keyframes pulse-green { 0%, 100% { box-shadow: 0 0 0 0 rgba(16,185,129,.7); } 50% { box-shadow: 0 0 0 6px rgba(16,185,129,0); } }
        .mini-widgets-scroll { display: flex; gap: 10px; overflow-x: auto; padding-bottom: 6px; }
        .mini-widget-card { min-width: 230px; flex: 0 0 auto; }
        .sidebar-link { display: flex; align-items: center; gap: 8px; padding: 10px 12px; border-radius: 8px; color: var(--text-main); text-decoration: none; min-height: 44px; }
        .sidebar-link:hover, .sidebar-link.active { background: rgba(14,165,233,0.18); color: #38bdf8; }
        .topbar { background: var(--bg-card); border-bottom: 1px solid var(--border-color); }
    </style>
</head>
<body>
<header class="topbar sticky-top py-2 px-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
    <div class="d-flex align-items-center gap-2">
        <button class="btn btn-outline-info btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#soulySidebar">
            <i class="bi bi-list fs-5"></i>
        </button>
        <a href="{{ route('home') }}" class="fw-bold text-info text-decoration-none fs-5">Souly Hub</a>
        <span id="oppo-status-pill" class="badge bg-dark border border-success text-success px-2 py-2">
            <i class="bi bi-phone"></i> OPPO A5s: <span id="top-batt">--%</span> | <span id="top-ram">--MB</span>
        </span>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button class="btn btn-outline-warning btn-sm position-relative" id="btn-hitl-modal" data-bs-toggle="modal" data-bs-target="#hitlModal">
            <i class="bi bi-bell-fill"></i> HITL
            <span id="top-hitl-count" class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-danger">0</span>
        </button>
        <button class="btn btn-outline-secondary btn-sm" id="btn-toggle-theme" title="تبديل الوضع الليلي/النهاري">
            <i class="bi bi-moon-stars-fill"></i>
        </button>
    </div>
</header>

<div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="soulySidebar">
    <div class="offcanvas-header border-bottom border-secondary">
        <h5 class="offcanvas-title text-info">لوحة قيادة Souly Hub</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-2">
        <div class="small text-secondary px-2 mb-1">غرفة القيادة والوحدات الـ 12</div>
        @foreach(config('souly.modules') as $mCode => $mInfo)
            <a href="{{ url('/modules/' . $mInfo['slug']) }}" class="sidebar-link {{ request()->is('modules/' . $mInfo['slug']) ? 'active' : '' }}">
                <span class="badge bg-info text-dark">{{ $mCode }}</span>
                <span class="small">{{ $mInfo['name'] }}</span>
            </a>
        @endforeach
        <div class="small text-secondary px-2 mt-3 mb-1">المحركات المشتركة الـ 14</div>
        @foreach(config('souly.engines') as $eCode => $eInfo)
            <a href="{{ url('/engines/' . strtolower($eCode)) }}" class="sidebar-link {{ request()->is('engines/' . strtolower($eCode)) ? 'active' : '' }}">
                <span class="badge bg-primary">{{ $eCode }}</span>
                <span class="small">{{ $eInfo['name'] }}</span>
            </a>
        @endforeach
    </div>
</div>

<main class="container-fluid py-3">
    <div class="mini-widgets-scroll mb-3" id="global-mini-widgets-bar">
        @foreach(config('souly.engines') as $eCode => $eInfo)
            @include('components.status-mini-widget', [
                'engineCode' => $eCode,
                'engineName' => $eInfo['name'],
                'binding' => $eInfo['binding'],
            ])
        @endforeach
    </div>

    @yield('content')
</main>

<div class="toast-container position-fixed bottom-0 start-0 p-3" id="soulyToastContainer"></div>

<div class="modal fade" id="hitlModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content souly-card">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-warning">مركز الموافقات البشرية (HITL)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="hitlModalBody">جاري تحميل الطلبات المعلقة...</div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>window.SOULY_BASE = "{{ rtrim(url('/'), '/') }}";</script>
<script src="{{ url('js/souly-hub.js') }}"></script>
@stack('scripts')
</body>
</html>
