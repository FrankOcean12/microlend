<?php
// db_config.php - Upload this to your InfinityFree htdocs folder
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

$servername = "sql200.infinityfree.com";
$username = "if0_41422240";
$password = "meowru123";
$dbname = "if0_41422240_finsite_db"; // Make sure this matches the name you created

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}
?>
