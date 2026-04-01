<?php
session_save_path(__DIR__ . '/../sessions');
session_start();
header("Content-Type: application/json");

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "Unauthorized"]);
    exit();
}

require '../db.php';
$user_id = $_SESSION['user_id'];
$action  = $_POST['action'] ?? $_GET['action'] ?? '';

// ===== GET ALL CUSTOMERS =====
if ($action === 'get') {
    $stmt = $conn->prepare("SELECT * FROM customers WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $customers = [];
    while ($row = $result->fetch_assoc()) {
        $customers[] = $row;
    }
    echo json_encode(["success" => true, "data" => $customers]);
    exit();
}

// ===== ADD CUSTOMER =====
if ($action === 'add') {
    $name  = trim($_POST['name']  ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if (!$name || !$email || !$phone) {
        echo json_encode(["success" => false, "message" => "All fields required!"]);
        exit();
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["success" => false, "message" => "Invalid email!"]);
        exit();
    }
    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        echo json_encode(["success" => false, "message" => "Enter valid 10-digit phone!"]);
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO customers (user_id, name, email, phone) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $user_id, $name, $email, $phone);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Customer added!", "id" => $conn->insert_id]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to add customer!"]);
    }
    exit();
}

// ===== EDIT CUSTOMER =====
if ($action === 'edit') {
    $id    = intval($_POST['id']    ?? 0);
    $name  = trim($_POST['name']   ?? '');
    $email = trim($_POST['email']  ?? '');
    $phone = trim($_POST['phone']  ?? '');

    if (!$id || !$name || !$email || !$phone) {
        echo json_encode(["success" => false, "message" => "All fields required!"]);
        exit();
    }

    $stmt = $conn->prepare("UPDATE customers SET name=?, email=?, phone=? WHERE id=? AND user_id=?");
    $stmt->bind_param("sssii", $name, $email, $phone, $id, $user_id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Customer updated!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to update!"]);
    }
    exit();
}

// ===== DELETE CUSTOMER =====
if ($action === 'delete') {
    $id = intval($_POST['id'] ?? 0);

    if (!$id) {
        echo json_encode(["success" => false, "message" => "Invalid ID!"]);
        exit();
    }

    $stmt = $conn->prepare("DELETE FROM customers WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $id, $user_id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Customer deleted!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to delete!"]);
    }
    exit();
}

echo json_encode(["success" => false, "message" => "Invalid action!"]);
?>
