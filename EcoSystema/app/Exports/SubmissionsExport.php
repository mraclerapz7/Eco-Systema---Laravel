<?php

namespace App\Exports;

use App\Models\WasteSubmission;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SubmissionsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function __construct(protected array $filters = []) {}

    public function query(): Builder
    {
        return WasteSubmission::query()
            ->with(['user', 'collectionPoint', 'category'])
            ->when($this->filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->when($this->filters['collection_point_id'] ?? null, fn ($q, $p) => $q->where('collection_point_id', $p))
            ->when($this->filters['waste_category_id'] ?? null, fn ($q, $c) => $q->where('waste_category_id', $c))
            ->when($this->filters['user_id'] ?? null, fn ($q, $u) => $q->where('user_id', $u))
            ->when($this->filters['inspected_by'] ?? null, fn ($q, $s) => $q->where('inspected_by', $s))
            ->when($this->filters['search'] ?? null, fn ($q, $term) => $q->where('code', 'like', "%{$term}%"))
            ->when($this->filters['date_from'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($this->filters['date_to'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->latest();
    }

    public function headings(): array
    {
        return ['Kode', 'Pengguna', 'Titik Pengumpulan', 'Kategori', 'Berat Estimasi (kg)', 'Berat Aktual (kg)', 'Eco Coins', 'Status', 'Tanggal'];
    }

    public function map($row): array
    {
        return [
            $row->code,
            $row->user?->name ?? '-',
            $row->collectionPoint?->name ?? '-',
            $row->category?->name ?? '-',
            $row->estimated_weight,
            $row->actual_weight ?? '-',
            $row->coins_earned ?? 0,
            strtoupper($row->status),
            $row->created_at?->format('Y-m-d H:i'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
