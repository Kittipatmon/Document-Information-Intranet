<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CalibrationCertificate;

class CalibrationCertificateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'equipment_id' => 'ICG-68',
                'equipment_name' => 'Digital Multimeter 6.5 Digit',
                'department' => 'GR',
                'serial_number' => 'SN-2024-8891',
                'certificate_no' => 'SPR26090297-1',
                'calibration_date' => '2026-03-10',
                'due_date' => '2027-03-10',
                'certificate_file' => null,
                'status' => 'active',
                'recorded_by' => 'สมเกียรติ ยิ่งเจริญ',
                'notes' => 'สอบเทียบภายนอกโดยสถาบัน NIMT ผลผ่านเกณฑ์มาตรฐานทุกย่านวัด',
            ],
            [
                'equipment_id' => 'ICM-29',
                'equipment_name' => 'Micrometer 0-25mm (ความละเอียด 0.001mm)',
                'department' => 'MP',
                'serial_number' => '10017812',
                'certificate_no' => 'CER-2026-0419',
                'calibration_date' => '2026-04-12',
                'due_date' => '2027-04-12',
                'certificate_file' => null,
                'status' => 'active',
                'recorded_by' => 'วิชัย สุขสันต์',
                'notes' => 'สอบเทียบประจำปี ผลการตรวจวัดค่าความคลาดเคลื่อนอยู่ในเกณฑ์ที่ยอมรับได้',
            ],
            [
                'equipment_id' => 'EQ-LG-012',
                'equipment_name' => 'Dial Indicator 0-10mm',
                'department' => 'LG',
                'serial_number' => 'MIT-500-196',
                'certificate_no' => 'NIMT-26-8801',
                'calibration_date' => '2025-11-20',
                'due_date' => '2026-11-20',
                'certificate_file' => null,
                'status' => 'due_soon',
                'recorded_by' => 'ชานนท์ บุญมี',
                'notes' => 'ใกล้ครบกำหนดส่งสอบเทียบรอบถัดไป เตรียมออกใบขอสอบเทียบ',
            ],
            [
                'equipment_id' => 'EQ-LPS-005',
                'equipment_name' => 'Earth Ground Clamp Meter',
                'department' => 'LPS',
                'serial_number' => 'FLK-87V-99',
                'certificate_no' => 'CER-26-9042',
                'calibration_date' => '2025-10-25',
                'due_date' => '2026-10-25',
                'certificate_file' => null,
                'status' => 'repair',
                'recorded_by' => 'ภาณุภูมิ เด่นดวง',
                'notes' => 'ส่งซ่อมเปลี่ยนหัววัดและปรับเทียบค่าศูนย์ อยู่ระหว่างรอรับกลับจากศูนย์บริการ',
            ],
            [
                'equipment_id' => 'EQ-GM-044',
                'equipment_name' => 'Torque Wrench 10-50 N.m',
                'department' => 'GM',
                'serial_number' => 'STA-2023-41',
                'certificate_no' => 'SPR25101002-2',
                'calibration_date' => '2026-06-05',
                'due_date' => '2027-06-05',
                'certificate_file' => null,
                'status' => 'active',
                'recorded_by' => 'สมศักดิ์ ภักดี',
                'notes' => 'ตรวจเช็กค่าแรงบิดสม่ำเสมอพร้อมใบรับรองสถาบันมาตรวิทยา',
            ],
            [
                'equipment_id' => 'ICM-35',
                'equipment_name' => 'Vernier Caliper 0-150mm',
                'department' => 'QA',
                'serial_number' => 'SN-3091882',
                'certificate_no' => 'CER-2026-0520',
                'calibration_date' => '2026-05-18',
                'due_date' => '2027-05-18',
                'certificate_file' => null,
                'status' => 'active',
                'recorded_by' => 'กิตติพัฒน์ มานุช',
                'notes' => 'เครื่องมือวัดประจำห้อง Lab QA สอบเทียบครบถ้วน',
            ],
            [
                'equipment_id' => 'EQ-QC-001',
                'equipment_name' => 'Vernier Caliper 0-200mm',
                'department' => 'QC',
                'serial_number' => 'SN-7849120',
                'certificate_no' => 'CER-2025-1104',
                'calibration_date' => '2025-11-15',
                'due_date' => '2026-11-15',
                'certificate_file' => null,
                'status' => 'due_soon',
                'recorded_by' => 'สถาบันมาตรวิทยา (NIMT)',
                'notes' => 'เครื่องมือวัดสายการผลิตหลัก QC 1',
            ],
            [
                'equipment_id' => 'EQ-RD-018',
                'equipment_name' => 'High Voltage Tester 10kV',
                'department' => 'RD',
                'serial_number' => 'HV-9921-04',
                'certificate_no' => 'NIMT-26-1199',
                'calibration_date' => '2026-01-10',
                'due_date' => '2027-01-10',
                'certificate_file' => null,
                'status' => 'active',
                'recorded_by' => 'ปรีชา สิทธิโชค',
                'notes' => 'ใช้สำหรับทดสอบมาตรฐานผลิตภัณฑ์ R&D',
            ]
        ];

        foreach ($items as $data) {
            CalibrationCertificate::updateOrCreate(
                ['equipment_id' => $data['equipment_id']],
                $data
            );
        }
    }
}
