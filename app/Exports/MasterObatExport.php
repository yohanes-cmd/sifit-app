<?php

namespace App\Exports;

use App\Models\MasterObat;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MasterObatExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(public ?string $search = null, public ?string $kategori = null) {}

    public function collection(): Collection
    {
        $query = MasterObat::latest();

        if ($this->kategori === 'Logistik') {
            $query->where('kategori', 'Logistik');
        } elseif ($this->kategori === 'Obat') {
            $query->where('kategori', '!=', 'Logistik');
        }

        if (! empty($this->search)) {
            $query->where(function ($q) {
                $q->where('kode_obat', 'like', "%{$this->search}%")
                    ->orWhere('nama_obat', 'like', "%{$this->search}%")
                    ->orWhere('no_batch', 'like', "%{$this->search}%")
                    ->orWhere('kode_kemkes', 'like', "%{$this->search}%")
                    ->orWhere('kategori', 'like', "%{$this->search}%");
            });
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Kode Barang',
            'Nama Obat/Logistik',
            'No. Batch / No. Lot',
            'Kode Kemkes',
            'Kategori (Jenis)',
            'Satuan',
            'Status',
        ];
    }

    public function map($item): array
    {
        static $no = 1;

        return [
            $no++,
            $item->kode_obat,
            $item->nama_obat,
            $item->no_batch ?? '-',
            $item->kode_kemkes ?? '-',
            $item->kategori,
            $item->satuan ?? 'Pcs',
            $item->status ?? 'published',
        ];
    }
}
