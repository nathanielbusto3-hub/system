<?php

$json = file_get_contents('server_data.json');
if (!$json) die("No data found.");

$data = json_decode($json, true);
$token = $data['tg_config']['token'];
$chatId = $data['tg_config']['chat_id'];

if (isset($argv[1]) && $argv[1] == 'report') {
   
    $today = date('Y-m-d');
    $totalSales = 0;
    foreach ($data['orders'] as $order) {
        if (strpos($order['timestamp'], $today) === 0 && $order['status'] !== 'Returned') {
            $totalSales += $order['total'];
        }
    }
    
    $message = urlencode("<b>🔔 AUTOMATED AFTERNOON REPORT</b>\nRevenue today: ₱" . number_format($totalSales, 2));
    file_get_contents("https://api.telegram.org/bot$token/sendMessage?chat_id=$chatId&parse_mode=HTML&text=$message");
    echo "Report sent.";
}

if (isset($argv[1]) && $argv[1] == 'backup') {

    $backupName = "backups/backup_" . date('Y-m-d_H-i') . ".json";
    if (!is_dir('backups')) mkdir('backups');
    copy('server_data.json', $backupName);
    
    $message = urlencode("<b>💾 MIDNIGHT BACKUP COMPLETE</b>\nFile: $backupName");
    file_get_contents("https://api.telegram.org/bot$token/sendMessage?chat_id=$chatId&parse_mode=HTML&text=$message");
    echo "Backup saved locally.";
}
?>