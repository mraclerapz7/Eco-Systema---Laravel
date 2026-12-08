<?php

namespace App\Exports;

use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OrdersExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function __construct(protected array $filters = []) {}

    public function query(): Builder
    {
        return Order::query()
            ->with(['buyer', 'product'])
            ->when($this->filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->when($this->filters['search'] ?? null, fn ($q, $term) => $q->where('order_code', 'like', "%{$term}%"))
            ->latest();
    }

    public function headings(): array
    {
        return ['Kode Order', 'Pembeli', 'Produk', 'Jumlah', 'Total (Rp)', 'Metode Bayar', 'Status', 'Tanggal'];
    }

    public function map($row): array
    {
        return [
            $row->order_code,
            $row->buyer?->name ?? '-',
            $row->product?->name ?? '-',
            $row->quantity,
            $row->total_price,
            strtoupper($row->payment_method),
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
