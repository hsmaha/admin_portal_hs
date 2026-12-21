<?php

namespace App\Imports;

use Carbon\Carbon;
use App\HsReconciliation;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;
class HSReconImport implements ToModel, WithStartRow
{
    public function startRow(): int
    {
        return 2;
    } 

    /**
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        try {
            return new HsReconciliation([
                'posting_date'=>$this->transformDate($row[0]),
                'region'=>$row[1],
                'cheque_no'=>$row[2],
                'description'=>$row[3],
                'debited'=>$row[4],
                'credited'=>$row[5],
                'head_name'=>$row[6],
                'attachment'=>$row[7],
                'bank_cat'=>$row[8],
            ]);
        }
     catch (\Exception $e) {
        // Handle the exception as needed
        \Log::error('Import error: ' . $e->getMessage());
        return null;
    }
    
}
    private function transformDate($value)
    {
        // Check if value is a date and convert it
        if (is_numeric($value)) {
            return Date::excelToDateTimeObject($value)->format('Y-m-d');
        }
        return \Carbon\Carbon::parse($value)->format('Y-m-d');
    }
}