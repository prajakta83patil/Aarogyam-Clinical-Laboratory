<?php
include "db.php";

$patient_id = $_GET['patient_id'];

pg_query($conn, "
UPDATE reports
SET md_status = 'approved'
WHERE patient_id = '$patient_id'
");

echo json_encode(["message"=>"Report Approved"]);
?>
