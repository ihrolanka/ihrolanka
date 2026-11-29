<?php
header("Content-Type: application/json; charset=UTF-8");
include_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    $fileError = $_FILES['csv_file']['error'];
    
    if ($fileError !== UPLOAD_ERR_OK) {
        echo json_encode(["success" => false, "message" => "File upload error code: " . $fileError]);
        exit;
    }

    $fileName = $_FILES['csv_file']['name'];
    $fileTmpName = $_FILES['csv_file']['tmp_name'];
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if ($fileExt !== 'csv') {
        echo json_encode(["success" => false, "message" => "Please upload a valid CSV file."]);
        exit;
    }

    $handle = fopen($fileTmpName, "r");
    if ($handle !== FALSE) {
        $row_count = 0;
        $inserted = 0;
        
        while (($data = fgetcsv($handle, 2000, ",")) !== FALSE) {
            $row_count++;
            
            // Skip header row if it contains 'REF' or 'NAME'
            if ($row_count === 1 && (stripos($data[0], 'REF') !== false || stripos($data[1], 'NAME') !== false)) {
                continue;
            }

            // Ensure we have enough columns (at least Full Name)
            if (isset($data[1]) && trim($data[1]) !== '') {
                
                $ref_no = isset($data[0]) ? $conn->real_escape_string(trim($data[0])) : '';
                $full_name = $conn->real_escape_string(trim($data[1]));
                $address = isset($data[2]) ? $conn->real_escape_string(trim($data[2])) : '';
                $contact_no = isset($data[3]) ? $conn->real_escape_string(trim($data[3])) : '';
                $nic_no = isset($data[4]) ? $conn->real_escape_string(trim($data[4])) : '';
                $status = isset($data[5]) ? $conn->real_escape_string(trim($data[5])) : '';
                
                // Date parsing (Basic attempt to convert mm/dd/yyyy or dd/mm/yyyy to yyyy-mm-dd)
                $parseDate = function($d) {
                    $d = trim($d);
                    if (empty($d)) return "NULL";
                    $time = strtotime(str_replace('/', '-', $d));
                    return $time ? "'" . date('Y-m-d', $time) . "'" : "NULL";
                };

                $dob = isset($data[6]) ? $parseDate($data[6]) : "NULL";
                $introducer = isset($data[7]) ? $conn->real_escape_string(trim($data[7])) : '';
                $ic_issue_date = isset($data[8]) ? $parseDate($data[8]) : "NULL";
                $ic_exp_date = isset($data[9]) ? $parseDate($data[9]) : "NULL";
                $vip_pass = isset($data[10]) ? $conn->real_escape_string(trim($data[10])) : '';

                $sql = "INSERT INTO members (ref_no, full_name, address, contact_no, nic_no, status, dob, introducer, ic_issue_date, ic_exp_date, vip_pass) 
                        VALUES ('$ref_no', '$full_name', '$address', '$contact_no', '$nic_no', '$status', $dob, '$introducer', $ic_issue_date, $ic_exp_date, '$vip_pass')";
                
                if ($conn->query($sql) === TRUE) {
                    $inserted++;
                }
            }
        }
        fclose($handle);
        echo json_encode(["success" => true, "message" => "Successfully imported $inserted members!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to read the uploaded CSV file."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "No file uploaded or invalid request."]);
}

$conn->close();
?>
