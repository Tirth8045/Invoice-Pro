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

// ===== GET ALL INVOICES =====
if ($action === 'get') {
    $stmt = $conn->prepare("
        SELECT i.*, c.name as customer_name
        FROM invoices i
        JOIN customers c ON i.customer_id = c.id
        WHERE i.user_id = ?
        ORDER BY i.created_at DESC
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $invoices = [];
    while ($row = $result->fetch_assoc()) {
        $itemStmt = $conn->prepare("SELECT * FROM invoice_items WHERE invoice_id = ?");
        $itemStmt->bind_param("i", $row['id']);
        $itemStmt->execute();
        $itemResult = $itemStmt->get_result();
        $items = [];
        while ($item = $itemResult->fetch_assoc()) {
            $items[] = $item;
        }
        $row['items'] = $items;
        $invoices[] = $row;
    }
    echo json_encode(["success" => true, "data" => $invoices]);
    exit();
}

// ===== ADD INVOICE (with stock check + deduction) =====
if ($action === 'add') {
    $customer_id = intval($_POST['customer_id'] ?? 0);
    $issue_date  = trim($_POST['issue_date']    ?? '');
    $due_date    = trim($_POST['due_date']      ?? '');
    $items       = json_decode($_POST['items']  ?? '[]', true);
    $total       = floatval($_POST['total']     ?? 0);

    if (!$customer_id || !$issue_date || !$due_date || empty($items)) {
        echo json_encode(["success" => false, "message" => "All fields required!"]);
        exit();
    }

    // ===== STEP 1: CHECK STOCK FOR ALL ITEMS FIRST =====
    foreach ($items as $item) {
        $prod_id = intval($item['product_id'] ?? 0);
        $req_qty = intval($item['qty']        ?? 0);

        if ($prod_id > 0) {
            $stockStmt = $conn->prepare("SELECT name, quantity FROM products WHERE id = ? AND user_id = ?");
            $stockStmt->bind_param("ii", $prod_id, $user_id);
            $stockStmt->execute();
            $stockRow = $stockStmt->get_result()->fetch_assoc();

            if ($stockRow) {
                $available = intval($stockRow['quantity']);
                if ($req_qty > $available) {
                    echo json_encode([
                        "success" => false,
                        "message" => "Not enough stock for \"" . $stockRow['name'] . "\"! Available: " . $available . ", You entered: " . $req_qty
                    ]);
                    exit();
                }
            }
        }
    }

    // ===== STEP 2: SAVE INVOICE + DEDUCT STOCK IN ONE TRANSACTION =====
    $inv_number = "INV-" . strtoupper(substr(md5(time()), 0, 6));

    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare("INSERT INTO invoices (user_id, customer_id, invoice_number, issue_date, due_date, total_amount, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->bind_param("iisssd", $user_id, $customer_id, $inv_number, $issue_date, $due_date, $total);
        $stmt->execute();
        $invoice_id = $conn->insert_id;

        foreach ($items as $item) {
            $prod_id = intval($item['product_id'] ?? 0);
            $pname   = $item['productName']        ?? '';
            $qty     = intval($item['qty']          ?? 0);
            $price   = floatval($item['price']      ?? 0);
            $itotal  = floatval($item['total']      ?? 0);

            // Save invoice item
            $iStmt = $conn->prepare("INSERT INTO invoice_items (invoice_id, product_name, quantity, unit_price, total) VALUES (?, ?, ?, ?, ?)");
            $iStmt->bind_param("isidd", $invoice_id, $pname, $qty, $price, $itotal);
            $iStmt->execute();

            // Deduct stock from product
            if ($prod_id > 0) {
                $dStmt = $conn->prepare("UPDATE products SET quantity = quantity - ? WHERE id = ? AND user_id = ?");
                $dStmt->bind_param("iii", $qty, $prod_id, $user_id);
                $dStmt->execute();
            }
        }

        $conn->commit();
        echo json_encode([
            "success"        => true,
            "message"        => "Invoice " . $inv_number . " saved! Stock updated.",
            "invoice_number" => $inv_number
        ]);

    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(["success" => false, "message" => "Failed to save invoice: " . $e->getMessage()]);
    }
    exit();
}

// ===== MARK PAID =====
if ($action === 'markpaid') {
    $id = intval($_POST['id'] ?? 0);
    $stmt = $conn->prepare("UPDATE invoices SET status='paid' WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $id, $user_id);
    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Marked as paid!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed!"]);
    }
    exit();
}

// ===== DELETE INVOICE =====
if ($action === 'delete') {
    $id = intval($_POST['id'] ?? 0);
    $conn->begin_transaction();
    try {
        $d1 = $conn->prepare("DELETE FROM invoice_items WHERE invoice_id = ?");
        $d1->bind_param("i", $id);
        $d1->execute();
        $d2 = $conn->prepare("DELETE FROM invoices WHERE id = ? AND user_id = ?");
        $d2->bind_param("ii", $id, $user_id);
        $d2->execute();
        $conn->commit();
        echo json_encode(["success" => true, "message" => "Invoice deleted!"]);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(["success" => false, "message" => "Failed to delete!"]);
    }
    exit();
}

// ===== DASHBOARD STATS =====
if ($action === 'stats') {
    $stats = [];
    $r = $conn->query("SELECT COUNT(*) as c FROM customers WHERE user_id=$user_id");
    $stats['customers'] = $r->fetch_assoc()['c'];
    $r = $conn->query("SELECT COUNT(*) as c FROM products WHERE user_id=$user_id");
    $stats['products'] = $r->fetch_assoc()['c'];
    $r = $conn->query("SELECT COUNT(*) as c FROM invoices WHERE user_id=$user_id");
    $stats['invoices'] = $r->fetch_assoc()['c'];
    $r = $conn->query("SELECT COUNT(*) as c FROM invoices WHERE user_id=$user_id AND status='pending'");
    $stats['pending_count'] = $r->fetch_assoc()['c'];
    $r = $conn->query("SELECT SUM(total_amount) as t FROM invoices WHERE user_id=$user_id AND status='pending'");
    $stats['pending_amount'] = $r->fetch_assoc()['t'] ?? 0;
    $r = $conn->query("SELECT SUM(total_amount) as t FROM invoices WHERE user_id=$user_id AND status='paid'");
    $stats['revenue'] = $r->fetch_assoc()['t'] ?? 0;
    echo json_encode(["success" => true, "data" => $stats]);
    exit();
}

echo json_encode(["success" => false, "message" => "Invalid action!"]);
?>
