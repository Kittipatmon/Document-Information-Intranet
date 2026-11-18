<?php

namespace App\Http\Controllers\pages;

use App\Http\Controllers\Controller;

class ReportsController extends Controller
{
    public function documents()      { return view('content.reports.documents'); }
    public function approval()       { return view('content.reports.approval'); }
    public function acknowledgment() { return view('content.reports.acknowledgment'); }
    public function audit()          { return view('content.reports.audit'); }
}
