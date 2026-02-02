<?php

namespace App\Exports;

use App\Models\Winner;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class WinnersExport implements FromCollection, WithHeadings
{
    protected $monthId;

    // Pass the month ID when creating the export
    public function __construct($monthId = null)
    {
        $this->monthId = $monthId;
    }

    /**
     * Return the collection of winners
     */
    public function collection()
    {
        $query = Winner::with('participant')->orderBy('position');

        if ($this->monthId) {
            $query->where('month_id', $this->monthId);
        }

        return $query->get()->map(function ($w) {
            return [
                'Position' => $w->position,
                'Name' => $w->participant->name,
                'Phone / Account' => $w->participant->phone,
                'Created At' => $w->created_at,
            ];
        });
    }

    /**
     * Add headings to the Excel sheet
     */
    public function headings(): array
    {
        return [
            'Position',
            'Name',
            'Phone / Account',
            'Created At',
        ];
    }
}
