<?php
session_save_path(__DIR__ . '/../sessions');
session_start();
header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "Unauthorized"]);
    exit();
}

require '../db.php';
$user_id = $_SESSION['user_id'];
$action  = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'get') {
    $stmt = $conn->prepare("SELECT name, email, profile_pic FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    echo json_encode(["success" => true, "data" => $row]);
    exit();
}

if ($action === 'upload') {
    $imageData = $_POST['image'] ?? '';
    if (!$imageData) { echo json_encode(["success" => false, "message" => "No image received!"]); exit(); }

    $imageData = preg_replace('/^data:image\/\w+;base64,/', '', $imageData);
    $imageData = base64_decode($imageData);
    if (!$imageData) { echo json_encode(["success" => false, "message" => "Invalid image data!"]); exit(); }

    $uploadDir = __DIR__ . '/../uploads/profiles/';
    if (!file_exists($uploadDir)) { mkdir($uploadDir, 0777, true); }

    $filename   = 'profile_' . $user_id . '_' . time() . '.png';
    $filepath   = $uploadDir . $filename;
    $publicPath = 'uploads/profiles/' . $filename;

    // Delete old pic
    $stmt = $conn->prepare("SELECT profile_pic FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $old = $stmt->get_result()->fetch_assoc();
    if ($old && $old['profile_pic'] && file_exists(__DIR__ . '/../' . $old['profile_pic'])) {
        @unlink(__DIR__ . '/../' . $old['profile_pic']);
    }

    if (file_put_contents($filepath, $imageData)) {
        $stmt = $conn->prepare("UPDATE users SET profile_pic = ? WHERE id = ?");
        $stmt->bind_param("si", $publicPath, $user_id);
        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Profile picture updated!", "path" => $publicPath]);
        } else {
            echo json_encode(["success" => false, "message" => "DB update failed!"]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Failed to save image! Check uploads/profiles folder."]);
    }
    exit();
}

if ($action === 'remove') {
    $stmt = $conn->prepare("SELECT profile_pic FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $old = $stmt->get_result()->fetch_assoc();
    if ($old && $old['profile_pic'] && file_exists(__DIR__ . '/../' . $old['profile_pic'])) {
        @unlink(__DIR__ . '/../' . $old['profile_pic']);
    }
    $stmt = $conn->prepare("UPDATE users SET profile_pic = NULL WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Profile picture removed!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to remove!"]);
    }
    exit();
}

echo json_encode(["success" => false, "message" => "Invalid action!"]);
?>
