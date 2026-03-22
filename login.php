<?php
header('Content-Type: application/json');

// ============================================
// PRODUCTION LOGIN CREDENTIALS (INFINITYFREE)
// ============================================
$host = 'sql200.infinityfree.com';
$user = 'if0_41422240';
$pass = 'meowru123';
$db   = 'if0_41422240_finsite_db';

// 1. Establish Secure Connection
$conn = new mysqli($host, $user, $pass, $db);

// 2. Initial Access Check
if ($conn->connect_error) {
    die(json_encode(['status' => 'error', 'message' => 'SERVER CONNECTION REFUSED: ' . $conn->connect_error]));
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['status' => 'error', 'message' => 'Node Identity Error: No payload received.']);
    exit;
}

$idnt = $conn->real_escape_string($data['identifier']);
$pass = $data['password'] ?? '';

// 3. Identification Query across Email or Username
$sql = "SELECT * FROM tenants WHERE email = '$idnt' OR username = '$idnt'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    
    // 4. Secure Verification (BCRYPT Cross-Check)
    if (password_verify($pass, $row['password_hash'])) {
        echo json_encode([
            'status' => 'success', 
            'message' => 'Node Access Authorized.',
            'data' => [
                'branch_name' => $row['branch_name'],
                'manager_name' => $row['manager_name'],
                'email' => $row['email'],
                'username' => $row['username']
            ]
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Identity Check Failed: Password Incorrect.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Identification Node Not Found. Register first.']);
}

$conn->close();
?>
