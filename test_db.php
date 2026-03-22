<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'sql200.infinityfree.com';
$user = 'if0_41422240';
$pass = 'meowru123';
$db   = 'if0_41422240_finsite_db';

echo "<h2>MicroLend Database Diagnostic</h2>";
echo "Testing connection to: $host...<br>";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    echo "<b style='color:red'>FAILED:</b> " . $conn->connect_error;
} else {
    echo "<b style='color:green'>SUCCESS!</b> Your database is reachable.<br>";
    $table = $conn->query("SHOW TABLES LIKE 'tenants'");
    if ($table->num_rows > 0) {
        echo "Table 'tenants' exists and is ready.";
    } else {
        echo "Table 'tenants' is missing. The register script will create it on first use.";
    }
}
?>
