<?php
// get_tenant.php - Get all tenant data from the MySQL database
require_once('db_config.php');

$tenant_id = isset($_GET['id']) ? $_GET['id'] : 'agrisaka';

// Fetch Tenant Data
$stmt = $conn->prepare("SELECT * FROM tenants WHERE id = ?");
$stmt->bind_param("s", $tenant_id);
$stmt->execute();
$tenant_result = $stmt->get_result();

if ($tenant_result->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Tenant not found"]);
    exit();
}

$tenant = $tenant_result->fetch_assoc();

// Decode JSON fields
$tenant['brand_colors'] = json_decode($tenant['brand_colors'], true);
$tenant['contact_info'] = json_decode($tenant['contact_info'], true);

// Fetch Sections
$stmt = $conn->prepare("SELECT * FROM sections WHERE tenant_id = ? ORDER BY display_order ASC");
$stmt->bind_param("s", $tenant_id);
$stmt->execute();
$sections_result = $stmt->get_result();
$sections = [];
while ($row = $sections_result->fetch_assoc()) {
    $row['content_data'] = json_decode($row['content_data'], true);
    $sections[] = $row;
}
$tenant['sections'] = $sections;

// Fetch Products
$stmt = $conn->prepare("SELECT * FROM products WHERE tenant_id = ?");
$stmt->bind_param("s", $tenant_id);
$stmt->execute();
$products_result = $stmt->get_result();
$products = [];
while ($row = $products_result->fetch_assoc()) {
    $products[] = $row;
}
$tenant['products'] = $products;

echo json_encode(["status" => "success", "data" => $tenant]);

$stmt->close();
$conn->close();
?>
