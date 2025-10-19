<?php
header('Content-Type: application/json');

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

$snackName = $input['snackName'] ?? '';
$price = $input['price'] ?? 0;
$cash = $input['cash'] ?? '';
$quantity = $input['quantity'] ?? '';

// Validate empty fields
if (empty($cash) || empty($quantity)) {
    echo json_encode([
        "success" => false,
        "message" => "Please enter both cash and quantity."
    ]);
    exit;
}

// Convert to numbers
$cash = floatval($cash);
$quantity = intval($quantity);
$total = $price * $quantity;

// Check cash validity
if ($cash < $total) {
    echo json_encode([
        "success" => false,
        "message" => "Insufficient cash. You need ₱$total but only have ₱$cash."
    ]);
    exit;
}

// Successful purchase
$change = $cash - $total;
echo json_encode([
    "success" => true,
    "message" => "You successfully bought $quantity × $snackName for ₱$total.",
    "change" => number_format($change, 2)
]);
?>
