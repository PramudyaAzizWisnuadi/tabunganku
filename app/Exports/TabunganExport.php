<?php

namespace App\Exports;

use App\Models\Tabungan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TabunganExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $userId;
    protected $startDate;
    protected $endDate;

    public function __construct($userId, $startDate = null, $endDate = null)
    {
        $this->userId = $userId;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $query = Tabungan::where('user_id', $this->userId)
            ->orderBy('tanggal', 'asc');

        if ($this->startDate) {
            $query->where('tanggal', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->where('tanggal', '<=', $this->endDate);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Tipe',
            'Jumlah',
            'Keterangan',
        ];
    }

    public function map($tabungan): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $tabungan->tanggal->format('d/m/Y'),
            $tabungan->tipe === 'masuk' ? 'Pemasukan' : 'Pengeluaran',
            $tabungan->jumlah,
            $tabungan->keterangan ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
