<?php

namespace App\Exports;

use App\Models\EcoTransaction;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class WalletTransactionsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function __construct(protected int $walletId, protected array $filters = []) {}

    public function query(): Builder
    {
        return EcoTransaction::query()
            ->where('wallet_id', $this->walletId)
            ->when($this->filters['type'] ?? null, fn ($q, $t) => $q->where('type', $t))
            ->latest('created_at');
    }

    public function headings(): array
    {
        return ['Tanggal', 'Tipe', 'Perubahan Koin', 'Perubahan Saldo (Rp)', 'Deskripsi'];
    }

    public function map($row): array
    {
        return [
            $row->created_at?->format('Y-m-d H:i'),
            strtoupper($row->type),
            $row->coins_amount,
            $row->balance_amount,
            $row->description,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
