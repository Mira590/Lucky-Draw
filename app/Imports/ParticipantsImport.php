<?php

namespace App\Imports;

use App\Models\Participant;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;

class ParticipantsImport implements
    ToModel,
    WithHeadingRow,
    WithChunkReading,
    WithBatchInserts,
    ShouldQueue
{
    protected $monthId;

    public function __construct($monthId)
    {
        $this->monthId = $monthId;
    }

    public function model(array $row)
    {
        return new Participant([
            'month_id' => $this->monthId,
            'name'     => trim($row['name']),
            'phone'    => trim((string) $row['phone']),
        ]);
    }

    public function chunkSize(): int
    {
        return 500;
    }

    public function batchSize(): int
    {
        return 500;
    }
}
