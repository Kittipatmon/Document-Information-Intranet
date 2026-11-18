<?php

namespace App\Http\Controllers\pages;

use App\Http\Controllers\Controller;

class DistributionController extends Controller
{
    public function list()         { return view('content.distribution.list'); }
    public function pendingAck()   { return view('content.distribution.pending-ack'); }
    public function acknowledged() { return view('content.distribution.acknowledged'); }
    public function history()      { return view('content.distribution.history'); }
}
