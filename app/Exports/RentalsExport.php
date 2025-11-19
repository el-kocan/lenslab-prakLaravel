<?php

namespace App\Exports;

use App\Models\Rental;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RentalsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $itemId;

    public function __construct($itemId = null)
    {
        $this->itemId = $itemId;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $query = Rental::with('user', 'item')->orderBy('created_at', 'desc');
        
        // Filter by item if specified
        if ($this->itemId) {
            $query->where('item_id', $this->itemId);
        }
        
        return $query->get();
    }

    /**
     * Header kolom Excel
     */
    public function headings(): array
    {
        return [
            'ID',
            'Applicant Name',
            'Email',
            'Item Name',
            'Rental Start',
            'Rental End',
            'Duration (Days)',
            'Status',
            'Document Path',
            'Applied At'
        ];
    }

    /**
     * Mapping data untuk setiap row
     */
    public function map($rental): array
    {
        return [
            $rental->id,
            $rental->user->name,
            $rental->user->email,
            $rental->item->item_name,
            $rental->rental_start->format('Y-m-d'),
            $rental->rental_end->format('Y-m-d'),
            $rental->rental_start->diffInDays($rental->rental_end),
            $rental->status,
            $rental->document,
            $rental->created_at->format('Y-m-d H:i:s')
        ];
    }
}
