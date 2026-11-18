<?php

namespace App\Http\Controllers\pages;

use App\Http\Controllers\Controller;

class ApprovalController extends Controller
{
    public function reviewerApproval() { return view('content.approval.reviewer-approval'); }
    public function pending()  { return view('content.approval.reviewer-approval'); }
    public function approved() { return view('content.approval.approved'); }
    public function rejected() { return view('content.approval.rejected'); }
    public function returned() { return view('content.approval.returned'); }
    public function detail($id){ return view('content.approval.detail', compact('id')); }
}
