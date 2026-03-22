<?php
header('Content-Type: application/json');

// ============================================
// PRODUCTION DATABASE CREDENTIALS (INFINITYFREE)
// ============================================
$host = 'sql200.infinityfree.com';
$user = 'if0_41422240';
$pass = 'meowru123';
$db   = 'if0_41422240_finsite_db';

// 1. Establish Secure Connection
$conn = new mysqli($host, $user, $pass, $db);

// 2. Strict Connection Check
if ($conn->connect_error) {
    die(json_encode(['status' => 'error', 'message' => 'SERVER CONNECTION REFUSED: ' . $conn->connect_error]));
}

// 3. Auto-Provision Tenants Table (BCRYPT Secure)
$table_sql = "CREATE TABLE IF NOT EXISTS tenants (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    branch_name VARCHAR(255) NOT NULL,
    manager_name VARCHAR(255),
    last_name VARCHAR(255),
    email VARCHAR(255) UNIQUE,
    username VARCHAR(255) UNIQUE,
    password_hash VARCHAR(255),
    plan VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
$conn->query($table_sql);

// 4. Processing Secure Payload
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['status' => 'error', 'message' => 'Node Data Error: Identification Payload Missing.']);
    exit;
}

$branch = $conn->real_escape_string($data['branch_name']);
$fname  = $conn->real_escape_string($data['manager_name']);
$lname  = $conn->real_escape_string($data['last_name']);
$email  = $conn->real_escape_string($data['email']);
$user   = $conn->real_escape_string($data['username']);
$pass_h = password_hash($data['password'], PASSWORD_BCRYPT);
$plan   = $conn->real_escape_string($data['plan']);

// 5. Final Provisioning into Ledger
$sql = "INSERT INTO tenants (branch_name, manager_name, last_name, email, username, password_hash, plan) 
        VALUES ('$branch', '$fname', '$lname', '$email', '$user', '$pass_h', '$plan')";

if ($conn->query($sql)) {
    echo json_encode(['status' => 'success', 'message' => 'Node Provisioned Successfully in finsite_db.']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Deployment Fail: ' . $conn->error]);
}

$conn->close();
?>
