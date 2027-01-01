@php
    $activeTheme = auth()->check() ? (auth()->user()->theme ?: 'light') : 'light';
    $userRoleGroup = auth()->check() && auth()->user()->role === 'admin' ? 'admin' : 'user';
@endphp

<script>
    (function () {
        document.documentElement.setAttribute('data-theme', '{{ $activeTheme }}');
        document.documentElement.setAttribute('data-role', '{{ $userRoleGroup }}');
    })();

    function toggleAppTheme(nextTheme) {
        const current = document.documentElement.getAttribute('data-theme') || 'light';
        const target = nextTheme || (current === 'dark' ? 'light' : 'dark');
        document.documentElement.setAttribute('data-theme', target);

        const csrf = '{{ csrf_token() }}';
        fetch('{{ route('profile.theme') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf
            },
            body: JSON.stringify({ theme: target })
        }).then(() => {
            document.querySelectorAll('[data-theme-label]').forEach(el => {
                el.textContent = target === 'dark' ? 'Mode Gelap' : 'Mode Cerah';
            });
            document.querySelectorAll('[data-theme-icon]').forEach(el => {
                el.textContent = target === 'dark' ? '🌙' : '☀️';
            });
            document.querySelectorAll('select[name="theme"], input[name="theme"]').forEach(el => {
                if (el.tagName === 'SELECT') el.value = target;
                if (el.type === 'radio') el.checked = (el.value === target);
            });
        }).catch(() => {});
    }
</script>

<style>
    /* ADMIN LIGHT MODE */
    html[data-role="admin"][data-theme="light"] body {
        background-color: #f5f6f8 !important;
        color: #18202d !important;
    }
    html[data-role="admin"][data-theme="light"] aside {
        background-color: #ffffff !important;
        border-color: #e2e8f0 !important;
        color: #18202d !important;
    }
    html[data-role="admin"][data-theme="light"] .bg-\[\#080B13\] {
        background-color: #f5f6f8 !important;
    }
    html[data-role="admin"][data-theme="light"] .bg-\[\#0D111C\] {
        background-color: #ffffff !important;
    }
    html[data-role="admin"][data-theme="light"] .bg-white\/5,
    html[data-role="admin"][data-theme="light"] .bg-white\/\[0\.02\] {
        background-color: #f8fafc !important;
    }
    html[data-role="admin"][data-theme="light"] .border-white\/10,
    html[data-role="admin"][data-theme="light"] .border-white\/5 {
        border-color: #e2e8f0 !important;
    }
    html[data-role="admin"][data-theme="light"] .text-white:not(.bg-red-600):not(.bg-red-500):not(.bg-blue-600):not(.bg-emerald-600):not(.bg-green-600):not(.btn-keep-white) {
        color: #0f172a !important;
    }
    html[data-role="admin"][data-theme="light"] .text-gray-300,
    html[data-role="admin"][data-theme="light"] .text-gray-400 {
        color: #475569 !important;
    }
    html[data-role="admin"][data-theme="light"] .text-gray-500 {
        color: #64748b !important;
    }
    html[data-role="admin"][data-theme="light"] input:not([type="checkbox"]):not([type="radio"]),
    html[data-role="admin"][data-theme="light"] select,
    html[data-role="admin"][data-theme="light"] textarea {
        background-color: #ffffff !important;
        border-color: #cbd5e1 !important;
        color: #0f172a !important;
    }
    html[data-role="admin"][data-theme="light"] nav a:hover {
        background-color: #f1f5f9 !important;
        color: #0f172a !important;
    }

    /* ATLET & COACH DARK MODE */
    html[data-role="user"][data-theme="dark"],
    html[data-role="user"][data-theme="dark"] body {
        background: #080B13 !important;
        color: #f1f5f9 !important;
    }
    html[data-role="user"][data-theme="dark"] .card,
    html[data-role="user"][data-theme="dark"] .profile,
    html[data-role="user"][data-theme="dark"] .metric-card,
    html[data-role="user"][data-theme="dark"] .clip-card,
    html[data-role="user"][data-theme="dark"] .swot-card,
    html[data-role="user"][data-theme="dark"] .modal-box,
    html[data-role="user"][data-theme="dark"] .round-box,
    html[data-role="user"][data-theme="dark"] .stat-card,
    html[data-role="user"][data-theme="dark"] .panel {
        background: #0D111C !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
        color: #f1f5f9 !important;
    }
    html[data-role="user"][data-theme="dark"] .info-box,
    html[data-role="user"][data-theme="dark"] .guide-box {
        background: #111827 !important;
        border-color: rgba(255, 255, 255, 0.12) !important;
        color: #cbd5e1 !important;
    }
    html[data-role="user"][data-theme="dark"] .guide-box strong {
        color: #ffffff !important;
    }
    html[data-role="user"][data-theme="dark"] .input,
    html[data-role="user"][data-theme="dark"] select,
    html[data-role="user"][data-theme="dark"] textarea {
        background: #111827 !important;
        border-color: rgba(255, 255, 255, 0.16) !important;
        color: #f8fafc !important;
    }
    html[data-role="user"][data-theme="dark"] .btn-outline {
        background: #111827 !important;
        border-color: rgba(255, 255, 255, 0.18) !important;
        color: #f1f5f9 !important;
    }
    html[data-role="user"][data-theme="dark"] .btn-dark {
        background: #e43a46 !important;
        color: #ffffff !important;
    }
    html[data-role="user"][data-theme="dark"] .btn-dark:hover {
        background: #c92f3b !important;
    }
    html[data-role="user"][data-theme="dark"] th {
        border-bottom-color: rgba(255, 255, 255, 0.1) !important;
        color: #94a3b8 !important;
    }
    html[data-role="user"][data-theme="dark"] td,
    html[data-role="user"][data-theme="dark"] .info-row {
        border-bottom-color: rgba(255, 255, 255, 0.06) !important;
    }
    html[data-role="user"][data-theme="dark"] .relation-item {
        border-color: rgba(255, 255, 255, 0.1) !important;
    }
    html[data-role="user"][data-theme="dark"] .page-label,
    html[data-role="user"][data-theme="dark"] .page-description,
    html[data-role="user"][data-theme="dark"] .card-sub,
    html[data-role="user"][data-theme="dark"] .metric-label,
    html[data-role="user"][data-theme="dark"] .form-label,
    html[data-role="user"][data-theme="dark"] .form-group label {
        color: #94a3b8 !important;
    }
    html[data-role="user"][data-theme="dark"] .person-tab-btn,
    html[data-role="user"][data-theme="dark"] .round-tab-btn {
        background: #111827 !important;
        border-color: rgba(255, 255, 255, 0.16) !important;
        color: #cbd5e1 !important;
    }
    html[data-role="user"][data-theme="dark"] .person-tab-btn.active,
    html[data-role="user"][data-theme="dark"] .round-tab-btn.active {
        background: #e43a46 !important;
        border-color: #e43a46 !important;
        color: #ffffff !important;
    }
</style>
