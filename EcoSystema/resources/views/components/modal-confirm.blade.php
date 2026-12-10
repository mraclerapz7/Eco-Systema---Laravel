{{-- Komponen modal konfirmasi aksi (form POST/DELETE/PUT) --}}
@props([
    'id',
    'title' => 'Konfirmasi Tindakan',
    'message' => 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
    'action',
    'method' => 'POST',
    'confirmText' => 'Ya, Lanjutkan',
    'confirmClass' => 'btn-danger',
])

<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 px-3 pt-3 pb-2">
                <h5 class="modal-title fw-bold">{{ $title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form action="{{ $action }}" method="POST">
                @csrf
                @if(!in_array(strtoupper($method), ['GET', 'POST']))
                    @method($method)
                @endif
                <div class="modal-body px-3 py-2">
                    <p class="text-muted mb-2 small">{{ $message }}</p>
                    {{ $slot }}
                </div>
                <div class="modal-footer border-0 px-3 pt-2 pb-3">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm rounded-pill px-3 {{ $confirmClass }}">{{ $confirmText }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
