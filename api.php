<?php
session_start();
header("Content-Type: application/json");
$conn = new mysqli("localhost", "root", "", "job_portal");

$data = json_decode(file_get_contents("php://input"), true) ?: $_POST;
$action = $_GET['action'] ?? '';

// --- AUTHENTICATION: REGISTER ACCOUNT ---
if ($action === 'register') {
    $user = $data['username'];
    $pass = password_hash($data['password'], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $user, $pass);
    echo json_encode(["success" => $stmt->execute()]);
}

// --- SUBMIT APPLICATION ---
if ($action === 'submit') {
    $stmt = $conn->prepare("INSERT INTO applications (name, email, phone, skills) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $data['name'], $data['email'], $data['phone'], $data['skills']);
    echo json_encode(["success" => $stmt->execute()]);
}

// --- FETCH ALL ---
if ($action === 'list') {
    $result = $conn->query("SELECT * FROM applications");
    echo json_encode($result->fetch_all(MYSQLI_ASSOC));
}

// --- DELETE APPLICATION ---
if ($action === 'delete') {
    $id = $data['id'];
    $stmt = $conn->prepare("DELETE FROM applications WHERE id = ?");
    $stmt->bind_param("i", $id);
    echo json_encode(["success" => $stmt->execute()]);
}
?>