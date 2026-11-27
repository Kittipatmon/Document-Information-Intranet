<?php

namespace App\Http\Controllers\pages;

use App\Http\Controllers\Controller;
use App\Services\PortalContentService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;

use App\Modules\DAR\Services\DarService;
use App\Services\ComplaintService;

class FrontController extends Controller
{
    protected PortalContentService $contentService;
    protected DarService $darService;
    protected ComplaintService $complaintService;

    public function __construct(
        PortalContentService $contentService,
        DarService $darService,
        ?ComplaintService $complaintService = null
    ) {
        $this->contentService = $contentService;
        $this->darService = $darService;
        $this->complaintService = $complaintService ?: new ComplaintService();
    }
    public function index()
    {
        // Overview Stats
        $stats = [
            'active_docs' => 348,
            'new_this_month' => 18,
            'pending_dar' => 12,
            'ack_rate' => 98.6,
        ];

        // News & Announcements
        $newsList = [
            [
                'id' => 1,
                'category' => 'announcement',
                'category_label' => 'ประกาศบังคับใช้',
                'category_badge' => 'primary',
                'title' => 'ประกาศเริ่มใช้งาน Procedure การควบคุมข้อมูลสารสนเทศและเอกสารอิเล็กทรอนิกส์ (Rev.03)',
                'excerpt' => 'สอดคล้องตามมาตรฐาน ISO 9001:2026 ข้อกำหนด 7.5 เอกสารมีผลบังคับใช้ตั้งแต่วันที่ 15 ตุลาคม 2026 ขอความร่วมมือทุกหน่วยงานศึกษาและลงนามรับทราบ',
                'author' => 'Document Controller (DCC)',
                'date' => '06 ต.ค. 2026',
                'views' => 452,
                'featured' => true,
                'icon' => 'ti-file-certificate',
                'image' => 'news-iso.jpg'
            ],
            [
                'id' => 2,
                'category' => 'audit',
                'category_label' => 'ตรวจประเมินคุณภาพ',
                'category_badge' => 'warning',
                'title' => 'แจ้งกำหนดการ Internal Quality Audit ประจำไตรมาส 4/2026',
                'excerpt' => 'แผนการสุ่มตรวจประเมินเอกสารและการปฏิบัติงานของฝ่าย QA, Production, IT และ HR ระหว่างวันที่ 20 - 24 ตุลาคม 2026 โปรดเตรียมเอกสารให้พร้อมรับตรวจ',
                'author' => 'คณะกรรมการ QMR',
                'date' => '04 ต.ค. 2026',
                'views' => 318,
                'featured' => false,
                'icon' => 'ti-clipboard-check',
                'image' => 'news-audit.jpg'
            ],
            [
                'id' => 3,
                'category' => 'training',
                'category_label' => 'อบรม & สัมมนา',
                'category_badge' => 'info',
                'title' => 'เปิดรับสมัครอบรมหลักสูตร "การร่างและจัดทำ Work Instruction อย่างมีมาตรฐาน"',
                'excerpt' => 'สำหรับหัวหน้าแผนก, วิศวกร และ Originator ผ่านระบบ Online Meeting ในวันพุธที่ 14 ตุลาคม 2026 เวลา 13:30 - 16:30 น.',
                'author' => 'ฝ่ายพัฒนาบุคลากร (HRD)',
                'date' => '02 ต.ค. 2026',
                'views' => 275,
                'featured' => false,
                'icon' => 'ti-school',
                'image' => 'news-training.jpg'
            ],
            [
                'id' => 4,
                'category' => 'form',
                'category_label' => 'ปรับปรุงแบบฟอร์ม',
                'category_badge' => 'success',
                'title' => 'ยกเลิกแบบฟอร์มเดิม FM-QA-012 และเปลี่ยนมาใช้แบบฟอร์มบันทึกออนไลน์ FM-QA-015',
                'excerpt' => 'เพื่อยกระดับ Paperless Intranet ทุกหน่วยงานสามารถดาวน์โหลด Template และเริ่มบันทึกผ่านระบบได้ตั้งแต่วันนี้เป็นต้นไป',
                'author' => 'QA / QC Department',
                'date' => '29 ก.ย. 2026',
                'views' => 389,
                'featured' => false,
                'icon' => 'ti-file-text',
                'image' => 'news-form.jpg'
            ]
        ];

        // Latest Registered & Effective Documents (ขึ้นทะเบียนเอกสาร - เรียงข้อมูลล่าสุดขึ้นก่อน)
        $registeredDocsAll = $this->getRegisteredDocuments();
        $activeDocs = array_values(array_filter($registeredDocsAll, function ($d) {
            $st = $d['status'] ?? '';
            return ($d['is_current_version'] ?? 1) == 1 && !str_contains($st, 'ยกเลิก') && !str_contains($st, 'รอ');
        }));
        usort($activeDocs, function ($a, $b) {
            $updA = !empty($a['updated_at']) ? strtotime($a['updated_at']) : 0;
            $updB = !empty($b['updated_at']) ? strtotime($b['updated_at']) : 0;
            if (abs($updB - $updA) > 120) {
                return $updB <=> $updA;
            }
            $effA = 0;
            if (!empty($a['effective_date'])) {
                $dtA = \DateTime::createFromFormat('d/m/Y', $a['effective_date']) ?: @date_create($a['effective_date']);
                $effA = $dtA ? $dtA->getTimestamp() : 0;
            }
            $effB = 0;
            if (!empty($b['effective_date'])) {
                $dtB = \DateTime::createFromFormat('d/m/Y', $b['effective_date']) ?: @date_create($b['effective_date']);
                $effB = $dtB ? $dtB->getTimestamp() : 0;
            }
            if ($effB !== $effA) {
                return $effB <=> $effA;
            }
            return ($b['id'] ?? 0) <=> ($a['id'] ?? 0);
        });
        $latestDocs = array_slice($activeDocs, 0, 5);

        $newsList = $this->getAllNews();
        $bgSettings = $this->contentService->getBackgroundSettings();

        return view('content.front.index', [
            'stats' => $stats,
            'newsList' => $newsList,
            'latestDocs' => $latestDocs,
            'bgSettings' => $bgSettings['portal_hero'] ?? [],
        ]);
    }

