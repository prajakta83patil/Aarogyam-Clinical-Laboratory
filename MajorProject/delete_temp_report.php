<?php
$conn = pg_connect("host=localhost dbname=AarogyamLaboratory user=postgres password=kaju01");

$data = json_decode(file_get_contents("php://input"), true);

$report_id = $data['report_id'];

pg_query_params($conn,
"DELETE FROM patient_reports 
 WHERE id=$1 AND status='techdraft'",
array($report_id)
);

echo json_encode(["status"=>"success"]);
?>