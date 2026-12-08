<?php

namespace App\Exports;

use App\Models\WithdrawalRequest;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class WithdrawalsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function __construct(protected array $filters = []) {}

    public function query(): Builder
    {
        return WithdrawalRequest::query()
            ->with('user')
            ->when($this->filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->when($this->filters['search'] ?? null, function ($q, $term) {
                $q->where(function ($sub) use ($term) {
                    $sub->where('account_name', 'like', "%{$term}%")
                        ->orWhere('account_number', 'like', "%{$term}%");
                });
            })
            ->latest();
    }

    public function headings(): array
    {
        return ['ID', 'Pengguna', 'Jumlah (Rp)', 'Metode', 'Nama Rekening', 'No. Rekening', 'Status', 'Tanggal'];
    }

    public function map($row): array
    {
        return [
            $row->id,
            $row->user?->name ?? '-',
            $row->amount,
            $row->method,
            $row->account_name,
            $row->account_number,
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
