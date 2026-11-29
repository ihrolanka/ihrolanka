<?php
include_once '../config/db.php';

$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

$sql = "SELECT * FROM members";

if ($search !== '') {
    $where = " WHERE full_name LIKE '%$search%' 
                  OR ref_no LIKE '%$search%' 
                  OR nic_no LIKE '%$search%' 
                  OR contact_no LIKE '%$search%'
                  OR address LIKE '%$search%'
                  OR status LIKE '%$search%'
                  OR introducer LIKE '%$search%'
                  OR vip_pass LIKE '%$search%'";
    $sql .= $where;
}
$sql .= " ORDER BY id DESC";

$result = $conn->query($sql);

// Set headers to download file rather than displayed
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=IHRO_Members_Export_' . date('Y-m-d') . '.csv');

// Create a file pointer connected to the output stream
$output = fopen('php://output', 'w');

// Output the column headings
fputcsv($output, array('ID', 'Ref No', 'Full Name', 'Address', 'Contact No', 'NIC No', 'DOB', 'Status / Position', 'Introducer', 'IC Issue Date', 'IC Expiry Date', 'VIP Pass', 'Added Date'));

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        fputcsv($output, array(
            $row['id'],
            $row['ref_no'],
            $row['full_name'],
            $row['address'],
            $row['contact_no'],
            $row['nic_no'],
            $row['dob'],
            $row['status'],
            $row['introducer'],
            $row['ic_issue_date'],
            $row['ic_exp_date'],
            $row['vip_pass'],
            $row['created_at']
        ));
    }
}

fclose($output);
$conn->close();
?>
