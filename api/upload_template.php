<?php
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetDir = '../assets/images/';
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $uploaded = [];
    $errors = [];

    // 1. Handle Front Template
    if (isset($_FILES['front_template']) && $_FILES['front_template']['error'] === UPLOAD_ERR_OK) {
        $tmp = $_FILES['front_template']['tmp_name'];
        $ext = strtolower(pathinfo($_FILES['front_template']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ext, $allowed)) {
            // Backup old template if exists
            $destination = $targetDir . 'canva_front_template.jpg';
            if (move_uploaded_file($tmp, $destination)) {
                $uploaded[] = 'Front Template';
            } else {
                $errors[] = 'Failed to save front template.';
            }
        } else {
            $errors[] = 'Invalid front template file type. Allowed: JPG, PNG, WEBP.';
        }
    }

    // 2. Handle Back Template
    if (isset($_FILES['back_template']) && $_FILES['back_template']['error'] === UPLOAD_ERR_OK) {
        $tmp = $_FILES['back_template']['tmp_name'];
        $ext = strtolower(pathinfo($_FILES['back_template']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ext, $allowed)) {
            $destination = $targetDir . 'canva_back_template.jpg';
            if (move_uploaded_file($tmp, $destination)) {
                $uploaded[] = 'Back Template';
            } else {
                $errors[] = 'Failed to save back template.';
            }
        } else {
            $errors[] = 'Invalid back template file type. Allowed: JPG, PNG, WEBP.';
        }
    }

    // 3. Handle VIP Front Template
    if (isset($_FILES['vip_front_template']) && $_FILES['vip_front_template']['error'] === UPLOAD_ERR_OK) {
        $tmp = $_FILES['vip_front_template']['tmp_name'];
        $ext = strtolower(pathinfo($_FILES['vip_front_template']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ext, $allowed)) {
            $destination = $targetDir . 'vip_front_template.jpg';
            if (move_uploaded_file($tmp, $destination)) {
                $uploaded[] = 'VIP Front Template';
            } else {
                $errors[] = 'Failed to save VIP front template.';
            }
        } else {
            $errors[] = 'Invalid VIP front template file type. Allowed: JPG, PNG, WEBP.';
        }
    }

    // 4. Handle VIP Back Template
    if (isset($_FILES['vip_back_template']) && $_FILES['vip_back_template']['error'] === UPLOAD_ERR_OK) {
        $tmp = $_FILES['vip_back_template']['tmp_name'];
        $ext = strtolower(pathinfo($_FILES['vip_back_template']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ext, $allowed)) {
            $destination = $targetDir . 'vip_back_template.jpg';
            if (move_uploaded_file($tmp, $destination)) {
                $uploaded[] = 'VIP Back Template';
            } else {
                $errors[] = 'Failed to save VIP back template.';
            }
        } else {
            $errors[] = 'Invalid VIP back template file type. Allowed: JPG, PNG, WEBP.';
        }
    }

    if (!empty($uploaded)) {
        echo json_encode([
            "success" => true,
            "message" => implode(' and ', $uploaded) . " updated successfully!",
            "timestamp" => time()
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => !empty($errors) ? implode(' ', $errors) : "No file was uploaded."
        ]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid request method."]);
}
?>