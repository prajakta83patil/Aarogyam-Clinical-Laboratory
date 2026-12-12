<?php

header('Content-Type: application/json');

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

$keyword = $_GET['keyword'] ?? '';

$sql = "SELECT 
    p.patient_id,
    p.title,
    p.name,
    p.age,
    p.age_unit,
    p.gender,
    p.phone,
    p.doctor_id,
    p.sample_collected,
    p.total_bill,
    p.created_at,
    pr.id AS report_id
FROM patients p
LEFT JOIN patient_reports pr 
    ON p.patient_id = pr.patient_id
WHERE p.name ILIKE '%$keyword%'
ORDER BY p.patient_id DESC";

$result = pg_query($conn, $sql);

if(!$result){
    echo json_encode([
        "status"=>"error",
        "message"=>pg_last_error($conn)
    ]);
    exit;
}

$data = [];

while($row = pg_fetch_assoc($result)){
    $data[] = $row;
}

echo json_encode([
    "status"=>"success",
    "data"=>$data
]);

?>