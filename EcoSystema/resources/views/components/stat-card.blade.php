{{-- Komponen kartu ringkasan statistik dengan ikon dan warna aksen --}}
@props([
    'label',
    'value',
    'icon' => 'bi-bar-chart',
    'hint' => null,
    'accent' => 'primary',
])

@php
    $accentMap = [
        'primary' => 'bg-success-subtle text-success',
        'emerald' => 'bg-success-subtle text-success',
        'teal'    => 'badge-teal',
        'sky'     => 'badge-sky',
        'info'    => 'badge-sky',
        'indigo'  => 'badge-indigo',
        'violet'  => 'badge-violet',
        'amber'   => 'badge-amber',
        'warning' => 'badge-amber',
        'coral'   => 'badge-coral',
        'danger'  => 'bg-danger-subtle text-danger',
    ];
    $iconClass = $accentMap[$accent] ?? $accentMap['primary'];
@endphp

<div class="card stat-card h-100 shadow-sm">
    <div class="card-body p-3 d-flex flex-column justify-content-between">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="fw-semibold text-muted text-uppercase" style="font-size: 0.68rem; letter-spacing: 0.04em;">{{ $label }}</span>
            <span class="rounded-3 d-inline-flex align-items-center justify-content-center {{ $iconClass }}" style="width:32px;height:32px;">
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
