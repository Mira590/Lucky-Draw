<?php

namespace App\Http\Controllers;

use App\Models\Month;
use Illuminate\Http\Request;

use App\Exports\ParticipantsExport;
use App\Exports\WinnersExport;
use Maatwebsite\Excel\Facades\Excel;

class MonthController extends Controller
{

     public function exportParticipants($monthId)
    {
        return Excel::download(new ParticipantsExport($monthId), "Participants_{$monthId}.xlsx");
    }

    // Export winners Excel
    public function exportWinners($monthId)
    {
        return Excel::download(new WinnersExport($monthId), "Winners_{$monthId}.xlsx");
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $months = Month::latest()->get();
        return view('months.index', compact('months'));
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
         $request->validate([
            'month' => 'required',
            'year'  => 'required'
        ]);

        Month::create([
            'name'  => date('F', mktime(0,0,0,$request->month,1)) . ' ' . $request->year,
            'month' => $request->month,
            'year'  => $request->year,
        ]);

        return back()->with('success','Month created');
    }
    

    /**
     * Display the specified resource.
     */
    public function show(Month $month)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Month $month)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Month $month)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Month $month)
    {
        //
    }
}
