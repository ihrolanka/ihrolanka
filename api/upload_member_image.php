<?php
header("Content-Type: application/json; charset=UTF-8");
include_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $member_id = isset($_POST['member_id']) ? (int)$_POST['member_id'] : 0;
    $rawType = isset($_POST['type']) ? trim($_POST['type']) : 'ic_image';
    
    // Allowed columns to update
    $allowedTypes = ['photo', 'ic_image', 'id_card_back'];
    $type = in_array($rawType, $allowedTypes) ? $rawType : 'ic_image';

    if ($member_id <= 0) {
        echo json_encode(["success" => false, "message" => "Invalid member ID."]);
        exit;
    }

    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $errorCode = isset($_FILES['image']) ? $_FILES['image']['error'] : 'No file uploaded';
        echo json_encode(["success" => false, "message" => "File upload error: " . $errorCode]);
        exit;
    }

    $fileTmpPath = $_FILES['image']['tmp_name'];
    $fileName = $_FILES['image']['name'];
    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    if (!in_array($fileExtension, $allowedExtensions)) {
        echo json_encode(["success" => false, "message" => "Invalid file format. Allowed: JPG, JPEG, PNG, WEBP."]);
        exit;
    }

    $uploadDir = '../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $newFileName = $type . '_' . $member_id . '_' . time() . '.' . $fileExtension;
    $destination = $uploadDir . $newFileName;
    $dbPath = 'uploads/' . $newFileName;

    if (move_uploaded_file($fileTmpPath, $destination)) {
        // Update database
        $sql = "UPDATE members SET $type = '$dbPath' WHERE id = $member_id";
        if ($conn->query($sql) === TRUE) {
            $label = "ID Card (Front)";
            if ($type === 'id_card_back') $label = "ID Card (Back)";
            if ($type === 'photo') $label = "Member Photo";

            echo json_encode([
                "success" => true,
                "message" => "$label uploaded successfully!",
                "path" => $dbPath,
                "type" => $type,
                "member_id" => $member_id
            ]);
        } else {
            echo json_encode(["success" => false, "message" => "Database update failed: " . $conn->error]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Failed to move uploaded file."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid request method."]);
}

$conn->close();
?>