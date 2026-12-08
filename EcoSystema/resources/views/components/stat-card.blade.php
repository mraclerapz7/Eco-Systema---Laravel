@props([
    'label',
    'value',
    'icon' => 'bi-bar-chart',
    'hint' => null,
    'accent' => 'primary',
])

@php
    $accentMap = [
        'primary' => ['bg' => 'bg-success-subtle text-success', 'bar' => '#10B981'],
        'emerald' => ['bg' => 'bg-success-subtle text-success', 'bar' => '#10B981'],
        'teal'    => ['bg' => 'badge-teal', 'bar' => '#14B8A6'],
        'sky'     => ['bg' => 'badge-sky', 'bar' => '#0EA5E9'],
        'info'    => ['bg' => 'badge-sky', 'bar' => '#0EA5E9'],
        'indigo'  => ['bg' => 'badge-indigo', 'bar' => '#6366F1'],
        'violet'  => ['bg' => 'badge-violet', 'bar' => '#8B5CF6'],
        'amber'   => ['bg' => 'badge-amber', 'bar' => '#F59E0B'],
        'warning' => ['bg' => 'badge-amber', 'bar' => '#F59E0B'],
        'coral'   => ['bg' => 'badge-coral', 'bar' => '#F97316'],
        'danger'  => ['bg' => 'bg-danger-subtle text-danger', 'bar' => '#EF4444'],
    ];
    $cfg = $accentMap[$accent] ?? $accentMap['primary'];
@endphp

<div class="card stat-card h-100 shadow-sm overflow-hidden" style="border-top: 3px solid {{ $cfg['bar'] }} !important;">
    <div class="card-body p-3 d-flex flex-column justify-content-between">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="fw-semibold text-muted text-uppercase" style="font-size: 0.68rem; letter-spacing: 0.04em;">{{ $label }}</span>
            <span class="rounded-3 d-inline-flex align-items-center justify-content-center {{ $cfg['bg'] }}" style="width:32px;height:32px;">
                <i class="bi {{ $icon }} fs-6"></i>
            </span>
        </div>
        <div>
            <div class="fs-4 fw-bold text-dark lh-sm">{{ $value }}</div>
            @if($hint)
                <div class="text-muted mt-1" style="font-size: 0.71rem;">{{ $hint }}</div>
            @endif
        </div>
    </div>
</div>
