<?php
header("Content-Type: application/json; charset=UTF-8");
include_once '../config/db.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || empty($data['full_name'])) {
    echo json_encode(["success" => false, "message" => "full_name is required."]);
    exit;
}

function saveBase64Image($base64, $prefix) {
    if (empty($base64)) return '';
    $raw = preg_replace('/^data:image\/\w+;base64,/', '', $base64);
    $bin = base64_decode($raw);
    if ($bin === false) return '';
    $dir = __DIR__ . '/../uploads/';
    if (!is_dir($dir)) mkdir($dir, 0777, true);
    $filename = $prefix . '_' . time() . '_' . rand(1000, 9999) . '.jpg';
    if (file_put_contents($dir . $filename, $bin)) {
        return 'uploads/' . $filename;
    }
    return '';
}

$photo = saveBase64Image($data['photo_base64'] ?? '', 'wa_photo');
$ic_image = saveBase64Image($data['ic_image_base64'] ?? '', 'wa_ic');

$ref_no = $conn->real_escape_string($data['ref_no'] ?? ('IHRO-' . date('YmdHis')));
$full_name = $conn->real_escape_string($data['full_name']);
$address = $conn->real_escape_string($data['address'] ?? '');
$contact_no = $conn->real_escape_string($data['contact_no'] ?? '');
$nic_no = $conn->real_escape_string($data['nic_no'] ?? '');
$status = $conn->real_escape_string($data['status'] ?? 'Active');
$ic_issue_date = "'" . date('Y-m-d') . "'";

$sql = "INSERT INTO members (ref_no, full_name, address, contact_no, nic_no, status, ic_issue_date, photo, ic_image)
        VALUES ('$ref_no', '$full_name', '$address', '$contact_no', '$nic_no', '$status', $ic_issue_date, '$photo', '$ic_image')";

if ($conn->query($sql) === TRUE) {
    $id = $conn->insert_id;
    echo json_encode([
        "success" => true,
        "id" => $id,
        "ref_no" => $ref_no,
        "id_card_url" => "https://ihrolanka-production.up.railway.app/id_card.php?id=" . $id
    ]);
} else {
    echo json_encode(["success" => false, "error" => $conn->error]);
}
$conn->close();
?>
