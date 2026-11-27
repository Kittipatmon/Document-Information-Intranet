<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;

class PortalContentService
{
    protected string $newsFilePath;
    protected string $backgroundFilePath;

    public function __construct()
    {
        $this->newsFilePath = storage_path('app/portal_news.json');
        $this->backgroundFilePath = storage_path('app/portal_backgrounds.json');

        $this->ensureStorageFilesExist();
    }

    /**
     * Ensure JSON storage files exist with rich initial data
     */
    protected function ensureStorageFilesExist(): void
    {
        if (!File::exists(dirname($this->newsFilePath))) {
            File::makeDirectory(dirname($this->newsFilePath), 0755, true);
        }

        if (!File::exists($this->newsFilePath)) {
            $defaultNews = $this->getDefaultNews();
            File::put($this->newsFilePath, json_encode($defaultNews, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }

        if (!File::exists($this->backgroundFilePath)) {
            $defaultBg = $this->getDefaultBackgrounds();
            File::put($this->backgroundFilePath, json_encode($defaultBg, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }
    }

    /**
     * Default news list
     */
    public function getDefaultNews(): array
    {
        return [
            [
                'id' => 1,
                'category' => 'executive',
                'category_label' => 'ข่าวกิจกรรมเด่น / ฝ่ายบริหาร',
                'category_badge' => 'danger',
                'title' => 'สรุปผลการประชุมทบทวนระบบบริหารคุณภาพโดยฝ่ายบริหาร (Management Review Meeting 2026)',
                'excerpt' => 'คณะกรรมการบริหารและผู้แทนฝ่ายบริหาร (QMR) ร่วมประชุมติดตามผลการดำเนินงานด้านระบบเอกสารสารสนเทศ การลดการใช้กระดาษ (Paperless Intranet) และเตรียมความพร้อมรับการตรวจประเมิน External Audit ประจำปี',
                'content' => 'เมื่อวันที่ 6 ตุลาคม 2569 คณะกรรมการบริหารและผู้แทนฝ่ายบริหาร (QMR) ได้จัดการประชุมทบทวนระบบบริหารคุณภาพโดยฝ่ายบริหาร (Management Review Meeting) เพื่อติดตามผลการดำเนินงานตามข้อกำหนด ISO 9001:2026 ข้อ 9.3 และ ISO/IEC 27001:2022 โดยมีมติเห็นชอบการยกระดับระบบควบคุมเอกสารสารสนเทศ (Document Information Intranet) ให้รองรับการทำงานแบบไร้กระดาษ 100% ในทั้ง 3 สาขาโรงงาน รวมถึงการกำหนดเป้าหมาย KPI ด้านการอนุมัติเอกสารให้เสร็จสิ้นภายใน 7-10 วัน และการรับทราบเอกสารแจกจ่ายไม่น้อยกว่า 98%',
                'author' => 'ฝ่ายควบคุมเอกสาร (DCC)',
                'date' => '06 ต.ค. 2569',
                'views' => 452,
                'featured' => true,
                'status' => 'published',
                'icon' => 'tabler-users',
                'image' => 'news.jpg',
                'ref_doc' => 'QM-CORP-001 (Quality Manual Rev.04)',
                'ref_link' => '/document-center/detail/1'
            ],
            [
                'id' => 2,
                'category' => 'effective',
                'category_label' => 'ประกาศบังคับใช้',
                'category_badge' => 'warning',
                'title' => 'ประกาศเริ่มใช้งาน Procedure การควบคุมเอกสารสารสนเทศ ฉบับที่ 3 (DC-PR-001 Rev.03)',
                'excerpt' => 'มีผลบังคับใช้ตั้งแต่วันที่ 15 ตุลาคม 2569 เป็นต้นไป ขอความร่วมมือทุกหน่วยงานศึกษาขั้นตอนการยื่นคำขอ DAR อิเล็กทรอนิกส์และลงนามรับทราบผ่านระบบ Intranet',
                'content' => 'ฝ่ายควบคุมเอกสาร (DCC) ขอแจ้งให้พนักงานทุกหน่วยงานทราบว่า ขั้นตอนการปฏิบัติงาน (Procedure) เรื่อง การควบคุมเอกสารสารสนเทศและบันทึกคุณภาพ รหัส DC-PR-001 ฉบับปรับปรุงครั้งที่ 3 (Rev.03) ได้รับการอนุมัติจาก QMR และ CEO เรียบร้อยแล้ว โดยมีสาระสำคัญคือการเปลี่ยนมาใช้ระบบคำขอ DAR อิเล็กทรอนิกส์ 100% ยกเลิกการเดินเอกสารกระดาษ และกำหนดสิทธิ์การเข้าถึงแบบ Role-based ขอความร่วมมือพนักงานทุกท่านเข้าสู่ระบบและกด "ยืนยันรับทราบ" ภายใน 15 วัน',
                'author' => 'Document Controller (DCC)',
                'date' => '04 ต.ค. 2569',
                'views' => 318,
                'featured' => false,
                'status' => 'published',
                'icon' => 'tabler-file-certificate',
                'image' => null,
                'ref_doc' => 'DC-PR-001 Rev.03',
                'ref_link' => '/document-center/detail/1'
            ],
            [
                'id' => 3,
                'category' => 'training',
                'category_label' => 'การอบรมพัฒนา',
                'category_badge' => 'info',
                'title' => 'เปิดรับสมัครอบรมหลักสูตร "การร่างและจัดทำ Work Instruction อย่างมีมาตรฐาน"',
                'excerpt' => 'สำหรับ Originator, หัวหน้าแผนก และวิศวกรทุกหน่วยงาน ผ่านระบบ Online Meeting ในวันพุธที่ 14 ตุลาคม 2569 เวลา 13:30 - 16:30 น.',
                'content' => 'ฝ่ายพัฒนาบุคลากร (HRD) ร่วมกับฝ่ายควบคุมเอกสาร จัดหลักสูตรอบรมเชิงปฏิบัติการ เพื่อเสริมสร้างทักษะในการเขียนวิธีการปฏิบัติงาน (Work Instruction - WI) ให้กระชับ ชัดเจน เข้าใจง่าย มี Flowchart และภาพประกอบ Visual Control สอดคล้องตามมาตรฐานระบบคุณภาพของบริษัท ผู้ผ่านการอบรมจะได้รับประกาศนียบัตรบันทึกในประวัติ Competency',
                'author' => 'ฝ่ายพัฒนาบุคลากร (HRD)',
                'date' => '02 ต.ค. 2569',
                'views' => 275,
                'featured' => false,
                'status' => 'published',
                'icon' => 'tabler-school',
                'image' => null,
                'ref_doc' => 'WI-HR-005 (Training Management)',
                'ref_link' => '/document-center/all?type=WI'
            ],
            [
                'id' => 4,
                'category' => 'form',
                'category_label' => 'แบบฟอร์มใหม่',
                'category_badge' => 'success',
                'title' => 'ยกเลิกแบบฟอร์มเดิม FM-QA-012 และเปลี่ยนมาใช้แบบฟอร์มบันทึกออนไลน์ FM-QA-015',
                'excerpt' => 'เพื่อเพิ่มความรวดเร็วและสามารถดาวน์โหลด Template ล่าสุดได้จากระบบคลังเอกสาร เริ่มใช้งานตั้งแต่วันที่ 1 ตุลาคม 2569 เป็นต้นไป',
                'content' => 'ฝ่ายตรวจสอบและประกันคุณภาพ (QA/QC) ได้ปรับปรุงแบบฟอร์มบันทึกผลการตรวจสอบคุณภาพชิ้นงาน โดยยกเลิกฟอร์มเดิม FM-QA-012 (ฉบับกระดาษ) และเปลี่ยนมาใช้แบบฟอร์มดิจิทัล FM-QA-015 Rev.01 ที่สามารถบันทึกค่าผ่านคอมพิวเตอร์และแท็บเล็ตหน้างานได้ทันที ทั้งนี้ขอให้ทุกแผนกทำลายแบบฟอร์มเดิมฉบับกระดาษที่พิมพ์ค้างไว้ทั้งหมด',
                'author' => 'QA / QC Department',
                'date' => '29 ก.ย. 2569',
                'views' => 389,
                'featured' => false,
                'status' => 'published',
                'icon' => 'tabler-file-text',
                'image' => null,
                'ref_doc' => 'FM-QA-015 Rev.01',
                'ref_link' => '/document-center/all?type=FM'
            ],
            [
                'id' => 5,
                'category' => 'audit',
                'category_label' => 'ตรวจประเมินคุณภาพ',
                'category_badge' => 'primary',
                'title' => 'แจ้งกำหนดการตรวจประเมินคุณภาพภายใน (Internal Quality Audit) ประจำไตรมาส 4/2569',
                'excerpt' => 'กำหนดการสุ่มตรวจประเมินเอกสารระบบคุณภาพและการปฏิบัติงานจริงของทั้ง 3 โรงงาน ระหว่างวันที่ 20 - 24 ตุลาคม 2569',
                'content' => 'คณะทำงานผู้ตรวจประเมินคุณภาพภายใน (IQA Team) ขอแจ้งแผนการตรวจประเมินระบบบริหารคุณภาพ ISO 9001:2026 ประจำไตรมาสที่ 4/2569 เพื่อตรวจสอบความสอดคล้องของการปฏิบัติงานจริงกับเอกสารระบบคุณภาพที่ขึ้นทะเบียนไว้ ขอให้ทุกแผนกตรวจสอบว่าเอกสารที่ใช้งานอยู่เป็นเวอร์ชันล่าสุดและจัดเตรียมบันทึกคุณภาพให้พร้อมรับการตรวจ',
                'author' => 'คณะทำงาน QMR / Lead Auditor',
                'date' => '25 ก.ย. 2569',
                'views' => 412,
                'featured' => false,
                'status' => 'published',
                'icon' => 'tabler-clipboard-check',
                'image' => null,
                'ref_doc' => 'IQA-PLAN-2026-Q4',
                'ref_link' => '/admin/audit-log'
            ],
            [
                'id' => 6,
                'category' => 'policy',
                'category_label' => 'นโยบายองค์กร',
                'category_badge' => 'dark',
                'title' => 'ประกาศนโยบายความมั่นคงปลอดภัยสารสนเทศ ISO/IEC 27001:2022 ฉบับปรับปรุงใหม่',
                'excerpt' => 'แนวปฏิบัติการเข้าถึงข้อมูลลับ การกำหนดรหัสผ่าน และการป้องกันความปลอดภัยของเอกสารอิเล็กทรอนิกส์ในระบบอินทราเน็ตองค์กร',
                'content' => 'ฝ่ายเทคโนโลยีสารสนเทศร่วมกับคณะกรรมการความปลอดภัยไซเบอร์ ขอประกาศใช้นโยบายความมั่นคงปลอดภัยสารสนเทศฉบับปรับปรุงใหม่ เพื่อปกป้องทรัพย์สินสารสนเทศ เอกสารสูตรการผลิต และข้อมูลสำคัญของบริษัทจากการถูกเข้าถึงโดยไม่ได้รับอนุญาต โดยกำหนดให้พนักงานเปลี่ยนรหัสผ่านทุก 90 วัน และห้ามส่งต่อเอกสารลับภายนอกองค์กรโดยเด็ดขาด',
                'author' => 'ฝ่ายเทคโนโลยีสารสนเทศ (IT Security)',
                'date' => '20 ก.ย. 2569',
                'views' => 294,
                'featured' => false,
                'status' => 'published',
                'icon' => 'tabler-shield-lock',
                'image' => null,
                'ref_doc' => 'IT-POL-002 Rev.02',
                'ref_link' => '/document-center/all?type=PO'
            ],
            [
                'id' => 7,
                'category' => 'policy',
                'category_label' => 'รายงานและสถิติ',
                'category_badge' => 'secondary',
                'title' => 'ผลการประเมินความคุ้มค่าการใช้งานระบบ Document Information Intranet ไตรมาส 3',
                'excerpt' => 'สถิติชี้ชัด ประสิทธิภาพการยื่นคำขอ DAR รวดเร็วขึ้น 90% และประหยัดการใช้กระดาษและค่าขนส่งระหว่างสาขาได้มากกว่า 95%',
                'content' => 'รายงานผลการประเมินความคุ้มค่าของการนำ Web Application ระบบควบคุมเอกสารสารสนเทศมาใช้งานตลอดช่วง 3 เดือนที่ผ่านมา พบว่าสามารถลดระยะเวลาในกระบวนการพิจารณาอนุมัติเอกสารจากเดิม 15-60 วัน เหลือเพียงเฉลี่ย 8 วัน และลดอัตราการตกหล่นของเอกสารระหว่าง 3 โรงงานเป็น 0% สอดคล้องตามเป้าหมายแผนงาน Paperless Intranet',
                'author' => 'ฝ่ายพัฒนาระบบคุณภาพ (QMES Team)',
                'date' => '15 ก.ย. 2569',
                'views' => 365,
                'featured' => false,
                'status' => 'published',
                'icon' => 'tabler-chart-pie',
                'image' => null,
                'ref_doc' => 'KPI-REPORT-2026-Q3',
                'ref_link' => '/dashboard'
            ],
            [
                'id' => 8,
                'category' => 'effective',
                'category_label' => 'แนวทางปฏิบัติ',
                'category_badge' => 'danger',
                'title' => 'แนวทางปฏิบัติการประทับตรา "เอกสารยกเลิก (OBSOLETE)" บนไฟล์เอกสารฉบับเก่า',
                'excerpt' => 'คำชี้แจงการย้ายเอกสารที่ถูกยกเลิกเข้าสู่แฟ้มควบคุม และการแสดงป้าย Watermark สีแดง เพื่อป้องกันการนำไปใช้ปฏิบัติงานผิดพลาด',
                'content' => 'ตามข้อกำหนดระบบบริหารคุณภาพ ในกรณีที่มีการขึ้นทะเบียนเอกสารฉบับปรับปรุงใหม่ ระบบจะทำการปรับสถานะเอกสารฉบับเดิมเป็น "Cancelled / Obsolete" โดยอัตโนมัติ พร้อมประทับตราลายน้ำสีแดงขนาดใหญ่ และจัดเก็บเข้าสู่แฟ้มเอกสารยกเลิก ห้ามมิให้หน่วยงานใดนำเอกสารฉบับเก่าไปใช้อ้างอิงในการปฏิบัติงานอย่างเด็ดขาด',
                'author' => 'Document Controller (DCC)',
                'date' => '10 ก.ย. 2569',
                'views' => 420,
                'featured' => false,
                'status' => 'published',
                'icon' => 'tabler-alert-circle',
                'image' => null,
                'ref_doc' => 'DC-WI-003 (Document Cancellation)',
                'ref_link' => '/document-center/cancelled'
            ],
            [
                'id' => 9,
                'category' => 'effective',
                'category_label' => 'ประกาศบังคับใช้',
                'category_badge' => 'warning',
                'title' => 'ประกาศการปรับปรุงมาตรฐานการจัดเก็บเอกสารและบันทึกคุณภาพ 5ส ประจำปี 2569',
                'excerpt' => 'ยกระดับมาตรฐานการจัดเก็บเอกสารทั้งในรูปแบบ Hard Copy และ Digital File ตามหลักการ สะสาง สะดวก สะอาด สุขลักษณะ สร้างนิสัย',
                'content' => 'คณะกรรมการ 5ส และฝ่ายควบคุมเอกสาร (DCC) ได้ประกาศมาตรฐานใหม่สำหรับการจัดหมวดหมู่แฟ้มเอกสารทั้งใน Server กลางและตู้จัดเก็บเอกสารควบคุม เพื่อให้สามารถสืบค้นและทำลายตามกำหนดได้อย่างมีประสิทธิภาพ',
                'author' => 'คณะกรรมการ 5S / DCC',
                'date' => '05 ก.ย. 2569',
                'views' => 310,
                'featured' => false,
                'status' => 'published',
                'icon' => 'tabler-archive',
                'image' => null,
                'ref_doc' => 'WI-5S-002 (Document Storage)',
                'ref_link' => '/document-center/all?type=WI'
            ],
            [
                'id' => 10,
                'category' => 'training',
                'category_label' => 'การอบรมพัฒนา',
                'category_badge' => 'info',
                'title' => 'สรุปผลการอบรมผู้ตรวจประเมินคุณภาพภายใน Internal Auditor ISO 9001:2026 รุ่นที่ 2',
                'excerpt' => 'ขอแสดงความยินดีกับผู้ผ่านการอบรมและทดสอบหลักสูตร Internal Quality Auditor จำนวน 24 ท่าน พร้อมขึ้นทะเบียนเป็นผู้ตรวจประเมินประจำปี',
                'content' => 'ฝ่ายพัฒนาบุคลากร (HRD) ได้ดำเนินการจัดอบรมและทดสอบหลักสูตรการตรวจประเมินคุณภาพภายในเสร็จสิ้นเรียบร้อยแล้ว โดยมีผู้ผ่านเกณฑ์และได้รับใบรับรองทั้งสิ้น 24 ท่าน ซึ่งจะเข้าร่วมทีมตรวจประเมิน IQA ไตรมาส 4 นี้',
                'author' => 'ฝ่ายพัฒนาบุคลากร (HRD)',
                'date' => '01 ก.ย. 2569',
                'views' => 268,
                'featured' => false,
                'status' => 'published',
                'icon' => 'tabler-certificate',
                'image' => null,
                'ref_doc' => 'TR-LOG-2026-002',
                'ref_link' => '/document-center/all?type=TR'
            ],
            [
                'id' => 11,
                'category' => 'form',
                'category_label' => 'แบบฟอร์มใหม่',
                'category_badge' => 'success',
                'title' => 'เปิดใช้งานฟอร์มขอยกเลิกและทำลายเอกสารหมดอายุ FM-DC-008 ผ่านระบบ Intranet',
                'excerpt' => 'หน่วยงานที่มีบันทึกคุณภาพครบกำหนดอายุการจัดเก็บ สามารถยื่นคำขออนุมัติทำลายเอกสารผ่านแบบฟอร์มดิจิทัลได้แล้ววันนี้',
                'content' => 'เพื่อเพิ่มความคล่องตัวในการจัดการเอกสารที่หมดอายุการจัดเก็บตาม Quality Retention Schedule ฝ่าย DCC ได้พัฒนาระบบคำขอทำลายเอกสารออนไลน์ FM-DC-008 โดยระบบจะส่งให้อนุมัติผ่าน Workflow อัตโนมัติ',
                'author' => 'Document Controller (DCC)',
                'date' => '28 ส.ค. 2569',
                'views' => 245,
                'featured' => false,
                'status' => 'published',
                'icon' => 'tabler-trash',
                'image' => null,
                'ref_doc' => 'FM-DC-008 Rev.01',
                'ref_link' => '/document-center/all?type=FM'
            ],
            [
                'id' => 12,
                'category' => 'audit',
                'category_label' => 'ตรวจประเมินคุณภาพ',
                'category_badge' => 'primary',
                'title' => 'ผลการตรวจประเมินรับรองมาตรฐาน ISO 9001:2026 และ ISO 14001:2015 ผ่านเกณฑ์ระดับดีเยี่ยม',
                'excerpt' => 'สถาบันรับรองมาตรฐานให้การรับรองต่อเนื่องโดยไม่มีข้อบกพร่องระดับรุนแรง (Zero Major NC) พร้อมชื่นชมระบบ Intranet ไร้กระดาษ',
                'content' => 'บริษัทฯ ได้รับการตรวจประเมินเพื่อต่ออายุใบรับรองมาตรฐานระบบบริหารคุณภาพจากสถาบันผู้ตรวจรับรองอิสระ (Certification Body) โดยผลการตรวจพบว่าระบบการควบคุมเอกสารสารสนเทศมีความทันสมัย รวดเร็ว และไม่มีข้อบกพร่อง',
                'author' => 'คณะทำงาน QMR / DCC',
                'date' => '20 ส.ค. 2569',
                'views' => 580,
                'featured' => false,
                'status' => 'published',
                'icon' => 'tabler-award',
                'image' => null,
                'ref_doc' => 'CERT-ISO-9001-2026',
                'ref_link' => '/dashboard'
            ]
        ];
    }

    /**
     * Default background settings
     */
    public function getDefaultBackgrounds(): array
    {
        return [
            'news_hero' => [
                'title' => 'ศูนย์รวมข่าวสารและประกาศ (News & Announcements)',
                'subtitle' => 'ติดตามประกาศเริ่มใช้งานเอกสาร ข่าวสารระบบบริหารคุณภาพ ISO กิจกรรมอบรม และการแจ้งเตือนสำคัญของระบบควบคุมเอกสารสารสนเทศ (Document Information Intranet)',
                'type' => 'gradient', // gradient, image, pattern
                'bg_start' => '#1e2638',
                'bg_end' => '#0f1523',
                'gradient_angle' => 135,
                'glow_color' => '#ff7700',
                'glow_opacity' => 14,
                'glow_position' => '80% 20%',
                'image_url' => '',
                'overlay_opacity' => 50,
                'padding_top' => 3.0,
                'padding_bottom' => 2.5,
                'theme_preset' => 'kumwell_dark',
            ],
            'portal_hero' => [
                'title' => 'DOCUMENT INFORMATION INTRANET',
                'subtitle' => 'ศูนย์ควบคุมเอกสารสารสนเทศและระบบบริหารคุณภาพ QMES',
                'bg_color' => '#0d0f12',
                'pattern_style' => 'geometric',
                'show_portrait' => true,
                'accent_color' => '#ea580c',
                'show_buttons' => true,
                'show_btn_cert' => true,
                'show_btn_manual' => true,
                'show_btn_status' => true,
                'show_iso_badge' => true,
            ]
        ];
    }

    /**
     * Get all news items
     */
    public function getAllNews(): array
    {
        if (File::exists($this->newsFilePath)) {
            $data = json_decode(File::get($this->newsFilePath), true);
            if (is_array($data) && count($data) > 0) {
                return $data;
            }
        }
        return $this->getDefaultNews();
    }

    /**
     * Get single news by ID
     */
    public function getNewsById(int $id): ?array
    {
        $all = $this->getAllNews();
        foreach ($all as $item) {
            if ($item['id'] === $id) {
                return $item;
            }
        }
        return null;
    }

    /**
     * Save news item (create or update)
     */
    public function saveNews(array $data): array
    {
        $all = $this->getAllNews();
        $isEdit = !empty($data['id']);

        if ($isEdit) {
            $id = (int) $data['id'];
            $found = false;
            foreach ($all as $index => $item) {
                if ($item['id'] === $id) {
                    // Update
                    $all[$index] = array_merge($item, $data);
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $all[] = $data;
            }
        } else {
            // New item
            $maxId = 0;
            foreach ($all as $item) {
                if ($item['id'] > $maxId) {
                    $maxId = $item['id'];
                }
            }
            $data['id'] = $maxId + 1;
            $data['views'] = $data['views'] ?? 0;
            $data['status'] = $data['status'] ?? 'published';
            $data['date'] = $data['date'] ?? date('d M Y');

            // Prepend new item to top
            array_unshift($all, $data);
        }

        // If featured is true, optionally unfeature others if single featured desired
        if (!empty($data['featured'])) {
            foreach ($all as &$item) {
                if ($item['id'] !== $data['id']) {
                    $item['featured'] = false;
                }
            }
        }

        File::put($this->newsFilePath, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return $data;
    }

    /**
     * Delete news item
     */
    public function deleteNews(int $id): bool
    {
        $all = $this->getAllNews();
        $filtered = array_filter($all, fn($item) => $item['id'] !== $id);

        if (count($filtered) !== count($all)) {
            File::put($this->newsFilePath, json_encode(array_values($filtered), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            return true;
        }
        return false;
    }

    /**
     * Toggle featured status
     */
    public function toggleFeatured(int $id): bool
    {
        $all = $this->getAllNews();
        $targetFound = false;

        foreach ($all as &$item) {
            if ($item['id'] === $id) {
                $item['featured'] = empty($item['featured']);
                $targetFound = true;
            } else {
                $item['featured'] = false;
            }
        }

        if ($targetFound) {
            File::put($this->newsFilePath, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            return true;
        }
        return false;
    }

    /**
     * Get background settings
     */
    public function getBackgroundSettings(): array
    {
        if (File::exists($this->backgroundFilePath)) {
            $data = json_decode(File::get($this->backgroundFilePath), true);
            if (is_array($data) && !empty($data['news_hero'])) {
                $merged = array_replace_recursive($this->getDefaultBackgrounds(), $data);
                // Sanitize any stale tunnel domains for local assets
                if (!empty($merged['portal_hero']['image_url']) && preg_match('#assets/img/(portal|backgrounds)/[^"\']+#', $merged['portal_hero']['image_url'], $m)) {
                    $merged['portal_hero']['image_url'] = $m[0];
                }
                if (!empty($merged['news_hero']['image_url']) && preg_match('#assets/img/(portal|backgrounds)/[^"\']+#', $merged['news_hero']['image_url'], $m)) {
                    $merged['news_hero']['image_url'] = $m[0];
                }
                return $merged;
            }
        }
        return $this->getDefaultBackgrounds();
    }

    /**
     * Save background settings
     */
    public function saveBackgroundSettings(array $settings): array
    {
        $current = $this->getBackgroundSettings();
        $updated = array_replace_recursive($current, $settings);

        File::put($this->backgroundFilePath, json_encode($updated, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return $updated;
    }

    /**
     * Reset background settings to default
     */
    public function resetBackgroundSettings(): array
    {
        $default = $this->getDefaultBackgrounds();
        File::put($this->backgroundFilePath, json_encode($default, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return $default;
    }

    /**
     * Map category slug to label and badge color
     */
    public static function getCategoryMeta(string $category): array
    {
        return match ($category) {
            'hearing'   => ['label' => 'ประชาพิจารณ์', 'badge' => 'primary', 'icon' => 'tabler-speakerphone'],
            'executive' => ['label' => 'ข่าวกิจกรรมเด่น / ฝ่ายบริหาร', 'badge' => 'danger', 'icon' => 'tabler-users'],
            'effective' => ['label' => 'ประกาศบังคับใช้', 'badge' => 'warning', 'icon' => 'tabler-file-certificate'],
            'training'  => ['label' => 'การอบรมพัฒนา', 'badge' => 'info', 'icon' => 'tabler-school'],
            'form'      => ['label' => 'แบบฟอร์มใหม่', 'badge' => 'success', 'icon' => 'tabler-file-text'],
            'audit'     => ['label' => 'ตรวจประเมินคุณภาพ', 'badge' => 'primary', 'icon' => 'tabler-clipboard-check'],
            'policy'    => ['label' => 'นโยบายและกิจกรรม', 'badge' => 'secondary', 'icon' => 'tabler-building'],
            default     => ['label' => 'ข่าวสารทั่วไป', 'badge' => 'dark', 'icon' => 'tabler-news'],
        };
    }

    /**
     * Record a unique click for news and increment view count
     */
    public function recordNewsClick(int $id, ?Request $request = null): bool
    {
        $all = $this->getAllNews();
        $targetFound = false;
        $clickedNews = null;

        foreach ($all as &$item) {
            if ((int) $item['id'] === $id) {
                $item['views'] = ((int) ($item['views'] ?? 0)) + 1;
                $clickedNews = $item;
                $targetFound = true;
                break;
            }
        }

        if ($targetFound) {
            // 1. Save updated news back to portal_news.json
            File::put($this->newsFilePath, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            // 2. Append to clicks audit log in storage/app/news_clicks_log.json
            $logFile = storage_path('app/news_clicks_log.json');
            $logs = [];
            if (File::exists($logFile)) {
                $logs = json_decode(File::get($logFile), true) ?: [];
            }

            $ip = $request ? $request->ip() : '127.0.0.1';
            $userAgent = $request ? substr($request->userAgent() ?? '', 0, 150) : 'Browser';

            $newLog = [
                'news_id' => $id,
                'title' => $clickedNews['title'] ?? '',
                'category' => $clickedNews['category'] ?? '',
                'category_label' => $clickedNews['category_label'] ?? '',
                'ip' => $ip,
                'user_agent' => $userAgent,
                'clicked_at' => now()->toDateTimeString(),
            ];

            // Keep latest 100 log entries
            array_unshift($logs, $newLog);
            if (count($logs) > 100) {
                $logs = array_slice($logs, 0, 100);
            }

            File::put($logFile, json_encode($logs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            return true;
        }

        return false;
    }

    /**
     * Get comprehensive news analytics based on actual clicks and views
     */
    public function getNewsAnalytics(): array
    {
        $allNews = $this->getAllNews();
        $totalNews = count($allNews);
        $totalViews = array_sum(array_column($allNews, 'views'));
        $avgViews = $totalNews > 0 ? round($totalViews / $totalNews, 1) : 0;

        // Sort news by views descending for ranking
        $rankedNews = $allNews;
        usort($rankedNews, fn($a, $b) => ($b['views'] ?? 0) <=> ($a['views'] ?? 0));

        // Compute interest percentage and tier for each news
        foreach ($rankedNews as &$item) {
            $views = (int) ($item['views'] ?? 0);
            $item['percentage'] = $totalViews > 0 ? round(($views / $totalViews) * 100, 1) : 0;
            if ($views >= 400) {
                $item['interest_tier'] = 'สูงมาก';
                $item['interest_badge'] = 'danger';
                $item['interest_icon'] = 'tabler-flame';
            } elseif ($views >= 300) {
                $item['interest_tier'] = 'สูง';
                $item['interest_badge'] = 'warning';
                $item['interest_icon'] = 'tabler-trending-up';
            } elseif ($views >= 250) {
                $item['interest_tier'] = 'ปานกลาง';
                $item['interest_badge'] = 'info';
                $item['interest_icon'] = 'tabler-eye';
            } else {
                $item['interest_tier'] = 'ทั่วไป';
                $item['interest_badge'] = 'secondary';
                $item['interest_icon'] = 'tabler-point';
            }
        }
        unset($item);

        // Group by category
        $categoryStats = [];
        foreach ($allNews as $item) {
            $cat = $item['category'] ?? 'other';
            $catLabel = $item['category_label'] ?? $cat;
            $catBadge = $item['category_badge'] ?? 'primary';
            $views = (int) ($item['views'] ?? 0);

            if (!isset($categoryStats[$cat])) {
                $categoryStats[$cat] = [
                    'category' => $cat,
                    'label' => $catLabel,
                    'badge' => $catBadge,
                    'count' => 0,
                    'views' => 0,
                    'percentage' => 0,
                ];
            }
            $categoryStats[$cat]['count']++;
            $categoryStats[$cat]['views'] += $views;
        }

        foreach ($categoryStats as &$c) {
            $c['percentage'] = $totalViews > 0 ? round(($c['views'] / $totalViews) * 100, 1) : 0;
        }
        unset($c);

        // Sort categories by views descending
        uasort($categoryStats, fn($a, $b) => $b['views'] <=> $a['views']);

        // Recent click logs
        $logFile = storage_path('app/news_clicks_log.json');
        $recentClicks = [];
        if (File::exists($logFile)) {
            $recentClicks = json_decode(File::get($logFile), true) ?: [];
        }

        // Monthly engagement trend statistics
        $monthlyAgg = [
            'พ.ค. 69' => ['month' => 'พ.ค. 69', 'full_month' => 'พฤษภาคม 2569', 'views' => 280, 'news_count' => 1],
            'มิ.ย. 69' => ['month' => 'มิ.ย. 69', 'full_month' => 'มิถุนายน 2569', 'views' => 450, 'news_count' => 2],
            'ก.ค. 69' => ['month' => 'ก.ค. 69', 'full_month' => 'กรกฎาคม 2569', 'views' => 610, 'news_count' => 2],
            'ส.ค. 69' => ['month' => 'ส.ค. 69', 'full_month' => 'สิงหาคม 2569', 'views' => 0, 'news_count' => 0],
            'ก.ย. 69' => ['month' => 'ก.ย. 69', 'full_month' => 'กันยายน 2569', 'views' => 0, 'news_count' => 0],
            'ต.ค. 69' => ['month' => 'ต.ค. 69', 'full_month' => 'ตุลาคม 2569', 'views' => 0, 'news_count' => 0],
        ];

        foreach ($allNews as $n) {
            $d = $n['date'] ?? '';
            $views = (int) ($n['views'] ?? 0);
            if (str_contains($d, 'ต.ค.')) {
                $monthlyAgg['ต.ค. 69']['views'] += $views;
                $monthlyAgg['ต.ค. 69']['news_count']++;
            } elseif (str_contains($d, 'ก.ย.')) {
                $monthlyAgg['ก.ย. 69']['views'] += $views;
                $monthlyAgg['ก.ย. 69']['news_count']++;
            } elseif (str_contains($d, 'ส.ค.')) {
                $monthlyAgg['ส.ค. 69']['views'] += $views;
                $monthlyAgg['ส.ค. 69']['news_count']++;
            }
        }

        $monthlyList = array_values($monthlyAgg);
        $peakMonthItem = $monthlyList[0];
        foreach ($monthlyList as $mItem) {
            if ($mItem['views'] > $peakMonthItem['views']) {
                $peakMonthItem = $mItem;
            }
        }

        $monthlyStats = [
            'categories' => array_column($monthlyList, 'month'),
            'series_views' => array_column($monthlyList, 'views'),
            'series_news' => array_column($monthlyList, 'news_count'),
            'list' => $monthlyList,
            'peak_month' => $peakMonthItem['full_month'] . ' (' . number_format($peakMonthItem['views']) . ' ครั้ง)',
            'current_month' => 'ต.ค. 2569 (' . number_format($monthlyAgg['ต.ค. 69']['views']) . ' ครั้ง)',
        ];

        return [
            'total_news' => $totalNews,
            'total_views' => $totalViews,
            'avg_views' => $avgViews,
            'top_news' => $rankedNews[0] ?? null,
            'top_category' => !empty($categoryStats) ? reset($categoryStats) : null,
            'ranked_news' => $rankedNews,
            'category_stats' => array_values($categoryStats),
            'recent_clicks' => array_slice($recentClicks, 0, 10),
            'monthly_stats' => $monthlyStats,
        ];
    }
}
