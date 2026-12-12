<?php
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);
$patient_id = $data['patient_id'];

/* Draft report find */
$result = pg_query_params($conn,
"SELECT id FROM patient_reports
 WHERE patient_id=$1 
 AND status IN ('techdraft','query')
 ORDER BY created_at DESC LIMIT 1",
array($patient_id)
);

if(pg_num_rows($result) > 0){

    $row = pg_fetch_assoc($result);
    $report_id = $data['report_id'] ?? null;

$report_id = $data['report_id'];

pg_query_params($conn,
"UPDATE patient_reports
 SET status='sent_to_md',
 sent_to_md_at=NOW()
 WHERE id=$1",
array($report_id)
);

    echo json_encode([
        "status"=>"success",
        "message"=>"Report Sent To MD"
    ]);

}else{

    echo json_encode([
        "status"=>"error",
        "message"=>"No Draft Report Found"
    ]);
}
?>