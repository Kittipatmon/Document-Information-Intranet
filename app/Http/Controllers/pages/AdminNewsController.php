<?php

namespace App\Http\Controllers\pages;

use App\Http\Controllers\Controller;
use App\Services\PortalContentService;
use Illuminate\Http\Request;

class AdminNewsController extends Controller
{
    protected PortalContentService $contentService;

    public function __construct(PortalContentService $contentService)
    {
        $this->contentService = $contentService;
    }

    /**
     * Display list of all news with filter & summary cards
     */
    public function index(Request $request)
    {
        $allNews = $this->contentService->getAllNews();
        $search = trim($request->input('q', ''));
        $category = $request->input('category', 'all');
        $status = $request->input('status', 'all');

        $filtered = array_filter($allNews, function ($item) use ($search, $category, $status) {
            // Category filter
            if ($category !== 'all' && ($item['category'] ?? '') !== $category) {
                return false;
            }
            // Status filter
            if ($status !== 'all' && ($item['status'] ?? 'published') !== $status) {
                return false;
            }
            // Search keyword
            if ($search !== '') {
                $kw = mb_strtolower($search);
                $title = mb_strtolower($item['title'] ?? '');
                $author = mb_strtolower($item['author'] ?? '');
                $excerpt = mb_strtolower($item['excerpt'] ?? '');
                $refDoc = mb_strtolower($item['ref_doc'] ?? '');
                return str_contains($title, $kw)
                    || str_contains($author, $kw)
                    || str_contains($excerpt, $kw)
                    || str_contains($refDoc, $kw);
            }
            return true;
        });

        // Summary statistics
        $stats = [
            'total' => count($allNews),
            'effective' => count(array_filter($allNews, fn($n) => ($n['category'] ?? '') === 'effective')),
            'featured' => count(array_filter($allNews, fn($n) => !empty($n['featured']))),
            'views' => array_sum(array_column($allNews, 'views')),
        ];

        // Detailed engagement analytics
        $analytics = $this->contentService->getNewsAnalytics();

        return view('content.admin.news.index', [
            'newsList' => array_values($filtered),
            'allCount' => count($allNews),
            'stats' => $stats,
            'search' => $search,
            'category' => $category,
            'status' => $status,
            'analytics' => $analytics,
        ]);
    }

    /**
     * Show create news page
     */
    public function create()
    {
        return view('content.admin.news.create');
    }

    /**
     * Store newly created news
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'author' => 'required|string|max:100',
            'excerpt' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ]);

        $data = $this->processNewsData($request);
        $data['views'] = 0;

        $saved = $this->contentService->saveNews($data);

        return redirect()->route('admin-news-index')
            ->with('success', 'เพิ่มข้อมูลข่าวสารและประกาศเรียบร้อยแล้ว');
    }

    /**
     * Show edit news page
     */
    public function edit($id)
    {
        $news = $this->contentService->getNewsById((int) $id);
        if (!$news) {
            return redirect()->route('admin-news-index')->with('error', 'ไม่พบข้อมูลข่าวสารที่ต้องการแก้ไข');
        }

        return view('content.admin.news.edit', compact('news'));
    }

    /**
     * Update existing news
     */
    public function update(Request $request, $id)
    {
        $existingNews = $this->contentService->getNewsById((int) $id);
        if (!$existingNews) {
            return redirect()->route('admin-news-index')->with('error', 'ไม่พบข้อมูลข่าวสารที่ต้องการแก้ไข');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'author' => 'required|string|max:100',
            'excerpt' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ]);

        $data = $this->processNewsData($request, $existingNews);
        $data['id'] = (int) $id;
        $data['views'] = $existingNews['views'] ?? 0;

        $this->contentService->saveNews($data);