    /**
     * ข่าวสารและประกาศทั้งหมด (All News & Announcements)
     */
    public function news(Request $request)
    {
        $allNews = $this->getAllNews();
        $category = $request->query('category', 'all');
        $search = trim($request->query('q', ''));
        $year = $request->query('year', 'all');
        $sort = $request->query('sort', 'latest');

        $filteredNews = $allNews;

        if ($category !== 'all') {
            $filteredNews = array_filter($filteredNews, function ($item) use ($category) {
                return $item['category'] === $category;
            });
        }

        if (!empty($search)) {
            $filteredNews = array_filter($filteredNews, function ($item) use ($search) {
                return mb_stripos($item['title'], $search) !== false
                    || mb_stripos($item['excerpt'], $search) !== false
                    || mb_stripos($item['content'] ?? '', $search) !== false
                    || mb_stripos($item['author'], $search) !== false;
            });
        }

        if ($year !== 'all') {
            $filteredNews = array_filter($filteredNews, function ($item) use ($year) {
                return str_contains($item['date'] ?? '', $year);
            });
        }

        // Sorting
        $filteredNewsValues = array_values($filteredNews);
        if ($sort === 'views') {
            usort($filteredNewsValues, fn($a, $b) => ((int)($b['views'] ?? 0)) <=> ((int)($a['views'] ?? 0)));
        } elseif ($sort === 'oldest') {
            usort($filteredNewsValues, fn($a, $b) => ((int)($a['id'] ?? 0)) <=> ((int)($b['id'] ?? 0)));
        } else {
            // Default latest
            usort($filteredNewsValues, fn($a, $b) => ((int)($b['id'] ?? 0)) <=> ((int)($a['id'] ?? 0)));
        }

        $categories = [
            'all' => ['name' => 'ทั้งหมด', 'count' => count($allNews), 'icon' => 'tabler-menu-2'],
            'effective' => ['name' => 'ประกาศบังคับใช้', 'count' => count(array_filter($allNews, fn($n) => $n['category'] === 'effective')), 'icon' => 'tabler-file-certificate'],
            'training' => ['name' => 'การอบรมพัฒนา', 'count' => count(array_filter($allNews, fn($n) => $n['category'] === 'training')), 'icon' => 'tabler-school'],
            'form' => ['name' => 'แบบฟอร์มใหม่', 'count' => count(array_filter($allNews, fn($n) => $n['category'] === 'form')), 'icon' => 'tabler-file-text'],
            'audit' => ['name' => 'ตรวจประเมินคุณภาพ', 'count' => count(array_filter($allNews, fn($n) => $n['category'] === 'audit')), 'icon' => 'tabler-clipboard-check'],
            'policy' => ['name' => 'นโยบายและกิจกรรม', 'count' => count(array_filter($allNews, fn($n) => $n['category'] === 'policy' || $n['category'] === 'executive')), 'icon' => 'tabler-building'],
        ];

        $featuredNews = array_values(array_filter($allNews, fn($n) => !empty($n['featured'])))[0] ?? $allNews[0];

        // Pagination setup (6 items per page)
        $perPage = 6;
        $currentPage = Paginator::resolveCurrentPage('page') ?: 1;
        $currentItems = array_slice($filteredNewsValues, ($currentPage - 1) * $perPage, $perPage);

        $paginatedNews = new LengthAwarePaginator(
            $currentItems,
            count($filteredNewsValues),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        $bgSettings = $this->contentService->getBackgroundSettings();

        return view('content.front.news', [
            'newsList' => $paginatedNews,
            'featuredNews' => $featuredNews,
            'categories' => $categories,
            'currentCategory' => $category,
            'searchQuery' => $search,
            'currentYear' => $year,
            'currentSort' => $sort,
            'totalCount' => count($allNews),
            'bgSettings' => $bgSettings['news_hero'] ?? [],
        ]);
    }

    /**
     * หน้ารายละเอียดข่าวเดี่ยว (Single News Detail)
     */
    public function newsDetail(Request $request, $id)
    {
        $allNews = $this->getAllNews();
        $news = null;

        foreach ($allNews as $item) {
            if ($item['id'] == $id) {
                $news = $item;
                break;
            }
        }

        if (!$news) {
            $news = $allNews[0];
        }

        // นับเฉพาะการกดคลิกเข้ามาดู ไม่นับตอนรีโหลดหน้า (Exclude Reload via Session Validation)
        $sessionKey = 'viewed_news_' . $news['id'];
        if (!session()->has($sessionKey)) {
            // บันทึก Session ป้องกันการนับซ้ำเมื่อผู้ใช้กด F5 หรือ Refresh หน้า
            session()->put($sessionKey, now()->toDateTimeString());

            // บันทึกยอดคลิกและ Audit log ใน PortalContentService
            $this->contentService->recordNewsClick((int) $news['id'], $request);

            // อัปเดต views ในตัวแปรปัจจุบันให้แสดงเลขจริงทันที
            $news['views'] = ((int) ($news['views'] ?? 0)) + 1;
        }

        // Related news excluding current
        $relatedNews = array_values(array_filter($allNews, fn($n) => $n['id'] != $news['id']));
        $relatedNews = array_slice($relatedNews, 0, 3);

        return view('content.front.news-detail', compact('news', 'relatedNews'));
    }

    /**
     * ข้อมูลเอกสารขึ้นทะเบียนทั้งหมด (Master List of Registered Documents)
     */
    public function registeredDocuments(Request $request)
    {
        $allDocs = $this->getRegisteredDocuments();
        $search = trim($request->query('q', ''));
        $status = $request->query('status', 'all');
        $type = $request->query('type', 'all');
        $dept = $request->query('dept', 'all');
        $standard = $request->query('standard', 'all');
        $sort = $request->query('sort', 'newest');
        $viewMode = $request->query('view', 'table');

        $filteredDocs = $allDocs;

        // Filter by status (รองรับทั้ง Active/Effective, Pending และ Obsolete/Superseded)
        if ($status !== 'all') {
            $filteredDocs = array_filter($filteredDocs, function ($doc) use ($status) {
                if ($status === 'effective') {
                    return (!str_contains($doc['status'] ?? '', 'ยกเลิก') && ($doc['is_current_version'] ?? 1) == 1)
                        || ($doc['status_key'] ?? '') === 'effective';
                } elseif ($status === 'pending') {
                    return str_contains($doc['status'] ?? '', 'รอ') || ($doc['status_key'] ?? '') === 'pending';
                } elseif ($status === 'cancelled' || $status === 'obsolete' || $status === 'superseded') {
                    return str_contains($doc['status'] ?? '', 'ยกเลิก')
                        || ($doc['status_key'] ?? '') === 'cancelled'
                        || ($doc['is_current_version'] ?? 1) == 0;
                }
                return ($doc['status'] ?? '') === $status;
            });
        }

        // Filter by type
        if ($type !== 'all') {
            $filteredDocs = array_filter($filteredDocs, function ($doc) use ($type) {
                if ($type === 'FM') {
                    return in_array($doc['type_code'] ?? '', ['FM', 'QF']) || mb_stripos($doc['type'] ?? '', 'Form') !== false;
                }
                if ($type === 'PR') {
                    return in_array($doc['type_code'] ?? '', ['PR', 'SOP']) || mb_stripos($doc['type'] ?? '', 'Procedure') !== false;
                }
                if ($type === 'PO') {
                    return in_array($doc['type_code'] ?? '', ['PO', 'QM']) || mb_stripos($doc['type'] ?? '', 'Policy') !== false || mb_stripos($doc['type'] ?? '', 'Manual') !== false;
                }
                return ($doc['type_code'] ?? '') === $type || mb_stripos($doc['type'] ?? '', $type) !== false;
            });
        }

        // Filter by department
        if ($dept !== 'all') {
            $filteredDocs = array_filter($filteredDocs, function ($doc) use ($dept) {
                return ($doc['dept_code'] ?? '') === $dept || mb_stripos($doc['dept'], $dept) !== false;
            });
        }

        // Filter by standard
        if ($standard !== 'all') {
            $filteredDocs = array_filter($filteredDocs, function ($doc) use ($standard) {
                return mb_stripos($doc['standard'] ?? '', $standard) !== false;
            });
        }

        // Search query
        if (!empty($search)) {
            $filteredDocs = array_filter($filteredDocs, function ($doc) use ($search) {
                return mb_stripos($doc['code'], $search) !== false
                    || mb_stripos($doc['title'], $search) !== false
                    || mb_stripos($doc['author'], $search) !== false
                    || mb_stripos($doc['dept'], $search) !== false
                    || mb_stripos($doc['description'] ?? '', $search) !== false;
            });
        }

        // Sorting
        $filteredDocs = array_values($filteredDocs);
        if ($sort === 'code_asc') {
            usort($filteredDocs, fn($a, $b) => strcmp($a['code'], $b['code']));
        } elseif ($sort === 'rev_desc') {
            usort($filteredDocs, fn($a, $b) => strcmp($b['rev'], $a['rev']));
        } elseif ($sort === 'title_asc') {
            usort($filteredDocs, fn($a, $b) => strcmp($a['title'], $b['title']));
        } else {
            // default: newest by id
            usort($filteredDocs, fn($a, $b) => $b['id'] <=> $a['id']);
        }

        // Categories / Type Counts
        $typeCounts = [
            'all' => count($allDocs),
            'PR' => count(array_filter($allDocs, fn($d) => in_array($d['type_code'] ?? '', ['PR', 'SOP']))),
            'WI' => count(array_filter($allDocs, fn($d) => ($d['type_code'] ?? '') === 'WI')),
            'PO' => count(array_filter($allDocs, fn($d) => in_array($d['type_code'] ?? '', ['PO', 'QM']))),
            'FM' => count(array_filter($allDocs, fn($d) => in_array($d['type_code'] ?? '', ['FM', 'QF']))),
        ];

        // Departments list จากตาราง appkml_qms.departments
        $dbDepts = \App\Modules\DAR\Services\DarService::getDepartmentsSSMS04();
        $departments = ['all' => 'ทุกหน่วยงานรับผิดชอบ'] + $dbDepts;

        // Pagination setup (10 items per page)
        $perPage = 10;
        $currentPage = Paginator::resolveCurrentPage('page') ?: 1;
        $currentItems = array_slice($filteredDocs, ($currentPage - 1) * $perPage, $perPage);

        $paginatedDocs = new LengthAwarePaginator(
            $currentItems,
            count($filteredDocs),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        $bgSettings = $this->contentService->getBackgroundSettings();

        return view('content.front.registered-documents', [
            'documents' => $paginatedDocs,
            'allCount' => count($allDocs),
            'filteredCount' => count($filteredDocs),
            'typeCounts' => $typeCounts,
            'departments' => $departments,
            'currentType' => $type,
            'currentStatus' => $status,
            'currentDept' => $dept,
            'currentStandard' => $standard,
            'currentSort' => $sort,
            'viewMode' => $viewMode,
            'searchQuery' => $search,
            'allFilteredDocs' => $filteredDocs,
            'bgSettings' => $bgSettings['portal_hero'] ?? [],
        ]);
    }

    /**
     * ข้อมูลเอกสารขึ้นทะเบียนทั้งหมดในระบบ (เชื่อมต่อกับ MySQL Database: documents table)
     */
    public function getRegisteredDocuments(): array
    {
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('documents')) {
                $dbDocs = \Illuminate\Support\Facades\DB::table('documents')->orderBy('id', 'desc')->get();
                if ($dbDocs->isNotEmpty()) {
                    return $dbDocs->map(function ($doc) {
                        $rawUrl = $doc->file_url ?? '';
                        $resolvedPdfUrl = '';
                        $hasRealPdf = false;
                        $hasUploadedFile = false;
                        $resolvedRelPath = '';

                        if (!empty($rawUrl)) {
                            $parsedPath = parse_url($rawUrl, PHP_URL_PATH) ?: $rawUrl;
                            $resolvedRelPath = ltrim($parsedPath, '/');
                            if (file_exists(public_path($resolvedRelPath))) {
                                $resolvedPdfUrl = asset($resolvedRelPath);
                                $hasRealPdf = true;
                            } elseif (file_exists(storage_path('app/public/' . basename($resolvedRelPath)))) {
                                $resolvedPdfUrl = asset('storage/' . basename($resolvedRelPath));
                                $hasRealPdf = true;
                            } elseif (str_starts_with($rawUrl, 'http://') || str_starts_with($rawUrl, 'https://')) {
                                if (!str_contains($rawUrl, 'trycloudflare.com') && !str_contains($rawUrl, 'localhost') && !str_contains($rawUrl, '127.0.0.1')) {
                                    $resolvedPdfUrl = $rawUrl;
                                } else {
                                    $resolvedPdfUrl = asset($resolvedRelPath);
                                }
                                $hasRealPdf = true;
                            } else {
                                $resolvedPdfUrl = asset($resolvedRelPath);
                                $hasRealPdf = true;
                            }
                            if (str_contains($rawUrl, 'uploads/dar_files') || str_contains($resolvedRelPath, 'uploads/dar_files')) {
                                $hasUploadedFile = true;
                            }
                        } elseif (!empty($doc->file_name)) {
                            if (file_exists(public_path('uploads/dar_files/' . $doc->file_name))) {
                                $resolvedRelPath = 'uploads/dar_files/' . $doc->file_name;
                                $resolvedPdfUrl = asset($resolvedRelPath);
                                $hasRealPdf = true;
                                $hasUploadedFile = true;
                            } elseif (file_exists(public_path('assets/pdf/' . $doc->file_name))) {
                                $resolvedRelPath = 'assets/pdf/' . $doc->file_name;
                                $resolvedPdfUrl = asset($resolvedRelPath);
                                $hasRealPdf = true;
                            }
                        }

                        $fileExt = strtolower(pathinfo($resolvedRelPath ?: ($doc->file_name ?: 'pdf'), PATHINFO_EXTENSION) ?: 'pdf');

                        return [
                            'id' => $doc->id,
                            'code' => $doc->document_code ?: $doc->code,
                            'title' => $doc->title,
                            'type' => $doc->type,
                            'type_code' => $doc->type_code ?: 'PR',
                            'rev' => (!empty($doc->rev) && $doc->rev !== '-') ? $doc->rev : ((!empty($doc->current_version) && $doc->current_version !== '-') ? $doc->current_version : '00'),
                            'effective_date' => $doc->effective_date,
                            'thai_date' => $doc->thai_date,
                            'dept' => $doc->department ?: $doc->dept,
                            'dept_code' => $doc->dept_code ?: 'dcc',
                            'badge' => $doc->badge ?: 'primary',
                            'status' => $doc->status ?: 'ขึ้นทะเบียนแล้ว',
                            'author' => $doc->author,
                            'approver' => $doc->approver,
                            'standard' => $doc->standard ?: 'ISO 9001:2026',
                            'pages' => $doc->pages ?: 1,
                            'file_name' => $doc->file_name,
                            'file_size' => $doc->file_size ?: '2.5 MB',
                            'file_url' => $resolvedPdfUrl ?: $rawUrl,
                            'has_real_pdf' => $hasRealPdf,
                            'has_uploaded_file' => $hasUploadedFile,
                            'file_ext' => $fileExt,
                            'description' => $doc->description ?: '',
                            'is_current_version' => $doc->is_current_version ?? 1,
                            'superseded_by_rev' => $doc->superseded_by_rev ?? null,
                            'superseded_by_dar' => $doc->superseded_by_dar ?? null,
                            'obsolete_date' => $doc->obsolete_date ?? null,
                            'cancellation_reason' => $doc->cancellation_reason ?? null,
                            'dar_no' => $doc->dar_no ?? null,
                            'created_at' => $doc->created_at ?? null,
                            'updated_at' => $doc->updated_at ?? null,
                        ];
                    })->toArray();
                }
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('getRegisteredDocuments DB error: ' . $e->getMessage());
        }

        return [];
    }

    /**
     * รายการข่าวสารและประกาศทั้งหมดของระบบ
     */
    public function getAllNews(): array
    {
        return $this->contentService->getAllNews();
    }

    /**
     * หน้าจอ "ขอทำการด้านเอกสาร (QCC Registration Dashboard)" ฝั่งหน้าบ้าน (Frontend)
     */
    public function darRegistration()
    {
        $stats = $this->darService->getStats();
        $nextDarNo = $this->darService->generateNextDarNo();
        $docTypes = DarService::getDocTypesSSMS01();
        $departments = DarService::getDepartmentsSSMS04();
        $actionTypes = DarService::getActionTypes();
        $registeredDocs = $this->getRegisteredDocuments();

        return view('content.front.dar-registration', compact('stats', 'nextDarNo', 'docTypes', 'departments', 'actionTypes', 'registeredDocs'));
    }

    /**
     * ดึงรหัสเอกสารถัดไปอัตโนมัติ (Auto-generate Next Sequence/Running Document Code)
     */
    public function getNextDocCode(Request $request)
    {
        $deptParam = trim($request->query('department', ''));
        $typeParam = trim($request->query('type', ''));

        if (empty($deptParam) || empty($typeParam)) {
            return response()->json([
                'success' => false,
                'message' => 'กรุณาระบุประเภทเอกสารและแผนก/หน่วยงานให้ครบถ้วนก่อนออกรหัสเอกสาร'
            ]);
        }

        // 1. แยก Department Code (รองรับทั้ง '[ICT] ...', 'ICT - ...', หรือ 'ICT')
        $deptCode = '';
        if (preg_match('/\[([A-Za-z0-9_-]+)\]/', $deptParam, $matches)) {
            $deptCode = strtoupper(trim($matches[1]));
        } elseif (preg_match('/^([A-Za-z0-9_-]+)\s*-/', $deptParam, $matches)) {
            $deptCode = strtoupper(trim($matches[1]));
        } elseif (!empty($deptParam)) {
            $deptCode = strtoupper(trim(explode(' ', $deptParam)[0]));
        }

        // 2. แยก Document Type Code ให้ได้เฉพาะตัวย่อมาตรฐาน (PR, WI, QM, FM, PO, SD, DC, JD, SOP, QF)
        $knownTypes = ['WI', 'PR', 'PO', 'QM', 'FM', 'SD', 'DC', 'JD', 'SOP', 'QF'];
        $typeCode = '';

        // ตรวจหาตัวย่อมาตรฐานก่อน
        foreach ($knownTypes as $kt) {
            if (preg_match('/\b' . $kt . '\b/i', $typeParam)) {
                $typeCode = $kt;
                break;
            }
        }

        // หากไม่พบในรายการตัวย่อมาตรฐาน ให้ดึงตัวย่อขนาด 2-4 ตัวอักษร
        if (empty($typeCode)) {
            if (preg_match('/\(([A-Za-z]{2,4})\)/', $typeParam, $matches)) {
                $typeCode = strtoupper(trim($matches[1]));
            } elseif (preg_match('/^([A-Za-z]{2,4})\b/', $typeParam, $matches)) {
                $typeCode = strtoupper(trim($matches[1]));
            }
        }

        // หากไม่สามารถระบุประเภทหรือแผนกได้ ห้ามออกรหัสเดาสุ่ม
        if (empty($typeCode) || ($typeCode !== 'QM' && empty($deptCode))) {
            return response()->json([
                'success' => false,
                'message' => 'กรุณาเลือกประเภทเอกสารและแผนก/หน่วยงานที่ถูกต้อง'
            ]);
        }

        // จัดรูปแบบคำนำหน้า (Prefix)
        if ($typeCode === 'QM') {
            $primaryPrefix = 'QM-';
            $patternPrefixes = ['QM-'];
        } else {
            $targetDept = $deptCode;
            $primaryPrefix = "{$typeCode}-{$targetDept}-";
            
            $deptAliases = [
                'ICT' => ['ICT', 'IT'],
                'IT' => ['ICT', 'IT'],
                'HA' => ['HA', 'HR'],
                'HR' => ['HA', 'HR'],
                'LPS-PD' => ['LPS-PD', 'PROD', 'PD'],
                'PROD' => ['PROD', 'LPS-PD', 'PD'],
                'LPS-EN' => ['LPS-EN', 'ENG', 'EN'],
                'ENG' => ['ENG', 'LPS-EN', 'EN'],
                'DCC' => ['DCC', 'DC'],
                'DC' => ['DCC', 'DC'],
                'QMES' => ['QMES', 'QM', 'MS'],
            ];

            $aliases = $deptAliases[$targetDept] ?? [$targetDept];
            $patternPrefixes = [];
            foreach ($aliases as $al) {
                $patternPrefixes[] = "{$al}-{$typeCode}-";
                $patternPrefixes[] = "{$typeCode}-{$al}-"; // e.g. FM-HR- or WI-ACC-
            }
            $patternPrefixes = array_unique($patternPrefixes);
        }

        // 3. รวบรวมรหัสเอกสารทั้งหมดที่มีอยู่ในระบบ
        $allCodes = [];
        try {
            $docCodes = \Illuminate\Support\Facades\DB::table('documents')
                ->whereNotNull('code')
                ->pluck('code')
                ->toArray();
            $allCodes = array_merge($allCodes, $docCodes);
        } catch (\Throwable $e) {}

        try {
            $darCodes = \Illuminate\Support\Facades\DB::table('dar_requests')
                ->whereNotNull('doc_code')
                ->pluck('doc_code')
                ->toArray();
            $allCodes = array_merge($allCodes, $darCodes);
        } catch (\Throwable $e) {}

        $masterDocs = $this->getRegisteredDocuments();
        foreach ($masterDocs as $md) {
            if (!empty($md['code'])) {
                $allCodes[] = $md['code'];
            }
        }

        $allCodes = array_unique(array_filter($allCodes));

        // 4. สแกนหาตัวเลขลำดับสูงสุด (Max Running Number)
        $maxNum = 0;
        foreach ($allCodes as $c) {
            $upperC = strtoupper(trim($c));
            foreach ($patternPrefixes as $pref) {
                $prefUpper = strtoupper($pref);
                if (str_starts_with($upperC, $prefUpper)) {
                    $remainder = substr($upperC, strlen($prefUpper));
                    if (preg_match('/^(\d+)/', $remainder, $m)) {
                        $num = (int)$m[1];
                        if ($num > $maxNum) {
                            $maxNum = $num;
                        }
                    }
                }
            }
        }

        $nextNum = $maxNum + 1;
        $formattedNum = str_pad($nextNum, 3, '0', STR_PAD_LEFT);
        $nextCode = $primaryPrefix . $formattedNum;

        return response()->json([
            'success' => true,
            'next_code' => $nextCode,
            'prefix' => $primaryPrefix,
            'current_max' => $maxNum,
            'next_number' => $nextNum,
            'department' => $deptCode,
            'doc_type' => $typeCode,
            'message' => "รหัสลำดับถัดไปคือ $nextCode (ลำดับปัจจุบันสูงสุด: $maxNum)"
        ]);
    }

    /**
     * ตรวจสอบรหัสเอกสารซ้ำแบบเรียลไทม์ (Check Duplicate Document Code)
     * รองรับทั้งการกรอกรหัสเดี่ยว, หลายรหัสคั่นด้วยเครื่องหมายจุลภาค (,), และตรวจสอบความซ้ำซ้อนในตัวเอง
     */
    public function checkDocCodeDuplicate(Request $request)
    {
        $rawCode = trim($request->query('code', ''));
        $reqType = trim($request->query('request_type', $request->query('requestType', 'new')));

        if (empty($rawCode)) {
            return response()->json([
                'exists' => false,
                'valid' => true,
                'message' => 'กรุณากรอกรหัสเอกสาร'
            ]);
        }

        // 1. แยกรายการรหัสกรณีผู้ใช้กรอกหลายรหัส (คั่นด้วย , หรือ ;)
        $codeTokens = array_filter(array_map('trim', preg_split('/[,;\n\r]+/', $rawCode)));
        if (empty($codeTokens)) {
            return response()->json(['exists' => false, 'valid' => true]);
        }

        // 2. ตรวจสอบการกรอกรหัสซ้ำกันเองภายในช่องที่กรอก (Self-duplicate)
        $normalizedTokens = [];
        $duplicatesInInput = [];
        foreach ($codeTokens as $token) {
            $norm = strtolower(str_replace([' ', '-', '_'], '', $token));
            if (isset($normalizedTokens[$norm])) {
                $duplicatesInInput[] = $token;
            } else {
                $normalizedTokens[$norm] = $token;
            }
        }

        if (!empty($duplicatesInInput)) {
            $dupList = implode(', ', array_unique($duplicatesInInput));
            return response()->json([
                'exists' => true,
                'is_self_duplicate' => true,
                'code' => $dupList,
                'message' => "พบการกรอกรหัสซ้ำกันเองในรายการ: '{$dupList}'",
                'status' => 'กรอกรหัสซ้ำกันในช่อง'
            ]);
        }

        // 3. ดึงรหัสเอกสารทั้งหมดใน Master List (ตาราง documents)
        $masterDocs = [];
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('documents')) {
                $dbDocs = \Illuminate\Support\Facades\DB::table('documents')
                    ->select('id', 'code', 'document_code', 'title', 'status', 'rev')
                    ->get();
                foreach ($dbDocs as $d) {
                    $c = $d->document_code ?: $d->code;
                    if (!empty($c)) {
                        $masterDocs[] = [
                            'code' => $c,
                            'title' => $d->title ?? '',
                            'status' => $d->status ?? 'ขึ้นทะเบียนแล้ว',
                            'rev' => $d->rev ?? '00'
                        ];
                    }
                }
            }
        } catch (\Throwable $e) {}

