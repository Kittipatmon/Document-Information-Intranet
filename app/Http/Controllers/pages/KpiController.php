<?php

namespace App\Http\Controllers\pages;

use App\Http\Controllers\Controller;
use App\Services\KpiService;
use Illuminate\Http\Request;

class KpiController extends Controller
{
    public function index(Request $request, KpiService $kpi)
    {
        $years = $kpi->availableYears();
        $year  = (int) $request->query('year', $years[0] ?? now()->year);
        if (!in_array($year, $years, true)) {
            $year = $years[0] ?? now()->year;
        }

        return view('content.front.kpi', [
            'kpi'   => $kpi->build($year),
            'years' => $years,
        ]);
    }
}
