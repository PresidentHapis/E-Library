<?php

namespace App\Http\Controllers;

use App\Exports\LoansTodayExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class LoanExportController extends Controller
{
    public function index() 
    {
        $title = 'Export TO Excel';
        return view('admin.loans.excel', compact('title'));
    }

    public function exportToday(Request $request)
    {
     
        $date = $request->input('date'); // format yyyy-mm-dd
        $dateForFilename = $date ? Carbon::parse($date)->format('Ymd') : Carbon::today()->format('Ymd');

        $fileName = "peminjaman_{$dateForFilename}.xlsx";
        return Excel::download(new LoansTodayExport($date), $fileName);
    
    }
}