        foreach ($this->getRegisteredDocuments() as $doc) {
            if (!empty($doc['code'])) {
                $masterDocs[] = [
                    'code' => $doc['code'],
                    'title' => $doc['title'] ?? '',
                    'status' => $doc['status'] ?? 'ขึ้นทะเบียนแล้ว',
                    'rev' => $doc['rev'] ?? '00'
                ];
            }
        }

        // 4. ดึงคำขอ DAR ที่กำลังดำเนินการอยู่ (ตาราง dar_requests)
        $darRecords = [];
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('dar_requests')) {
                $dbDars = \Illuminate\Support\Facades\DB::table('dar_requests')
                    ->select('id', 'doc_code', 'doc_name', 'current_step', 'status')
                    ->get();
                foreach ($dbDars as $dar) {
                    if (!empty($dar->doc_code)) {
                        $darRecords[] = [
                            'doc_code' => $dar->doc_code,
                            'doc_name' => $dar->doc_name ?? '',
                            'current_step' => $dar->current_step ?? $dar->status ?? 'อยู่ระหว่างพิจารณา'
                        ];
                    }
                }
            }
        } catch (\Throwable $e) {}

        foreach ($this->darService->getAllRecords() as $rec) {
            if (!empty($rec['doc_code'])) {
                $darRecords[] = [
                    'doc_code' => $rec['doc_code'],
                    'doc_name' => $rec['doc_name'] ?? '',
                    'current_step' => $rec['current_step'] ?? 'อยู่ระหว่างพิจารณา'
                ];
            }
        }

        // 5. ตรวจสอบแต่ละรหัสที่ผู้ใช้กรอกว่าตรงกับในระบบหรือไม่
        $matchedMaster = [];
        $matchedDar = [];

        foreach ($codeTokens as $inputItem) {
            $cleanItem = strtolower(str_replace([' ', '-', '_'], '', $inputItem));

            // ตรวจกับ Master
            foreach ($masterDocs as $md) {
                $existingClean = strtolower(str_replace([' ', '-', '_'], '', $md['code'] ?? ''));
                if ($existingClean === $cleanItem) {
                    $matchedMaster[] = [
                        'input_code' => $inputItem,
                        'matched_code' => $md['code'],
                        'title' => $md['title'],
                        'status' => $md['status']
                    ];
                    break;
                }
            }

            // ตรวจกับ DAR
            foreach ($darRecords as $dr) {
                $darClean = strtolower(str_replace([' ', '-', '_'], '', $dr['doc_code'] ?? ''));
                if ($darClean === $cleanItem) {
                    $matchedDar[] = [
                        'input_code' => $inputItem,
                        'matched_code' => $dr['doc_code'],
                        'title' => $dr['doc_name'],
                        'step' => $dr['current_step']
                    ];
                    break;
                }
            }
        }

        // กรณีเป็นคำขอขึ้นทะเบียนใหม่ (New Document) -> หากพบใน Master หรือ DAR ถือว่า "ซ้ำ" ไม่สามารถใช้ได้
        if ($reqType === 'new') {
            if (!empty($matchedMaster)) {
                $first = $matchedMaster[0];
                $allMatched = implode(', ', array_unique(array_column($matchedMaster, 'matched_code')));
                return response()->json([
                    'exists' => true,
                    'source' => 'master',
                    'code' => $allMatched,
                    'doc_name' => $first['title'],
                    'status' => 'ขึ้นทะเบียนแล้วในระบบ (Master List)',
                    'message' => "รหัสเอกสาร '{$allMatched}' มีอยู่ในระบบแล้ว ({$first['title']})"
                ]);
            }

            if (!empty($matchedDar)) {
                $first = $matchedDar[0];
                $allMatched = implode(', ', array_unique(array_column($matchedDar, 'matched_code')));
                return response()->json([
                    'exists' => true,
                    'source' => 'dar',
                    'code' => $allMatched,
                    'doc_name' => $first['title'],
                    'status' => "กำลังดำเนินการ ({$first['step']})",
                    'message' => "รหัสเอกสาร '{$allMatched}' มีคำขอที่กำลังดำเนินการอยู่ ({$first['step']})"
                ]);
            }

            return response()->json([
                'exists' => false,
                'valid' => true,
                'code' => $rawCode,
                'message' => 'รหัสเอกสารนี้สามารถใช้งานได้ (ไม่ซ้ำในระบบ)'
            ]);
        }

        // กรณีเป็นคำขอแก้ไข (Revise) หรือขอยกเลิก (Cancel)
        // ต้องมีรหัสเอกสารนี้ในระบบเพื่อใช้อ้างอิง
        $foundCount = count($matchedMaster) + count($matchedDar);
        if ($foundCount > 0) {
            $first = !empty($matchedMaster) ? $matchedMaster[0] : $matchedDar[0];
            return response()->json([
                'exists' => false,
                'is_reference_found' => true,
                'code' => $first['matched_code'],
                'doc_name' => $first['title'],
                'status' => 'พบเอกสารเดิมในระบบ',
                'message' => "พบเอกสารเดิม '{$first['matched_code']}' ในระบบ ({$first['title']})"
            ]);
        } else {
            return response()->json([
                'exists' => false,
                'is_reference_found' => false,
                'code' => $rawCode,
                'message' => "ไม่พบรหัสเอกสารนี้ในระบบ กรุณาตรวจสอบรหัสเอกสารเดิมที่ต้องการแก้ไขหรือยกเลิก"
            ]);
        }
    }

    /**
     * บันทึกคำขอขึ้นทะเบียนเอกสารจากฝั่งหน้าบ้าน (Frontend Submit)
     */
    public function storeDarRegistration(Request $request)
    {
        $request->validate([
            'file_attachment' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,csv,txt,png,jpg,jpeg|max:20480',
            'attachments.*' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,csv,txt,png,jpg,jpeg|max:20480',
        ], [
            'file_attachment.mimes' => 'อนุญาตเฉพาะไฟล์นามสกุล pdf, doc, docx, xls, xlsx, ppt, pptx, csv, txt, png, jpg, jpeg เท่านั้น',
            'file_attachment.max' => 'ขนาดไฟล์ต้องไม่เกิน 20MB',
            'attachments.*.mimes' => 'อนุญาตเฉพาะไฟล์นามสกุล pdf, doc, docx, xls, xlsx, ppt, pptx, csv, txt, png, jpg, jpeg เท่านั้น',
            'attachments.*.max' => 'ขนาดไฟล์ต้องไม่เกิน 20MB',
        ]);

        // กำหนด action_type จาก requestType (New, Revise, Cancel) หรือ action_type
        $actionType = $request->input('action_type');
        if (empty($actionType)) {
            $reqType = $request->input('requestType', 'new');
            $typeMap = [
                'new' => 'ขอจัดทำเอกสารใหม่ (New Document)',
                'revise' => 'ขอแก้ไขเปลี่ยนแปลง (Revise Document)',
                'cancel' => 'ขอยกเลิกและทำลาย (Cancel Document)',
            ];
            $actionType = $typeMap[$reqType] ?? 'ขอจัดทำเอกสารใหม่';
        }

        // รองรับทั้งชื่อฟิลด์จากดีไซน์เดิมและดีไซน์ใหม่
        $docName = $request->input('doc_name') ?: $request->input('document_name', 'เอกสารที่ขอขึ้นทะเบียน');
        $docType = $request->input('doc_type') ?: $request->input('document_type', 'DC (Document Control)');
        $department = $request->input('department', 'HA / Document Controller');
        $docCode = $request->input('doc_code') ?: $request->input('related_qms_code') ?: $request->input('existing_doc');
        if (empty($docCode)) {
            $docCode = $docType . '-NEW';
        }
        $rawRev = $request->input('rev_no');
        $revNo = (!empty($rawRev) && $rawRev !== '-') ? $rawRev : ($request->input('requestType') === 'new' ? '00' : '01');
        $remark = $request->input('remark') ?: $request->input('reason_for_request') ?: $request->input('change_description') ?: 'ขอขึ้นทะเบียนเอกสาร';

        // ไฟล์แนบ (รองรับทั้ง file_attachment หรือ attachments[])
        $uploadedFile = $request->file('file_attachment');
        if (!$uploadedFile && $request->hasFile('attachments')) {
            $files = $request->file('attachments');
            $uploadedFile = is_array($files) ? ($files[0] ?? null) : $files;
        }

        $recordData = [
            'dar_no' => $request->input('dar_no'),
            'doc_type' => $docType,
            'department' => $department,
            'doc_code' => $docCode,
            'doc_name' => $docName,
            'rev_no' => $revNo,
            'action_type' => $actionType,
            'remark' => $remark,
            'plant' => $request->input('plant', 'สำนักงานใหญ่'),
            'target_effective_date' => $request->input('target_effective_date', date('Y-m-d', strtotime('+7 days'))),
            'change_description' => $request->input('change_description', ''),
        ];

        $newRecord = $this->darService->saveRegistration($recordData, $uploadedFile);

        return redirect()->route('front-dar-tracking')->with('success_dar', [
            'dar_no' => $newRecord['dar_no'],
            'doc_name' => $newRecord['doc_name'],
            'doc_code' => $newRecord['doc_code'],
            'message' => "บันทึกข้อมูลคำขอ DAR เรียบร้อยแล้ว! รหัสคำขอ: {$newRecord['dar_no']} ระบบได้ส่งแจ้งเตือนและส่งเข้าสู่ขั้นตอนที่ 1 แล้ว"
        ]);
    }

    /**
     * หน้าจอ "ติดตามสถานะคำขอ (DAR Tracking)" ฝั่งหน้าบ้าน (Frontend)
     * รวมเข้าสู่ศูนย์คำขอและอนุมัติ (Reviewer & Approval Center) ตามแนวทางแบบเบ็ดเสร็จ
     */
    public function darTracking(Request $request)
    {
        return redirect()->route('front-reviewer-approval', array_merge($request->query(), ['view' => 'my-requests']));
    }

    /**
     * 8. ศูนย์คำขอและอนุมัติเอกสารแบบบูรณาการ (Frontend Request & Approval Center)
     * รวม 2 มุมมองหลัก:
     * 1) รายการรอฉันพิจารณา / อนุมัติ (Reviewer & Approver Center) - 3 กลุ่มข้อมูล (DAR, เครื่องมือวัด, เอกสารที่เกี่ยวข้อง)
     * 2) ติดตามคำขอของฉัน (My DAR Tracking) - เฉพาะคำขอที่ตนเองเป็นผู้ยื่น พร้อมสายอนุมัติ 6 ขั้นตอน
     */
    public function reviewerApproval(Request $request)
    {
        // ตรวจสอบสถานะการเข้าสู่ระบบ (Authentication Check)
        if (!Auth::check()) {
            return redirect()->guest(url('/auth/login-basic?role=approver'));
        }

        $user = Auth::user();
        $userEmpCode = $user->emp_code ?? $user->username ?? '11668';
        $userName = $user->name ?? 'กิตติพัฒน์ มานุช';

        // ดึงเฉพาะคำขอของตัวเองสำหรับโหมด "ติดตามคำขอของฉัน"
        $myRequests = $this->darService->getMyRequests($userEmpCode, $userName);
        $myStats = $this->darService->getStats($myRequests);
        $docTypes = DarService::getDocTypesSSMS01();
        $departments = DarService::getDepartmentsSSMS04();
        $initialView = $request->query('view', 'approvals'); // 'approvals' หรือ 'my-requests'
        $allDarRecords = $this->darService->getAllRecords();
        $allCalibrationRecords = [];
        $allCalibrationRequests = [];
        $allDocuments = [];

        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('calibration_certificates')) {
                $allCalibrationRecords = \Illuminate\Support\Facades\DB::table('calibration_certificates')->orderBy('id', 'desc')->get()->map(fn($c) => (array)$c)->toArray();
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('reviewerApproval calibration error: ' . $e->getMessage());
        }

        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('calibration_requests')) {
                $allCalibrationRequests = \Illuminate\Support\Facades\DB::table('calibration_requests')->orderBy('id', 'desc')->get()->map(fn($r) => (array)$r)->toArray();
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('reviewerApproval calibration_requests error: ' . $e->getMessage());
        }

        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('documents')) {
                $allDocuments = \Illuminate\Support\Facades\DB::table('documents')->orderBy('id', 'desc')->get()->map(fn($d) => (array)$d)->toArray();
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('reviewerApproval documents error: ' . $e->getMessage());
        }

        return view('content.front.reviewer-approval', [
            'myRequests' => $myRequests,
            'myStats' => $myStats,
            'docTypes' => $docTypes,
            'departments' => $departments,
            'currentUser' => Auth::check() ? Auth::user() : null,
            'filterEmpCode' => $userEmpCode,
            'filterUserName' => $userName,
            'initialView' => $initialView,
            'allDarRecords' => $allDarRecords,
            'allCalibrationRecords' => $allCalibrationRecords,
            'allCalibrationRequests' => $allCalibrationRequests,
            'allDocuments' => $allDocuments,
        ]);
    }

    /**
     * 9. ปฏิทินแผนสอบเทียบประจำปี (Frontend Annual Calibration Schedule Calendar)
     * มาตรฐาน ISO 9001:2026 ข้อกำหนด 7.1.5 การติดตามและวัดผลทรัพยากร
     */
    public function calibrationCalendar(Request $request)
    {
        return view('content.front.calibration-calendar');
    }

    /**
     * 10. ศูนย์รับเรื่องร้องเรียนและข้อเสนอแนะ DCC Online (Frontend DCC Complaint & Suggestion Center)
     * ครอบคลุม:
     * - แจ้งเรื่องร้องเรียน: หัวข้อและรายละเอียดปัญหา
     * - ประเภทเรื่องร้องเรียน: บุคลากร, บริการ, ระบบ IT, การทำงาน, DCC Online, สถานที่
     * - แนบไฟล์หลักฐาน: รูปภาพ หรือเอกสาร
     * - ติดตามสถานะ: รอรับเรื่อง / กำลังดำเนินการ / แก้ไขแล้ว / ปิดเรื่อง
     * - มอบหมายผู้รับผิดชอบ: ส่งเรื่องให้แผนกที่เกี่ยวข้อง
     * - ประวัติการร้องเรียน: ดูรายการที่เคยแจ้ง
     * - แจ้งเตือนทาง Email: แจ้งเมื่อรับเรื่องหรือเปลี่ยนสถานะ
     */
    public function complaint(Request $request)
    {
        $complaints = $this->complaintService->getAllComplaints();
        $stats = $this->complaintService->getStats($complaints);
        $categories = ComplaintService::getCategories();
        $departments = ComplaintService::getDepartments();
        $statuses = ComplaintService::getStatuses();
        $currentUser = Auth::user();
        $initialView = $request->query('view', 'form'); // 'form' หรือ 'history'
        $emailLogs = $this->complaintService->getEmailLogs();

        return view('content.front.complaint', compact(
            'complaints',
            'stats',
            'categories',
            'departments',
            'statuses',
            'currentUser',
            'initialView',
            'emailLogs'
        ));
    }

    /**
     * บันทึกคำร้องเรียนใหม่
     */
    public function storeComplaint(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string',
            'evidence_files.*' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,txt,jpg,jpeg,png,gif,webp,zip|max:15360',
            'files.*' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,txt,jpg,jpeg,png,gif,webp,zip|max:15360',
        ], [
            'evidence_files.*.mimes' => 'ประเภทไฟล์แนบไม่ถูกต้อง อนุญาตเฉพาะไฟล์เอกสาร รูปภาพ และ ZIP เท่านั้น',
            'evidence_files.*.max' => 'ขนาดไฟล์ต้องไม่เกิน 15MB',
            'files.*.mimes' => 'ประเภทไฟล์แนบไม่ถูกต้อง อนุญาตเฉพาะไฟล์เอกสาร รูปภาพ และ ZIP เท่านั้น',
            'files.*.max' => 'ขนาดไฟล์ต้องไม่เกิน 15MB',
        ]);

        $uploadedFiles = [];
        if ($request->hasFile('evidence_files')) {
            $files = $request->file('evidence_files');
            if (is_array($files)) {
                $uploadedFiles = $files;
            } else {
                $uploadedFiles = [$files];
            }
        } elseif ($request->hasFile('files')) {
            $files = $request->file('files');
            $uploadedFiles = is_array($files) ? $files : [$files];
        }

        $newComplaint = $this->complaintService->saveComplaint($request->all(), $uploadedFiles);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'บันทึกเรื่องร้องเรียนเรียบร้อยแล้ว หมายเลขอ้างอิง ' . $newComplaint['ticket_no'],
                'data' => $newComplaint,
            ]);
        }

        return redirect()->route('front-complaint', ['view' => 'history'])->with('success_complaint', [
            'ticket_no' => $newComplaint['ticket_no'],
            'subject' => $newComplaint['subject'],
            'assigned_department' => $newComplaint['assigned_department'],
        ]);
    }

    /**
     * อัปเดตสถานะและข้อมูลการมอบหมายเรื่องร้องเรียน
     */
    public function updateComplaintStatus(Request $request, string $id)
    {
        if (!Auth::check()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'กรุณาเข้าสู่ระบบก่อนดำเนินการปรับสถานะข้อร้องเรียน'], 401);
            }
            return redirect()->route('login')->with('error', 'กรุณาเข้าสู่ระบบก่อนดำเนินการปรับสถานะข้อร้องเรียน');
        }

        $request->validate([
            'status' => 'required|string|in:pending,in_progress,resolved,closed',
        ]);

        $assignedDept = $request->input('assigned_department');
        $assignedPerson = $request->input('assigned_person');
        $resolutionNote = $request->input('resolution_note');
        $actionBy = $request->input('action_by');

        $updated = $this->complaintService->updateComplaintStatus(
            $id,
            $request->input('status'),
            $assignedDept,
            $assignedPerson,
            $resolutionNote,
            $actionBy
        );

        if (!$updated) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'ไม่พบข้อมูลเรื่องร้องเรียน'], 404);
            }
            return redirect()->back()->with('error', 'ไม่พบข้อมูลเรื่องร้องเรียน');
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'อัปเดตสถานะเรื่องร้องเรียนเรียบร้อยแล้ว',
                'data' => $updated,
            ]);
        }

        return redirect()->route('front-complaint', ['view' => 'history'])->with('success_status', 'อัปเดตสถานะเรียบร้อยแล้ว');
    }

    /**
     * API ดึงข้อมูลเรื่องร้องเรียนตาม Ticket สำหรับ Fast Track Lookup
     */
    public function complaintTicketApi(Request $request, string $ticket)
    {
        $item = $this->complaintService->getComplaintById($ticket);
        if (!$item) {
            return response()->json(['success' => false, 'message' => 'ไม่พบข้อมูลหมายเลข Ticket นี้'], 404);
        }
        return response()->json(['success' => true, 'data' => $item]);
    }
}
