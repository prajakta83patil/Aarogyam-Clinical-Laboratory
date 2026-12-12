<?php
$statusCheck = pg_query_params($conn,
    "SELECT status FROM patient_reports WHERE id=$1",
    array($report_id)
);

$row = pg_fetch_assoc($statusCheck);

if($row['status'] != 'approved'){
    die("MD Approval Required");
}
?>
