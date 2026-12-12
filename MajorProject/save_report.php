<?php
// error_reporting(0);
// ini_set('display_errors', 0);
header('Content-Type: application/json');
include "db.php";

session_start();

$data = json_decode(file_get_contents("php://input"), true);

$patient_id = $data['patient_id'] ?? null;
$results = $data['results'] ?? [];
$tests = $data['tests'] ?? [];
$report_id = $data['report_id'] ?? null;

if(!$patient_id){
    echo json_encode(["status"=>"error","message"=>"Patient ID missing"]);
    exit();
}

/* 🔎 Draft report check */

if(!$report_id){
    echo json_encode(["status"=>"error","message"=>"Report ID missing"]);
    exit();
}

$check = pg_query_params(
    $conn,
    "SELECT id FROM patient_reports
     WHERE id=$1 AND patient_id=$2",
    array($report_id, $patient_id)
);

if(pg_num_rows($check) > 0){

    $row = pg_fetch_assoc($check);
    $report_id = $row['id'];

}else{

echo json_encode([
"status"=>"error",
"message"=>"Report not found"
]);

exit();

}

/* 🔬 Save result values */
foreach($results as $r){

$value = $r['value'] ?? $r['result_value'] ?? '';

pg_query_params($conn,
"INSERT INTO patient_test_results
(report_id, sub_test_id, result_value)
VALUES ($1,$2,$3)
ON CONFLICT (report_id, sub_test_id)
DO UPDATE SET result_value = EXCLUDED.result_value",
array($report_id, $r['sub_test_id'], $value)
);

}

/* 🧪 Save test description */
foreach($tests as $t){

    pg_query_params(
        $conn,
        "INSERT INTO patient_report_tests
         (report_id, test_id, category, is_checked, description)
         VALUES ($1,$2,$3,$4,$5)
         ON CONFLICT (report_id, test_id)
         DO UPDATE SET
            category = EXCLUDED.category,
            is_checked = EXCLUDED.is_checked,
            description = EXCLUDED.description",
        array(
            $report_id,
            $t['test_id'],
            $t['category'],
            (!empty($t['checked']) ? 't' : 'f'),
            $t['description'] ?? ''
        )
    );
}

/* ⭐ STATUS LOGIC */

/* Technician save → status draft */
if(isset($_SESSION['role']) && $_SESSION['role'] == "technician"){

    pg_query_params(
        $conn,
        "UPDATE patient_reports
         SET status='techdraft'
         WHERE id=$1",
        array($report_id)
    );

}

/* MD save → status change करू नका */
if(isset($_SESSION['role']) && $_SESSION['role'] == "md"){
    // Only save values, keep status
}

echo json_encode([
    "status" => "success",
    "message" => "Report Saved Successfully"
]);

exit();
?>