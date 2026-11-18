<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * ข้อมูลตารางแสดงชื่อแผนกและรหัสย่อของแต่ละหน่วยงาน เพื่อใช้สำหรับในการดำเนินงานด้านเอกสาร
     */
    public function run(): void
    {
        $departmentsData = [
            [
                'seq' => 1,
                'name' => 'Sale and Marketing Export',
                'name_th' => 'ฝ่ายขายและการตลาดต่างประเทศ',
                'code' => 'IB',
                'is_main' => true,
                'parent_code' => null,
            ],
            [
                'seq' => 2,
                'name' => 'Sale and Marketing Domestic',
                'name_th' => 'ฝ่ายขายและการตลาดในประเทศ',
                'code' => 'DB',
                'is_main' => true,
                'parent_code' => null,
            ],
            [
                'seq' => 3,
                'name' => 'System Solution',
                'name_th' => 'ฝ่ายระบบโซลูชัน',
                'code' => 'SS',
                'is_main' => true,
                'parent_code' => null,
            ],
            [
                'seq' => 4,
                'name' => 'Engineering Solution',
                'name_th' => 'ฝ่ายวิศวกรรมโซลูชัน',
                'code' => 'ES',
                'is_main' => true,
                'parent_code' => null,
            ],
            [
                'seq' => 5,
                'name' => 'Product Strategy',
                'name_th' => 'ฝ่ายกลยุทธ์ผลิตภัณฑ์',
                'code' => 'PS',
                'is_main' => true,
                'parent_code' => null,
            ],
            [
                'seq' => 6,
                'name' => 'Business Development',
                'name_th' => 'ฝ่ายพัฒนาธุรกิจ',
                'code' => 'BM',
                'is_main' => true,
                'parent_code' => null,
            ],
            [
                'seq' => 7,
                'name' => 'Corporate Communication',
                'name_th' => 'ฝ่ายสื่อสารองค์กร',
                'code' => 'CC',
                'is_main' => true,
                'parent_code' => null,
            ],
            [
                'seq' => 8,
                'name' => 'Corporate Strategy & Planning',
                'name_th' => 'ฝ่ายกลยุทธ์และวางแผนองค์กร',
                'code' => 'CSP',
                'is_main' => true,
                'parent_code' => null,
            ],
            [
                'seq' => 9,
                'name' => 'Accounting and Finance',
                'name_th' => 'ฝ่ายบัญชีและการเงิน',
                'code' => 'ACC',
                'is_main' => true,
                'parent_code' => null,
            ],
            [
                'seq' => 10,
                'name' => 'Administration',
                'name_th' => 'ฝ่ายบริหารงานทั่วไป / ธุรการ',
                'code' => 'PC',
                'is_main' => true,
                'parent_code' => null,
            ],
            // 11. Lightning Protection System
            [
                'seq' => 11,
                'name' => 'Lightning Protection System',
                'name_th' => 'สายงานระบบป้องกันฟ้าผ่า',
                'code' => 'LPS',
                'is_main' => true,
                'parent_code' => null,
                'children' => [
                    [
                        'seq' => 11,
                        'name' => 'Lightning Protection System Engineering Department',
                        'name_th' => 'แผนกวิศวกรรมระบบป้องกันฟ้าผ่า',
                        'code' => 'LPS-EN',
                    ],
                    [
                        'seq' => 11,
                        'name' => 'Lightning Protection System Production Department',
                        'name_th' => 'แผนกผลิตระบบป้องกันฟ้าผ่า',
                        'code' => 'LPS-PD',
                    ],
                    [
                        'seq' => 11,
                        'name' => 'Lightning Protection System Planning Department',
                        'name_th' => 'แผนกวางแผนระบบป้องกันฟ้าผ่า',
                        'code' => 'LPS-PN',
                    ],
                    [
                        'seq' => 11,
                        'name' => 'Lightning Protection System Quality Assurance Department',
                        'name_th' => 'แผนกประกันคุณภาพระบบป้องกันฟ้าผ่า',
                        'code' => 'LPS-QA',
                    ],
                ]
            ],
            // 12. Exothermic Welding System
            [
                'seq' => 12,
                'name' => 'Exothermic Welding System',
                'name_th' => 'สายงานระบบเชื่อมคายความร้อน',
                'code' => 'EXO',
                'is_main' => true,
                'parent_code' => null,
                'children' => [
                    [
                        'seq' => 12,
                        'name' => 'Metal Powder',
                        'name_th' => 'แผนกผงเชื่อมโลหะ (Metal Powder)',
                        'code' => 'MP',
                    ],
                    [
                        'seq' => 12,
                        'name' => 'Graphite Mould',
                        'name_th' => 'แผนกแม่พิมพ์กราไฟต์ (Graphite Mould)',
                        'code' => 'GM',
                    ],
                    [
                        'seq' => 12,
                        'name' => 'Mould Onetime',
                        'name_th' => 'แผนกแม่พิมพ์ครั้งเดียว (Mould Onetime)',
                        'code' => 'MO',
                    ],
                ]
            ],
            [
                'seq' => 13,
                'name' => 'Ground Rod',
                'name_th' => 'ฝ่ายแท่งกราวด์ (Ground Rod)',
                'code' => 'GR',
                'is_main' => true,
                'parent_code' => null,
            ],
            [
                'seq' => 14,
                'name' => 'Electronic Product',
                'name_th' => 'ฝ่ายผลิตภัณฑ์อิเล็กทรอนิกส์',
                'code' => 'EP',
                'is_main' => true,
                'parent_code' => null,
            ],
            [
                'seq' => 15,
                'name' => 'Plant and Maintenance',
                'name_th' => 'ฝ่ายซ่อมบำรุงและโรงงาน',
                'code' => 'MN',
                'is_main' => true,
                'parent_code' => null,
            ],
            // 16. Human Assets
            [
                'seq' => 16,
                'name' => 'Human Assets',
                'name_th' => 'ฝ่ายทรัพยากรมนุษย์ (Human Assets)',
                'code' => 'HA',
                'is_main' => true,
                'parent_code' => null,
                'children' => [
                    [
                        'seq' => 16,
                        'name' => 'Human Assets Management & Service Building',
                        'name_th' => 'แผนกจัดการทรัพยากรมนุษย์และบริการอาคาร',
                        'code' => 'HAMS',
                    ],
                ]
            ],
            [
                'seq' => 17,
                'name' => 'Information & Communication Technology',
                'name_th' => 'ฝ่ายเทคโนโลยีสารสนเทศและการสื่อสาร',
                'code' => 'ICT',
                'is_main' => true,
                'parent_code' => null,
            ],
            [
                'seq' => 18,
                'name' => 'Logistic',
                'name_th' => 'ฝ่ายโลจิสติกส์และการกระจายสินค้า',
                'code' => 'LG',
                'is_main' => true,
                'parent_code' => null,
            ],
            // 19. Quality Management, Environment And Safety
            [
                'seq' => 19,
                'name' => 'Quality Management, Environment And Safety',
                'name_th' => 'สายงานบริหารคุณภาพ สิ่งแวดล้อม และความปลอดภัย (QMES)',
                'code' => 'QMES',
                'is_main' => true,
                'parent_code' => null,
                'children' => [
                    [
                        'seq' => 19,
                        'name' => 'Quality Management Systems Section',
                        'name_th' => 'ส่วนงานระบบบริหารคุณภาพ (QMS)',
                        'code' => 'MS',
                    ],
                    [
                        'seq' => 19,
                        'name' => 'Environment And Safety Section',
                        'name_th' => 'ส่วนงานสิ่งแวดล้อมและความปลอดภัย (EHS)',
                        'code' => 'HAS',
                    ],
                    [
                        'seq' => 19,
                        'name' => 'Process Improvement Section',
                        'name_th' => 'ส่วนงานปรับปรุงกระบวนการ',
                        'code' => 'PI',
                    ],
                    [
                        'seq' => 19,
                        'name' => 'Internal Audit Section',
                        'name_th' => 'ส่วนงานตรวจประเมินภายใน',
                        'code' => 'IA',
                    ],
                ]
            ],
            [
                'seq' => 20,
                'name' => 'Testing Laboratory',
                'name_th' => 'ฝ่ายห้องปฏิบัติการทดสอบ (Testing Lab)',
                'code' => 'LAB',
                'is_main' => true,
                'parent_code' => null,
            ],
            [
                'seq' => 21,
                'name' => 'Research Planning and Innovation',
                'name_th' => 'ฝ่ายวางแผนวิจัยและนวัตกรรม',
                'code' => 'RI',
                'is_main' => true,
                'parent_code' => null,
            ],
            [
                'seq' => 22,
                'name' => 'Research and Innovation 1',
                'name_th' => 'ฝ่ายวิจัยและนวัตกรรม 1',
                'code' => 'I1',
                'is_main' => true,
                'parent_code' => null,
            ],
            [
                'seq' => 23,
                'name' => 'Research and Innovation 2',
                'name_th' => 'ฝ่ายวิจัยและนวัตกรรม 2',
                'code' => 'I2',
                'is_main' => true,
                'parent_code' => null,
            ],
            [
                'seq' => 24,
                'name' => 'Research and Innovation 3',
                'name_th' => 'ฝ่ายวิจัยและนวัตกรรม 3',
                'code' => 'I3',
                'is_main' => true,
                'parent_code' => null,
            ],
            [
                'seq' => 25,
                'name' => 'Research and Innovation 4',
                'name_th' => 'ฝ่ายวิจัยและนวัตกรรม 4',
                'code' => 'I4',
                'is_main' => true,
                'parent_code' => null,
            ],
            [
                'seq' => 26,
                'name' => 'Investor Relations',
                'name_th' => 'ฝ่ายนักลงทุนสัมพันธ์',
                'code' => 'IR',
                'is_main' => true,
                'parent_code' => null,
            ],
            [
                'seq' => 27,
                'name' => 'Legal Affairs',
                'name_th' => 'ฝ่ายกฎหมายและนิติกรรมสัญญา',
                'code' => 'LAW',
                'is_main' => true,
                'parent_code' => null,
            ],
        ];

        foreach ($departmentsData as $item) {
            $children = $item['children'] ?? [];
            unset($item['children']);

            $dept = Department::updateOrCreate(
                ['code' => $item['code']],
                [
                    'seq' => $item['seq'],
                    'name' => $item['name'],
                    'name_th' => $item['name_th'],
                    'parent_id' => null,
                    'parent_code' => null,
                    'is_main' => true,
                    'status' => 'active',
                ]
            );

            if (!empty($children)) {
                foreach ($children as $sub) {
                    Department::updateOrCreate(
                        ['code' => $sub['code']],
                        [
                            'seq' => $sub['seq'],
                            'name' => $sub['name'],
                            'name_th' => $sub['name_th'],
                            'parent_id' => $dept->id,
                            'parent_code' => $dept->code,
                            'is_main' => false,
                            'status' => 'active',
                        ]
                    );
                }
            }
        }
    }
}
