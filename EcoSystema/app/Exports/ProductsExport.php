<?php

namespace App\Exports;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProductsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function __construct(protected array $filters = []) {}

    // Query produk marketplace sesuai filter admin
    public function query(): Builder
    {
        return Product::query()
            ->with(['seller', 'verifier'])
            ->when($this->filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->when($this->filters['category'] ?? null, fn ($q, $c) => $q->where('category', $c))
            ->when($this->filters['search'] ?? null, fn ($q, $term) => $q->where('name', 'like', "%{$term}%"))
            ->latest();
    }

    public function headings(): array
    {
        return ['Nama Produk', 'Penjual', 'Kategori', 'Kondisi', 'Harga (Rp)', 'Stok', 'Status', 'Diverifikasi Oleh', 'Alasan Penolakan', 'Tanggal'];
    }

    public function map($row): array
    {
        return [
            $row->name,
            $row->seller?->name ?? '-',
            ucfirst(str_replace('_', ' ', $row->category)),
            ucfirst(str_replace('_', ' ', $row->item_condition)),
            $row->price,
            $row->stock,
            strtoupper($row->status),
            $row->verifier?->name ?? '-',
            $row->rejection_reason ?? '-',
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
