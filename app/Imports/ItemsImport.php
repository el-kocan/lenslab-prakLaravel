<?php

namespace App\Imports;

use App\Models\Item;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Auth;

class ItemsImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // Mapping kolom Excel ke kolom database
        // Format Excel: item_name, category_id, price_per_day, stock, description
        return new Item([
            'item_name'       => $row['item_name'] ?? $row[0],
            'category_id'     => $row['category_id'] ?? $row[1],
            'price_per_day'   => $row['price_per_day'] ?? $row[2],
            'stock'           => $row['stock'] ?? $row[3],
            'description'     => $row['description'] ?? $row[4],
            'item_photo'      => $row['item_photo'] ?? null,
            'created_by'      => Auth::id() ?? 1,
        ]);
    }

    /**
     * Skip first row (header)
     */
    public function headingRow(): int
    {
        return 1;
    }
}
