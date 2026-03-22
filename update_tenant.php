<?php
// update_tenant.php - Save tenant website edits to MySQL
require_once('db_config.php');

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(["status" => "error", "message" => "No data provided"]);
    exit();
}

$tenant_id = $input['id'];
$name = $input['name'];
$brand_colors = json_encode($input['brand_colors']);
$contact_info = json_encode($input['contact_info']);
$tagline = $input['tagline'];

// Update Tenant Base Data
$stmt = $conn->prepare("UPDATE tenants SET name = ?, brand_colors = ?, contact_info = ?, tagline = ? WHERE id = ?");
$stmt->bind_param("sssss", $name, $brand_colors, $contact_info, $tagline, $tenant_id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Tenant settings updated"]);
} else {
    echo json_encode(["status" => "error", "message" => "Update failed: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
