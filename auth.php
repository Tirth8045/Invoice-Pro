<?php
session_save_path(__DIR__ . '/sessions');
if (!file_exists(__DIR__ . '/sessions')) {
    mkdir(__DIR__ . '/sessions', 0777, true);
}
session_start();
header("Content-Type: application/json");
require 'db.php';

$action = $_POST['action'] ?? '';

if ($action === 'signup') {
    $name   = trim($_POST['name']     ?? '');
    $mobile = trim($_POST['mobile']   ?? '');
    $email  = trim($_POST['email']    ?? '');
    $pass   = trim($_POST['password'] ?? '');

    if (!$name || !$mobile || !$email || !$pass) {
        echo json_encode(["success" => false, "message" => "All fields are required!"]);
        exit();
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["success" => false, "message" => "Invalid email address!"]);
        exit();
    }
    if (!preg_match('/^[0-9]{10}$/', $mobile)) {
        echo json_encode(["success" => false, "message" => "Enter valid 10-digit mobile number!"]);
        exit();
    }
    if (strlen($pass) < 4) {
        echo json_encode(["success" => false, "message" => "Password must be at least 4 characters!"]);
        exit();
    }

    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo json_encode(["success" => false, "message" => "Email already registered! Please login."]);
        exit();
    }

    $hashed = password_hash($pass, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (name, mobile, email, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $mobile, $email, $hashed);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Signup successful! Please login."]);
    } else {
        echo json_encode(["success" => false, "message" => "Signup failed: " . $conn->error]);
    }
    exit();
}

if ($action === 'login') {
    $user     = trim($_POST['user']     ?? '');
    $pass     = trim($_POST['password'] ?? '');
    $remember = $_POST['remember']      ?? 'no';

    if (!$user || !$pass) {
        echo json_encode(["success" => false, "message" => "Please fill all fields!"]);
        exit();
    }

    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ? OR mobile = ?");
    $stmt->bind_param("ss", $user, $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $userData = $result->fetch_assoc();

        if (password_verify($pass, $userData['password'])) {
            $_SESSION['user_id']   = $userData['id'];
            $_SESSION['user_name'] = $userData['name'];
            session_write_close();

            if ($remember === 'yes') {
                setcookie("remember_email", $user, time() + (7 * 24 * 60 * 60), "/");
            } else {
                setcookie("remember_email", "", time() - 3600, "/");
            }

            echo json_encode([
                "success"  => true,
                "message"  => "Login successful!",
                "name"     => $userData['name'],
                "redirect" => "dashboard.php"
            ]);
        } else {
            echo json_encode(["success" => false, "message" => "Incorrect password!"]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "No account found with this email or mobile!"]);
    }
    exit();
}

echo json_encode(["success" => false, "message" => "Invalid request."]);
?>
