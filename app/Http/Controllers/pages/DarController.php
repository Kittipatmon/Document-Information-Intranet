<?php

namespace App\Http\Controllers\pages;

use App\Http\Controllers\Controller;

class DarController extends Controller
{
    public function create()     { return view('content.dar.create'); }
    public function myRequests() { return view('content.dar.my-requests'); }
    public function pending()    { return view('content.dar.pending'); }
    public function history()    { return view('content.dar.history'); }
    public function detail($id)  { return view('content.dar.detail', compact('id')); }
}
