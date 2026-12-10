{{-- Komponen badge warna status otomatis untuk setoran, laporan, withdraw, produk, dan order --}}
@props(['status'])

@php
    $map = [
        'pending'   => ['class' => 'badge-amber', 'label' => 'Pending'],
        'received'  => ['class' => 'badge-sky', 'label' => 'Received'],
        'inspected' => ['class' => 'badge-indigo', 'label' => 'Inspected'],
        'approved'  => ['class' => 'bg-success-subtle text-success', 'label' => 'Approved'],
        'rejected'  => ['class' => 'bg-danger-subtle text-danger', 'label' => 'Rejected'],
        'cancelled' => ['class' => 'badge-rose', 'label' => 'Dibatalkan'],
        'verified'  => ['class' => 'badge-sky', 'label' => 'Terverifikasi'],
        'assigned'  => ['class' => 'badge-indigo', 'label' => 'Ditugaskan'],
        'resolved'  => ['class' => 'badge-teal', 'label' => 'Selesai'],
        'active'    => ['class' => 'bg-success-subtle text-success', 'label' => 'Aktif'],
        'suspended' => ['class' => 'bg-danger-subtle text-danger', 'label' => 'Suspended'],
        'paid'      => ['class' => 'badge-teal', 'label' => 'Dibayar'],
        'shipped'   => ['class' => 'badge-sky', 'label' => 'Dikirim'],
        'completed' => ['class' => 'bg-success-subtle text-success', 'label' => 'Selesai'],
        'sold_out'  => ['class' => 'badge-coral', 'label' => 'Habis'],
    ];
    $cfg = $map[$status] ?? ['class' => 'bg-secondary-subtle text-secondary', 'label' => ucfirst((string) $status)];
@endphp

<span {{ $attributes->merge(['class' => 'badge status-badge rounded-pill px-2 py-1 fw-semibold d-inline-flex align-items-center gap-1 ' . $cfg['class']]) }}>
    <i class="bi bi-circle-fill" style="font-size: 0.36rem;"></i>
    <span>{{ $cfg['label'] }}</span>
</span>
