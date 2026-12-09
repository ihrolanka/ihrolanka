<?php
header("Content-Type: application/json; charset=UTF-8");
include_once '../config/db.php';

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id) && !empty($data->full_name)) {
    $id = (int)$data->id;
    $ref_no = isset($data->ref_no) ? $conn->real_escape_string($data->ref_no) : '';
    $full_name = $conn->real_escape_string($data->full_name);
    $address = isset($data->address) ? $conn->real_escape_string($data->address) : '';
    $contact_no = isset($data->contact_no) ? $conn->real_escape_string($data->contact_no) : '';
    $nic_no = isset($data->nic_no) ? $conn->real_escape_string($data->nic_no) : '';
    $status = isset($data->status) ? $conn->real_escape_string($data->status) : '';
    $dob = isset($data->dob) && !empty($data->dob) ? "'" . $conn->real_escape_string($data->dob) . "'" : "NULL";
    $introducer = isset($data->introducer) ? $conn->real_escape_string($data->introducer) : '';
    $ic_issue_date = isset($data->ic_issue_date) && !empty($data->ic_issue_date) ? "'" . $conn->real_escape_string($data->ic_issue_date) . "'" : "NULL";
    $ic_exp_date = isset($data->ic_exp_date) && !empty($data->ic_exp_date) ? "'" . $conn->real_escape_string($data->ic_exp_date) . "'" : "NULL";
    $vip_pass = isset($data->vip_pass) ? $conn->real_escape_string($data->vip_pass) : '';
    $driving_licence_no = isset($data->driving_licence_no) ? $conn->real_escape_string($data->driving_licence_no) : '';
    $vehicle_no = isset($data->vehicle_no) ? $conn->real_escape_string($data->vehicle_no) : '';

    $photo_clause = isset($data->photo) ? ", photo = '" . $conn->real_escape_string($data->photo) . "'" : "";
    $ic_image_clause = isset($data->ic_image) ? ", ic_image = '" . $conn->real_escape_string($data->ic_image) . "'" : "";

    $sql = "UPDATE members SET 
                ref_no = '$ref_no', 
                full_name = '$full_name', 
                address = '$address', 
                contact_no = '$contact_no', 
                nic_no = '$nic_no', 
                status = '$status', 
                dob = $dob, 
                introducer = '$introducer', 
                ic_issue_date = $ic_issue_date, 
                ic_exp_date = $ic_exp_date, 
                vip_pass = '$vip_pass',
                driving_licence_no = '$driving_licence_no',
                vehicle_no = '$vehicle_no'
                $photo_clause
                $ic_image_clause
            WHERE id = $id";
    
    if($conn->query($sql) === TRUE) {
        echo json_encode(["success" => true, "message" => "Member updated successfully."]);
    } else {
        echo json_encode(["success" => false, "message" => "Error updating member.", "error" => $conn->error]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Incomplete data. ID and Full name are required."]);
}

$conn->close();
?>