        return redirect()->route('admin-news-edit', $id)
            ->with('success', 'แก้ไขและปรับปรุงข้อมูลข่าวสารเรียบร้อยแล้ว (สอดคล้องกับหน้าแสดงผลจริง)');
    }

    /**
     * Process request inputs, image upload, action buttons, and attachments
     */
    protected function processNewsData(Request $request, ?array $existingNews = null): array
    {
        $category = $request->input('category', 'effective');
        $catMeta = PortalContentService::getCategoryMeta($category);

        // Poster image handling
        $imageName = $existingNews['image'] ?? null;
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            if ($file->isValid()) {
                $ext = $file->getClientOriginalExtension();
                $filename = 'news_poster_' . time() . '_' . rand(100, 999) . '.' . $ext;
                $file->move(public_path('assets/img/portal'), $filename);
                $imageName = $filename;
            }
        } elseif ($request->filled('image_preset')) {
            $imageName = $request->input('image_preset');
        } elseif ($request->filled('image')) {
            $imageName = $request->input('image');
        }

        // Action buttons
        $showDocBtn = $request->has('show_doc_button') ? $request->boolean('show_doc_button') : true;
        $docBtnLabel = $request->input('doc_button_label', 'เอกสารและสิ่งที่เกี่ยวข้อง');
        $docBtnUrl = $request->input('doc_button_url', '#related-documents');

        $showMeetingBtn = $request->has('show_meeting_button') ? $request->boolean('show_meeting_button') : true;
        $meetingLabel = $request->input('meeting_label', 'ลิงก์สำหรับเข้าร่วมงานประชาพิจารณ์');
        $meetingLink = $request->input('meeting_link', null);

        // Process Related Documents
        $documents = [];
        if ($request->filled('documents_json')) {
            $decoded = json_decode($request->input('documents_json'), true);
            if (is_array($decoded)) {
                $documents = $decoded;
            }
        } else {
            $titles = $request->input('doc_title', []);
            $dates = $request->input('doc_date', []);
            $urls = $request->input('doc_url', []);
            $typePdfs = $request->input('doc_type_pdf', []);
            $typeDocs = $request->input('doc_type_doc', []);
            $typeLinks = $request->input('doc_type_link', []);

            if (is_array($titles)) {
                foreach ($titles as $idx => $title) {
                    $title = trim($title);
                    if ($title === '') continue;

                    $types = [];
                    if (!empty($typePdfs[$idx])) $types[] = 'pdf';
                    if (!empty($typeDocs[$idx])) $types[] = 'doc';
                    if (!empty($typeLinks[$idx])) $types[] = 'link';
                    if (empty($types)) $types = ['pdf'];

                    $url = $urls[$idx] ?? '#';

                    // Check if file uploaded for this row
                    if ($request->hasFile("doc_file.$idx")) {
                        $docFile = $request->file("doc_file.$idx");
                        if ($docFile->isValid()) {
                            $docFileName = 'doc_' . time() . '_' . $idx . '.' . $docFile->getClientOriginalExtension();
                            $targetDir = public_path('assets/docs/portal');
                            if (!file_exists($targetDir)) {
                                @mkdir($targetDir, 0755, true);
                            }
                            $docFile->move($targetDir, $docFileName);
                            $url = asset('assets/docs/portal/' . $docFileName);
                        }
                    }

                    $documents[] = [
                        'title' => $title,
                        'date'  => !empty($dates[$idx]) ? $dates[$idx] : date('d/m/Y'),
                        'types' => $types,
                        'url'   => $url,
                    ];
                }
            }
        }

        // If form explicitly cleared documents
        if ($request->input('documents_cleared') === '1') {
            $documents = [];
        } elseif (empty($documents) && !empty($existingNews['documents']) && !$request->has('doc_title')) {
            $documents = $existingNews['documents'];
        }

        return [
            'title'               => $request->input('title'),
            'category'            => $category,
            'category_label'      => $request->input('category_label', $catMeta['label']),
            'category_badge'      => $catMeta['badge'],
            'excerpt'             => $request->input('excerpt', ''),
            'content'             => $request->input('content', $request->input('excerpt', '')),
            'author'              => $request->input('author'),
            'date'                => $request->input('date', date('d M Y')),
            'featured'            => $request->boolean('featured', false),
            'status'              => $request->input('status', 'published'),
            'icon'                => $request->input('icon', $catMeta['icon']),
            'image'               => $imageName,
            'ref_doc'             => $request->input('ref_doc', null),
            'ref_link'            => $request->input('ref_link', null),
            'show_doc_button'     => $showDocBtn,
            'doc_button_label'    => $docBtnLabel,
            'doc_button_url'      => $docBtnUrl,
            'show_meeting_button' => $showMeetingBtn,
            'meeting_label'       => $meetingLabel,
            'meeting_link'        => $meetingLink,
            'documents'           => $documents,
        ];
    }

    /**
     * Delete news
     */
    public function destroy($id)
    {
        $deleted = $this->contentService->deleteNews((int) $id);
        if ($deleted) {
            return redirect()->route('admin-news-index')
                ->with('success', 'ลบข้อมูลข่าวสารเรียบร้อยแล้ว');
        }
        return redirect()->route('admin-news-index')
            ->with('error', 'ไม่สามารถลบข้อมูลข่าวสารได้');
    }

    /**
     * Toggle featured status
     */
    public function toggleFeatured($id)
    {
        $this->contentService->toggleFeatured((int) $id);
        return redirect()->back()->with('success', 'ปรับเปลี่ยนสถานะปักหมุดข่าวเด่นสำเร็จ');
    }
}
