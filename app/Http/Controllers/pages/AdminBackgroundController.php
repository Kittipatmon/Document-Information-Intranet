<?php

namespace App\Http\Controllers\pages;

use App\Http\Controllers\Controller;
use App\Services\PortalContentService;
use Illuminate\Http\Request;

class AdminBackgroundController extends Controller
{
    protected PortalContentService $contentService;

    public function __construct(PortalContentService $contentService)
    {
        $this->contentService = $contentService;
    }

    /**
     * Display background & banner settings page
     */
    public function index(Request $request)
    {
        $settings = $this->contentService->getBackgroundSettings();
        $tab = $request->input('tab', 'portal');

        return view('content.admin.backgrounds.index', [
            'settings' => $settings,
            'activeTab' => $tab,
        ]);
    }

    /**
     * Update background settings
     */
    public function update(Request $request)
    {
        $request->validate([
            'news_image_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif|max:10240',
            'portal_image_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif|max:10240',
        ], [
            'news_image_file.mimes' => 'อนุญาตเฉพาะไฟล์รูปภาพ (jpg, jpeg, png, webp, gif) เท่านั้น',
            'portal_image_file.mimes' => 'อนุญาตเฉพาะไฟล์รูปภาพ (jpg, jpeg, png, webp, gif) เท่านั้น',
        ]);

        $tab = $request->input('tab', 'news');

        if ($tab === 'news') {
            $imageUrl = $request->input('news_image_url', '');

            // Handle file upload
            if ($request->hasFile('news_image_file')) {
                $file = $request->file('news_image_file');
                if ($file->isValid()) {
                    $filename = 'news_bg_' . time() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('assets/img/backgrounds'), $filename);
                    $imageUrl = 'assets/img/backgrounds/' . $filename;
                }
            } elseif ($request->filled('news_preset_image')) {
                $imageUrl = $request->input('news_preset_image');
            }

            if ($request->boolean('clear_news_image')) {
                $imageUrl = '';
            }

            if (!empty($imageUrl) && preg_match('#assets/img/(portal|backgrounds)/[^"\']+#', $imageUrl, $m)) {
                $imageUrl = $m[0];
            }

            $newsSettings = [
                'news_hero' => [
                    'title' => $request->input('news_title', 'ศูนย์รวมข่าวสารและประกาศ (News & Announcements)'),
                    'subtitle' => $request->input('news_subtitle', 'ติดตามประกาศเริ่มใช้งานเอกสาร ข่าวสารระบบบริหารคุณภาพ ISO กิจกรรมอบรม และการแจ้งเตือนสำคัญของระบบควบคุมเอกสารสารสนเทศ (Document Information Intranet)'),
                    'type' => !empty($imageUrl) ? 'image' : $request->input('news_bg_type', 'gradient'),
                    'bg_start' => $request->input('news_bg_start', '#1e2638'),
                    'bg_end' => $request->input('news_bg_end', '#0f1523'),
                    'gradient_angle' => (int) $request->input('news_gradient_angle', 135),
                    'glow_color' => $request->input('news_glow_color', '#ff7700'),
                    'glow_opacity' => (int) $request->input('news_glow_opacity', 14),
                    'glow_position' => $request->input('news_glow_position', '80% 20%'),
                    'image_url' => $imageUrl,
                    'overlay_opacity' => (int) $request->input('news_overlay_opacity', 65),
                    'padding_top' => (float) $request->input('news_padding_top', 3.0),
                    'padding_bottom' => (float) $request->input('news_padding_bottom', 2.5),
                    'theme_preset' => $request->input('news_preset', 'custom'),
                ]
            ];
            $this->contentService->saveBackgroundSettings($newsSettings);
            return redirect()->route('admin-backgrounds-index', ['tab' => 'news'])
                ->with('success', 'บันทึกการตั้งค่าพื้นหลังหน้าข่าวสารและประกาศเรียบร้อยแล้ว');
        }

        if ($tab === 'portal') {
            $portalImageUrl = $request->input('portal_image_url', '');

            // Handle file upload for portal
            if ($request->hasFile('portal_image_file')) {
                $file = $request->file('portal_image_file');
                if ($file->isValid()) {
                    $filename = 'portal_bg_' . time() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('assets/img/backgrounds'), $filename);
                    $portalImageUrl = 'assets/img/backgrounds/' . $filename;
                }
            } elseif ($request->filled('portal_preset_image')) {
                $preset = $request->input('portal_preset_image');
                $portalImageUrl = $preset;
            }

            if ($request->boolean('clear_portal_image')) {
                $portalImageUrl = '';
            }

            // Normalize: If it's a local assets path, keep as clean relative path to avoid broken tunnel URLs
            if (!empty($portalImageUrl) && preg_match('#assets/img/(portal|backgrounds)/[^"\']+#', $portalImageUrl, $m)) {
                $portalImageUrl = $m[0];
            }

            $showButtons = $request->has('portal_form_submitted')
                ? $request->boolean('portal_show_buttons')
                : true;
            $showBtnCert = $request->has('portal_form_submitted')
                ? $request->boolean('portal_show_btn_cert')
                : true;
            $showBtnManual = $request->has('portal_form_submitted')
                ? $request->boolean('portal_show_btn_manual')
                : true;
            $showBtnStatus = $request->has('portal_form_submitted')
                ? $request->boolean('portal_show_btn_status')
                : true;
            $showIsoBadge = $request->has('portal_form_submitted')
                ? $request->boolean('portal_show_iso_badge')
                : true;

            $portalSettings = [
                'portal_hero' => [
                    'title' => $request->input('portal_title', 'DOCUMENT INFORMATION INTRANET'),
                    'subtitle' => $request->input('portal_subtitle', 'ศูนย์ควบคุมเอกสารสารสนเทศและระบบบริหารคุณภาพ QMES'),
                    'bg_color' => $request->input('portal_bg_color', '#031429'),
                    'pattern_style' => $request->input('portal_pattern_style', 'geometric'),
                    'show_portrait' => $request->boolean('portal_show_portrait', true),
                    'accent_color' => $request->input('portal_accent_color', '#ea580c'),
                    'image_url' => $portalImageUrl,
                    'overlay_opacity' => (int) $request->input('portal_overlay_opacity', 70),
                    'show_buttons' => $showButtons,
                    'show_btn_cert' => $showBtnCert,
                    'show_btn_manual' => $showBtnManual,
                    'show_btn_status' => $showBtnStatus,
                    'show_iso_badge' => $showIsoBadge,
                ]
            ];
            $this->contentService->saveBackgroundSettings($portalSettings);
            return redirect()->route('admin-backgrounds-index', ['tab' => 'portal'])
                ->with('success', 'บันทึกการตั้งค่าพื้นหลังหน้าหลักพอร์ทัลเรียบร้อยแล้ว');
        }

        return redirect()->route('admin-backgrounds-index')->with('success', 'บันทึกข้อมูลเรียบร้อยแล้ว');
    }

    /**
     * Reset background settings to default
     */
    public function reset()
    {
        $this->contentService->resetBackgroundSettings();
        return redirect()->route('admin-backgrounds-index')
            ->with('info', 'รีเซ็ตค่าพื้นหลังเป็นค่ามาตรฐานระบบเรียบร้อยแล้ว');
    }
}
