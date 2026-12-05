$(function () {
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // Dark/Light Mode persisted in localStorage
    const savedTheme = localStorage.getItem('souly_theme') || 'dark';
    $('html').attr('data-theme', savedTheme);
    $('#btn-toggle-theme').on('click', function () {
        const next = $('html').attr('data-theme') === 'dark' ? 'light' : 'dark';
        $('html').attr('data-theme', next);
        localStorage.setItem('souly_theme', next);
    });

    window.soulyToast = function (msg, type) {
        const cls = type === 'danger' ? 'text-bg-danger' : (type === 'warning' ? 'text-bg-warning' : 'text-bg-success');
        const id = 'toast-' + Date.now();
        $('#soulyToastContainer').append(
            '<div id="' + id + '" class="toast align-items-center ' + cls + ' border-0 mb-2" role="alert">' +
            '<div class="d-flex"><div class="toast-body">' + msg + '</div>' +
            '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div></div>'
        );
        new bootstrap.Toast(document.getElementById(id), { delay: 3500 }).show();
    };

    window.pollEngineStatus = function (engineCode) {
        $.ajax({
            url: (window.SOULY_BASE || '') + '/api/v1/engine/status/' + engineCode,
            method: 'GET',
            dataType: 'json',
            success: function (r) {
                const w = $('#mini-widget-' + engineCode);
                w.find('.status-dot').removeClass('bg-success bg-warning bg-danger bg-secondary').addClass(r.status_color_class);
                w.find('.status-text').text(r.status_label);
                w.find('.ping-value').text(r.latency_ms + 'ms');
                w.find('.last-pulse').text(r.last_pulse_human);
                w.find('.binding-badge').html(r.binding_badge_html);
            }
        });
    };

    window.pollHealthMatrix = function () {
        if (document.visibilityState !== 'visible') return; // Smart Tab-Aware Polling (DOC 02)
        $.getJSON((window.SOULY_BASE || '') + '/api/v1/health/matrix', function (res) {
            if (res.device) {
                $('#top-batt').text((res.device.battery_pct ?? '--') + '%');
                $('#top-ram').text((res.device.ram_free_mb ?? '--') + 'MB');
            }
            $('#top-hitl-count').text(res.pending_hitl ?? 0);
        });
    };

    $(document).on('click', '.js-engine-ping', function () {
        const code = $(this).data('code');
        $.post((window.SOULY_BASE || '') + '/api/v1/engines/' + code.toLowerCase() + '/ping', {}, function (res) {
            window.pollEngineStatus(code);
            window.soulyToast('تم اختبار ' + code + ' بنجاح (' + (res.latency_ms || 15) + 'ms)', 'success');
        }).fail(function () {
            window.soulyToast('تعذر الاتصال بالمحرك ' + code, 'danger');
        });
    });

    $(document).on('change', '.js-engine-toggle', function () {
        const code = $(this).data('code');
        const enabled = $(this).is(':checked');
        $.post((window.SOULY_BASE || '') + '/api/v1/engine/toggle', { code: code, enabled: enabled ? 1 : 0 }, function () {
            window.pollEngineStatus(code);
            window.soulyToast((enabled ? 'تم تفعيل ' : 'تم إيقاف ') + code, 'info');
        });
    });

    $(document).on('click', '.js-hitl-decide', function () {
        const uuid = $(this).data('uuid');
        const decision = $(this).data('decision');
        $.post((window.SOULY_BASE || '') + '/api/v1/hitl/' + uuid + '/decide', { decision: decision }, function () {
            window.soulyToast('تم تسجيل القرار: ' + decision, 'success');
            window.pollHealthMatrix();
        });
    });

    // Generic AJAX Form Submission
    $(document).on('submit', '.js-souly-ajax-form', function (e) {
        e.preventDefault();
        const form = $(this);
        $.ajax({
            url: form.attr('action'),
            method: form.attr('method') || 'POST',
            data: form.serialize(),
            success: function () {
                window.soulyToast('تم الحفظ والتنفيذ بنجاح', 'success');
                form[0].reset();
            },
            error: function (xhr) {
                window.soulyToast('خطأ في التنفيذ: ' + (xhr.responseJSON?.message || xhr.statusText), 'danger');
            }
        });
    });

    pollHealthMatrix();
    setInterval(pollHealthMatrix, 10000);
});
