<?php
header('Content-Type: application/json');
$data = file_get_contents('php://input');

$json_in = json_decode($data, true);

if ($json_in) {
    // Load current data to manage heartbeats
    $current_file = file_get_contents('server_data.json');
    $current_data = json_decode($current_file, true);
    $heartbeats = isset($current_data['heartbeats']) ? $current_data['heartbeats'] : [];

    // Log Out All Users Logic
    if (isset($json_in['reset_heartbeats']) && $json_in['reset_heartbeats'] === true) {
        $heartbeats = [];
    } else {
        // Update heartbeat for the current syncing user
        if (isset($json_in['sync_user'])) {
            $heartbeats[$json_in['sync_user']] = time();
        }

        // Remove users inactive for more than 60 seconds
        $now = time();
        $heartbeats = array_filter($heartbeats, function($ts) use ($now) {
            return ($now - $ts) < 60;
        });
    }

    $json_in['heartbeats'] = $heartbeats;

    if (file_put_contents('server_data.json', json_encode($json_in))) {
        echo json_encode([
            "status" => "success", 
            "message" => "Data synced.",
            "active_users" => count($heartbeats)
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Permission denied on server."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid data received."]);
}
?>