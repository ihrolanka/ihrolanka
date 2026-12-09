<?php
header("Content-Type: application/json; charset=UTF-8");
include_once '../config/db.php';

$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
$offset = ($page - 1) * $limit;

$sql = "SELECT * FROM members";
$countSql = "SELECT COUNT(*) as total FROM members";

if ($search !== '') {
    $sql = "SELECT *, 
            CASE 
                WHEN contact_no LIKE '%$search%' THEN 'Phone Number'
                WHEN full_name LIKE '%$search%' THEN 'Name'
                WHEN nic_no LIKE '%$search%' THEN 'NIC Number'
                WHEN ref_no LIKE '%$search%' THEN 'Referral Number'
                WHEN address LIKE '%$search%' THEN 'Address / District'
                WHEN status LIKE '%$search%' THEN 'Status / Position'
                WHEN introducer LIKE '%$search%' THEN 'Introducer'
                WHEN vip_pass LIKE '%$search%' THEN 'VIP Pass'
                WHEN driving_licence_no LIKE '%$search%' THEN 'Driving Licence'
                WHEN vehicle_no LIKE '%$search%' THEN 'Vehicle Number'
                ELSE 'Other'
            END AS match_category 
            FROM members";

    $where = " WHERE full_name LIKE '%$search%' 
                  OR ref_no LIKE '%$search%' 
                  OR nic_no LIKE '%$search%' 
                  OR contact_no LIKE '%$search%'
                  OR address LIKE '%$search%'
                  OR status LIKE '%$search%'
                  OR introducer LIKE '%$search%'
                  OR vip_pass LIKE '%$search%'
                  OR driving_licence_no LIKE '%$search%'
                  OR vehicle_no LIKE '%$search%'";
    $sql .= $where;
    $countSql .= $where;
    
    // Sort by match_category first, then id
    $sql .= " ORDER BY match_category ASC, id DESC LIMIT $limit OFFSET $offset";
} else {
    $sql .= " ORDER BY id DESC LIMIT $limit OFFSET $offset";
}

$result = $conn->query($sql);
$countResult = $conn->query($countSql);
$totalRows = $countResult->fetch_assoc()['total'];

$members = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $members[] = $row;
    }
}

echo json_encode([
    "success" => true,
    "data" => $members,
    "total" => $totalRows,
    "page" => $page,
    "totalPages" => ceil($totalRows / $limit)
]);

$conn->close();
?>
