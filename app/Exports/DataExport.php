<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMapping;
use App\Models\Data;

class DataExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Data::with('Users')
        ->get()
        ->map(function ($item){
            return [
                'ID' => $item -> id,
                'Users' => $item -> users -> name,
                'Judul' => $item -> title,
                'Deskripsi' => $item -> description,
                'Nilai' => $item -> value
            ];
        });
    }

    public function headings() : array {
        return ['ID', 'NAMA', 'JUDUL', 'DESKRIPSI', 'NILAI'];
    }
}
