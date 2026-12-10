{{-- Komponen header halaman standar (eyebrow, judul, subjudul, dan slot tombol aksi) --}}
@props([
    'eyebrow' => null,
    'title' => '',
    'highlight' => '',
    'subtitle' => null,
])

<div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-2 mb-3">
    <div>
        @if($eyebrow)
            <div class="eyebrow mb-1">{{ $eyebrow }}</div>
        @endif
        <h1 class="h4 fw-bold text-dark mb-1">
            {{ $title }}
            @if($highlight)
                <span class="text-highlight">{{ $highlight }}</span>
            @endif
        </h1>
        @if($subtitle)
            <p class="text-muted small mb-0">{{ $subtitle }}</p>
        @endif
    </div>
    @if(isset($actions))
        <div class="d-flex flex-wrap gap-2">
            {{ $actions }}
        </div>
    @endif
</div>
