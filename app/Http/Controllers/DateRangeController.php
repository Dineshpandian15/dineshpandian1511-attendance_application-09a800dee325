<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DateRangeController extends Controller
{
    public function index(Request $request)
    {
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');
        $values = DB::table('attendances')->select()->where('date', '>=', $fromDate)->where('date', '<=', $toDate)->get();
        return view('attendance.date-range', compact('values'));
    }
}
