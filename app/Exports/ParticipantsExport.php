<?php

namespace App\Exports;

use App\Models\Participant;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ParticipantsExport implements FromCollection, WithHeadings
{
    protected $monthId;

    // Pass the month ID when creating the export
    public function __construct($monthId = null)
    {
        $this->monthId = $monthId;
    }

    /**
     * Return the collection of participants
     */
    public function collection()
    {
        $query = Participant::query();

        if ($this->monthId) {
            $query->where('month_id', $this->monthId);
        }

        return $query->select('id', 'name', 'phone', 'created_at')->get();
    }

    /**
     * Add headings to the Excel sheet
     */
    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Phone / Account',
            'Created At',
        ];
    }
}
