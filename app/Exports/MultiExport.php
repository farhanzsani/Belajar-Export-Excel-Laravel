<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use App\Models\Users;

class MultiExport implements  WithMultipleSheets
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function sheets() : array
    {
        return [
            new UsersExport(),
            new DataExport()
        ];
    }
}
