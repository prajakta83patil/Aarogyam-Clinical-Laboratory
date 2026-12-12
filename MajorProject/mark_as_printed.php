<?php
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);
$report_id = $data['report_id'];

pg_query_params($conn,
"UPDATE patient_reports 
 SET status = 'printed' 
 WHERE id = $1",
array($report_id)
);

echo json_encode(["status"=>"success"]);
?>