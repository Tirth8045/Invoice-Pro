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

// ===== GET ALL PRODUCTS =====
if ($action === 'get') {
    $stmt = $conn->prepare("SELECT * FROM products WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    echo json_encode(["success" => true, "data" => $products]);
    exit();
}

// ===== ADD PRODUCT =====
if ($action === 'add') {
    $name     = trim($_POST['name']        ?? '');
    $price    = trim($_POST['price']       ?? '');
    $unit     = trim($_POST['unit']        ?? '');
    $quantity = intval($_POST['quantity']  ?? 0);
    $desc     = trim($_POST['description'] ?? '');

    if (!$name || !$price) {
        echo json_encode(["success" => false, "message" => "Name and price are required!"]);
        exit();
    }
    if (!is_numeric($price) || $price <= 0) {
        echo json_encode(["success" => false, "message" => "Enter valid price!"]);
        exit();
    }
    if ($quantity < 0) {
        echo json_encode(["success" => false, "message" => "Quantity cannot be negative!"]);
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO products (user_id, name, price, unit, quantity, description) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isdsis", $user_id, $name, $price, $unit, $quantity, $desc);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Product added!", "id" => $conn->insert_id]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to add product!"]);
    }
    exit();
}

// ===== EDIT PRODUCT =====
if ($action === 'edit') {
    $id       = intval($_POST['id']           ?? 0);
    $name     = trim($_POST['name']           ?? '');
    $price    = trim($_POST['price']          ?? '');
    $unit     = trim($_POST['unit']           ?? '');
    $quantity = intval($_POST['quantity']     ?? 0);
    $desc     = trim($_POST['description']    ?? '');

    if (!$id || !$name || !$price) {
        echo json_encode(["success" => false, "message" => "Name and price required!"]);
        exit();
    }
    if ($quantity < 0) {
        echo json_encode(["success" => false, "message" => "Quantity cannot be negative!"]);
        exit();
    }

    $stmt = $conn->prepare("UPDATE products SET name=?, price=?, unit=?, quantity=?, description=? WHERE id=? AND user_id=?");
    $stmt->bind_param("sdsisii", $name, $price, $unit, $quantity, $desc, $id, $user_id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Product updated!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to update!"]);
    }
    exit();
}

// ===== DELETE PRODUCT =====
if ($action === 'delete') {
    $id = intval($_POST['id'] ?? 0);
    if (!$id) {
        echo json_encode(["success" => false, "message" => "Invalid ID!"]);
        exit();
    }
    $stmt = $conn->prepare("DELETE FROM products WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $id, $user_id);
    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Product deleted!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to delete!"]);
    }
    exit();
}

echo json_encode(["success" => false, "message" => "Invalid action!"]);
?>
