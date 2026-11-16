<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Winner;
use App\Models\Participant;
use Illuminate\Support\Facades\DB;

class SpinController extends Controller
{



   
public function spin($monthId)
{
    // Prevent double spin for the same month
    if (Winner::where('month_id', $monthId)->exists()) {
        return response()->json([
            'error' => 'This month has already been spun.'
        ], 409);
    }

    $winnerLimit = 16;

    // Step 1: Get all phones with their ticket counts
    $phoneTickets = Participant::where('month_id', $monthId)
        ->whereNotIn('phone', function ($q) {
            // Exclude phones that already won
            $q->select('participants.phone')
              ->from('winners')
              ->join('participants', 'participants.id', '=', 'winners.participant_id');
        })
        ->select('phone', DB::raw('COUNT(*) as tickets'))
        ->groupBy('phone')
        ->get()
        ->toArray();

    if (empty($phoneTickets)) {
        return response()->json([
            'error' => 'No eligible participants left for this month.'
        ], 422);
    }

    if (count($phoneTickets) < $winnerLimit) {
        return response()->json([
            'error' => 'At least 16 unique participants are required for this draw.'
        ], 422);
    }

    $winners = [];
    $phonesPicked = [];

    // Step 2: Weighted random selection
    while (count($winners) < $winnerLimit && !empty($phoneTickets)) {
        $totalTickets = array_sum(array_column($phoneTickets, 'tickets'));
        $rand = rand(1, $totalTickets);

        $cumulative = 0;
        foreach ($phoneTickets as $key => $entry) {
            $cumulative += $entry['tickets'];
            if ($rand <= $cumulative) {
                $pickedPhone = $entry['phone'];
                break;
            }
        }

        // Step 3: Get full participant data for the picked phone
        $participant = Participant::where('month_id', $monthId)
            ->where('phone', $pickedPhone)
            ->first();

        $winners[] = $participant;
        $phonesPicked[] = $pickedPhone;

        // Step 4: Remove this phone from pool
        $phoneTickets = array_filter($phoneTickets, fn($t) => $t['phone'] !== $pickedPhone);
        $phoneTickets = array_values($phoneTickets);
    }

    // Step 5: Save winners
    foreach ($winners as $index => $p) {
        Winner::create([
            'month_id' => $monthId,
            'participant_id' => $p->id,
            'position' => $index + 1,
        ]);
    }

    // Step 6: Return winners with participant data
    return response()->json(
        Winner::with('participant')
            ->where('month_id', $monthId)
            ->orderBy('position')
            ->get()
    );
}



    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
