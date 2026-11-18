<?php

namespace App\Modules\QMS\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\QMS\Services\QmsService;

class QmsController extends Controller
{
    protected QmsService $qmsService;

    public function __construct(QmsService $qmsService)
    {
        $this->qmsService = $qmsService;
    }

    public function index()
    {
        $standards = $this->qmsService->getStandards();
        $summary = $this->qmsService->getComplianceSummary();

        return view('content.pages.pages-home', compact('standards', 'summary'));
    }

    public function matrix()
    {
        $standards = $this->qmsService->getStandards();
        return response()->json($standards);
    }
}
