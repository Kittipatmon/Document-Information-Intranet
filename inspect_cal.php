<?php
$files = [
    'registration' => 'storage/app/calibration_registration_requests.json',
    'repair' => 'storage/app/calibration_repair_requests.json',
    'cancellation' => 'storage/app/calibration_cancellation_requests.json',
    'history' => 'storage/app/calibration_equipment_history.json',
];

foreach ($files as $type => $file) {
    if (file_exists($file)) {
        $data = json_decode(file_get_contents($file), true);
        $count = is_array($data) ? count($data) : 0;
        echo "{$type} ({$file}): {$count} items\n";
        if ($count > 0 && is_array($data)) {
            foreach (array_slice($data, 0, 3) as $item) {
                echo "  - " . ($item['request_no'] ?? $item['id'] ?? 'no-id') . " | " . ($item['equipment_name'] ?? '') . " | " . ($item['status'] ?? '') . "\n";
            }
        }
    } else {
        echo "{$type} ({$file}): NOT EXISTS\n";
    }
}
