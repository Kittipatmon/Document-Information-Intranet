<?php

namespace App\Http\Controllers\pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\WebsiteAnalyticsService;

class DashboardController extends Controller
{
    public function index()
    {
        $analytics = WebsiteAnalyticsService::getAnalyticsSummary();
        return view('content.pages.pages-home', compact('analytics'));
    }
}
