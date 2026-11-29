<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hro_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$members = [
    [1, 'DR M N MAZEEM JP', 'DAASAMASIPURA FLATS,GRAND PASS COL-14', '713022205', '', 'CHAIRMAN / DIRECTOR GENERAL', '1979-01-30', 'KANDY MAHANAYAKA THERO', '2025-08-01', '2026-01-01', ''],
    [2, 'REV WELIGALAYE SUJATHA', 'PINNAWALA TEMPLE HAMBANTOTA', '713601701', '', 'CHIEF RELIGIOUS PATRON / MATARA', null, 'NAVEEM', '2025-08-01', '2026-01-01', ''],
    [3, 'REV DUMPALA SRI NANDA', '42, DEMATAGODA, COL-9', '757523525', '', 'CHIEF RELIGIOUS PATRON', '1981-02-20', 'AZEEM SIR', '2025-08-01', '2026-01-01', ''],
    [4, 'REV SOMARATHTHANA M', 'PALLIYA THUDUWA', '771727777', '', 'CHIEF RELIGIOUS PATRON', null, '', '2025-08-01', '2026-01-01', ''],
    [5, 'VASANJ FERNANDO', '1/3 SEDAWATTA ROAD, MELLAMPITIYA', '772073773', '', 'CHIEF ADMINISTRATION', null, '', '2025-08-01', '2026-01-01', ''],
    [6, 'W M MATHURATA DAMA', 'SRI LANKARAMAYA, GRANDPASS COL-14', '712061552', '', 'CHIEF ADMINISTRATION DIRECTOR', null, '', '2025-08-01', '2026-01-01', ''],
    [7, 'HEWA RATHNAYAKE', 'SUGATHABIMBARAMAYA TEMPLE MAWATHA KELANIYA', '773323062', '', 'RELIGIOUS PATRON OF COLOMBO', null, '', '2025-08-01', '2026-01-01', ''],
    [8, 'M L M ZAJARIYAM', 'DEMEL VATTA, GRANDPASS, COL-14', '713600461', '', 'PATRON OF RELIGIOUS AFFAIRS', null, '', '2025-08-01', '2026-01-01', ''],
    [9, 'N A M FASMIN', 'MAIN ROAD, GRAND PASS COL-14', '752514561', '198218104521', 'PATRON OF RELIGIOUS AFFAIRS', '1982-06-29', 'RAHEEM', '2025-08-01', '2026-01-01', ''],
    [11, 'VARNAN UDAYA KUMAR', 'SRI WIRAMAPURA AWASARAKAWASA COL-10', '712215878', '', 'PATRON OF RELIGIOUS AFFAIRS', '1982-08-22', 'SEPALIA FWATHUMA', '2025-08-01', '2026-01-01', ''],
    [12, 'REV LATHPANDURA HARINDA', '101 PRINCE OF WALES AVENUE COL-14', '711883655', '', 'PATRON OF RELIGIOUS AFFAIRS', null, 'SEPALIA FWATHUMA', '2025-08-01', '2026-01-01', ''],
    [13, 'DEVIKA S JAYASINGHE', '...', '773012023', '', 'PATRON OF RELIGIOUS AFFAIRS', '1980-01-05', 'NAVAS', '2025-08-01', '2026-01-01', ''],
    [15, 'V GEORGE BASTION', '40 NEW HAM SQUARE COL-13', '775741197', '', 'SECRETORY', null, 'SEPALIA FWATHUMA', '2025-08-01', '2026-01-01', ''],
    [17, 'M M U AKALANKA', 'H/28, HAKMANA MW COL-10', '773530193', '198516701509', 'BOARD OF DIRECTOR', '1985-06-16', 'NAVAS', '2025-08-01', '2026-01-01', 'ISSUED'],
    [18, 'M S IMRAZZAN', '121XXI LODLCAWATTA MW COL-10', '775330773', '', 'BOARD OF DIRECTOR AND ASSISTANT SEC', null, 'AZEEM SIR', '2025-08-01', '2026-01-01', ''],
    [19, 'S N D PATHMASIRI', '183/2 AMARAPALI MW, MORATUWA', '948637518883', '', 'CHIEF LEGAL ADMINISTRATION', null, '', '2025-08-01', '2026-01-01', ''],
    [20, 'P A SIRITHUNGA', '6TH WARD, RATTOTA', '755252803', '', 'BOARD OF DIRECTOR / MEDIA', null, 'AZEEM SIR', '2025-08-01', '2026-01-01', ''],
];

$conn->query("TRUNCATE TABLE members");

foreach ($members as $m) {
    $ref_no = $conn->real_escape_string($m[0]);
    $full_name = $conn->real_escape_string($m[1]);
    $address = $conn->real_escape_string($m[2]);
    $contact_no = $conn->real_escape_string($m[3]);
    $nic_no = $conn->real_escape_string($m[4]);
    $status = $conn->real_escape_string($m[5]);
    $dob = $m[6] ? "'" . $conn->real_escape_string($m[6]) . "'" : "NULL";
    $introducer = $conn->real_escape_string($m[7]);
    $ic_issue_date = $m[8] ? "'" . $conn->real_escape_string($m[8]) . "'" : "NULL";
    $ic_exp_date = $m[9] ? "'" . $conn->real_escape_string($m[9]) . "'" : "NULL";
    $vip_pass = $conn->real_escape_string($m[10]);

    $sql = "INSERT INTO members (ref_no, full_name, address, contact_no, nic_no, status, dob, introducer, ic_issue_date, ic_exp_date, vip_pass) 
            VALUES ('$ref_no', '$full_name', '$address', '$contact_no', '$nic_no', '$status', $dob, '$introducer', $ic_issue_date, $ic_exp_date, '$vip_pass')";
    
    if (!$conn->query($sql)) {
        echo "Error: " . $sql . "<br>" . $conn->error . "<br>";
    }
}

echo "Successfully seeded " . count($members) . " members!";
$conn->close();
?>
