<?php
include "db.php";
session_start();

if($_SESSION['role'] !== 'md'){
    die("Access Denied");
}

$result = pg_query($conn,
"SELECT DISTINCT ON (pr.patient_id)
        pr.id AS report_id,
        pr.patient_id,
        p.name, 
        pr.status,
        pr.query_note,
        pr.created_at
 FROM patient_reports pr
 JOIN patients p ON pr.patient_id = p.patient_id
 WHERE status IN ('sent_to_md','query','resent_to_md','mddraft')
 ORDER BY pr.patient_id, pr.created_at DESC"
);

$reports = [];

while($row = pg_fetch_assoc($result)){
    $reports[] = $row;
}

echo json_encode($reports);
?>