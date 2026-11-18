<?php

namespace App\Http\Controllers\pages;

use App\Http\Controllers\Controller;

class DocumentCenterController extends Controller
{
    public function all()      { return view('content.document-center.all'); }
    public function effective(){ return view('content.document-center.effective'); }
    public function latest()   { return view('content.document-center.latest'); }
    public function cancelled(){ return view('content.document-center.cancelled'); }
    public function myDocs()   { return view('content.document-center.my-documents'); }
    public function detail($id){ return view('content.document-center.detail', compact('id')); }
}
