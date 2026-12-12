<?php

header('Content-Type: application/json');

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

// 🔥 safe input
$patient_id = $_GET['patient_id'] ?? '';

if(empty($patient_id)){
    echo json_encode([
        "status"=>"error",
        "message"=>"Patient ID missing"
    ]);
    exit;
}

// 🔥 query
$sql = "SELECT 
        pt.test_id,
        t.test_name,
        pt.price
        FROM patient_tests pt
        JOIN test_master t 
        ON pt.test_id = t.test_id
        WHERE pt.patient_id = $patient_id";

$result = pg_query($conn,$sql);

if(!$result){
    echo json_encode([
        "status"=>"error",
        "message"=>pg_last_error($conn)
    ]);
    exit;
}

$tests = [];

while($row = pg_fetch_assoc($result)){
    $tests[] = $row;
}

echo json_encode($tests);

?>