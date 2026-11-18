<?php

namespace App\Modules\Document\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Document\Requests\DocumentSearchRequest;
use App\Modules\Document\Services\DocumentService;

class DocumentController extends Controller
{
    protected DocumentService $documentService;

    public function __construct(DocumentService $documentService)
    {
        $this->documentService = $documentService;
    }

    public function all(DocumentSearchRequest $request)
    {
        $filters = $request->validated();
        $documents = $this->documentService->getDocuments($filters);
        $tab = 'all';

        return view('content.document-center.all', compact('documents', 'tab', 'filters'));
    }

    public function effective(DocumentSearchRequest $request)
    {
        $filters = array_merge($request->validated(), ['status' => 'Effective']);
        $documents = $this->documentService->getDocuments($filters);
        $tab = 'effective';

        return view('content.document-center.all', compact('documents', 'tab', 'filters'));
    }

    public function latest(DocumentSearchRequest $request)
    {
        $filters = $request->validated();
        $documents = $this->documentService->getLatestRevisions();
        $tab = 'latest';

        return view('content.document-center.all', compact('documents', 'tab', 'filters'));
    }

    public function cancelled(DocumentSearchRequest $request)
    {
        $filters = array_merge($request->validated(), ['status' => 'Cancelled']);
        $documents = $this->documentService->getDocuments($filters);
        $tab = 'cancelled';

        return view('content.document-center.all', compact('documents', 'tab', 'filters'));
    }

    public function myDocs(DocumentSearchRequest $request)
    {
        $filters = $request->validated();
        $documents = $this->documentService->getDocuments($filters);
        $tab = 'my-documents';

        return view('content.document-center.all', compact('documents', 'tab', 'filters'));
    }

    public function detail($id)
    {
        $document = $this->documentService->findById($id);
        return view('content.document-center.detail', compact('id', 'document'));
    }
}
