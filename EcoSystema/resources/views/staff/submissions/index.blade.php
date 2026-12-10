{{-- Halaman daftar antrean setoran masuk di titik pengumpulan petugas --}}
@extends('layouts.staff')

@section('title', 'Pengajuan Sampah — Portal Staff')

@section('content')
<x-page-header
    eyebrow="Operasional Titik Pengumpulan"
    title="Pengajuan Sampah"
    highlight="Masuk"
    :subtitle="'Menampilkan setoran khusus untuk lokasi: ' . ($staff->collectionPoint?->name ?? '-')" />

<!-- Tabs Status & Search -->
<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body p-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <ul class="nav nav-pills gap-1">
                <li class="nav-item">
                    <a class="nav-link rounded-pill {{ !request('status') ? 'active bg-success' : 'text-dark' }}" href="{{ route('staff.submissions.index') }}">Semua</a>
                </li>
                @foreach(['pending' => 'Pending', 'received' => 'Received', 'inspected' => 'Inspected', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $stKey => $stLabel)
                    <li class="nav-item">
                        <a class="nav-link rounded-pill {{ request('status') === $stKey ? 'active bg-success' : 'text-dark' }}" href="{{ route('staff.submissions.index', ['status' => $stKey]) }}">
                            {{ $stLabel }}
                        </a>
                    </li>
                @endforeach
            </ul>

            <form method="GET" action="{{ route('staff.submissions.index') }}" class="d-flex gap-2">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari kode / penyetor...">
                <button type="submit" class="btn btn-sm btn-gradient px-3">Cari</button>
            </form>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Penyetor</th>
                    <th>Kategori</th>
                    <th>Estimasi</th>
                    <th>Berat Aktual</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($submissions as $sub)
                    <tr>
                        <td class="fw-bold">#{{ $sub->code }}</td>
                        <td class="small text-muted">{{ $sub->created_at?->format('d M Y H:i') }}</td>
                        <td>{{ $sub->user?->name }}</td>
                        <td>{{ $sub->category?->name }}</td>
                        <td>{{ number_format($sub->estimated_weight, 2, ',', '.') }} kg</td>
                        <td class="fw-bold text-success">{{ $sub->actual_weight ? number_format($sub->actual_weight, 2, ',', '.') . ' kg' : '-' }}</td>
                        <td><x-status-badge :status="$sub->status" /></td>
                        <td class="text-end">
                            @if($sub->status === 'pending')
                                <form action="{{ route('staff.submissions.receive', $sub) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-info rounded-pill">Terima</button>
                                </form>
                            @endif
                            <a href="{{ route('staff.submissions.show', $sub) }}" class="btn btn-sm btn-gradient rounded-pill px-3">
                                {{ $sub->status === 'received' ? 'Periksa' : 'Detail' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">Belum ada pengajuan sampah di titik pengumpulan Anda.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($submissions->hasPages())
        <div class="card-footer bg-white border-top py-3">
            {{ $submissions->links() }}
        </div>
    @endif
</div>
@endsection
