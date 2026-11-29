<?php
header("Content-Type: application/json; charset=UTF-8");
include_once '../config/db.php';

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id)) {
    $id = (int)$data->id;

    $sql = "DELETE FROM members WHERE id = $id";
    
    if($conn->query($sql) === TRUE) {
        echo json_encode(["success" => true, "message" => "Member deleted successfully."]);
    } else {
        echo json_encode(["success" => false, "message" => "Error deleting member.", "error" => $conn->error]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Incomplete data. ID is required."]);
}

$conn->close();
?>
