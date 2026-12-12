<?php

header('Content-Type: application/json');
include "db.php";

$report_id = $_GET['report_id'] ?? null;

if(!$report_id){
    echo json_encode(["status"=>"error"]);
    exit;
}

$result = pg_query_params($conn,
"SELECT pr.status, pr.query_note, p.phone
 FROM patient_reports pr
 JOIN patients p ON p.patient_id = pr.patient_id
 WHERE pr.id=$1",
array($report_id)
);

if(!$result){
    echo json_encode(["status"=>"query_error","error"=>pg_last_error($conn)]);
    exit;
}

$row = pg_fetch_assoc($result);

if(!$row){
    $row = [
        "status" => null,
        "query_note" => null
    ];
}

/* ---------------- Report Values ---------------- */

$values_result = pg_query_params($conn,
"SELECT sub_test_id, result_value
 FROM patient_test_results
 WHERE report_id=$1",
array($report_id)
);

if(!$values_result){
    echo json_encode(["status"=>"query_error","error"=>pg_last_error($conn)]);
    exit;
}

$values = [];

while($v = pg_fetch_assoc($values_result)){
    $values[] = $v;
}

echo json_encode([
    "status" => "success",
    "patient" => [
        "status" => $row['status'],
        "mobile" => $row['phone']   // ✅ ADD THIS
    ],
    "query_note" => $row['query_note'],
    "values" => $values
]);
?>