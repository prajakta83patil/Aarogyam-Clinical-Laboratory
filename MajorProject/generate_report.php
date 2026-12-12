<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = pg_connect("host=localhost dbname=AarogyamLaboratory user=postgres password=kaju01");

if (!$conn) {
    echo json_encode([
        "status" => "error",
        "message" => "DB connection failed"
    ]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['patient_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Patient ID missing"
    ]);
    exit;
}

$patient_id = $data['patient_id'];

//Check if report already exists 

$check = pg_query_params(
    $conn,
    "SELECT id 
     FROM patient_reports 
     WHERE patient_id = $1
    --  AND status != 'approved'
     ORDER BY id DESC
     LIMIT 1",
     [$patient_id]
);

if (pg_num_rows($check) > 0) {

    $row = pg_fetch_assoc($check);
    $existing_report_id = $row['id'];

    // COPY TESTS EVEN IF REPORT EXISTS
    pg_query_params(
        $conn,
        "INSERT INTO patient_report_tests (report_id, test_id, category)
         SELECT $1, test_id, 'General'
         FROM patient_tests
         WHERE patient_id = $2
         ON CONFLICT DO NOTHING",
        [$existing_report_id, $patient_id]
    );

    echo json_encode([
        "status" => "success",
        "report_id" => $existing_report_id
    ]);
    exit;
}

/* Create new report */
$insert = pg_query_params(
    $conn,
    "INSERT INTO patient_reports (patient_id, status) 
     VALUES ($1,'techdraft') 
     RETURNING id",
    [$patient_id]
);

if (!$insert) {
    echo json_encode([
        "status" => "error",
        "message" => pg_last_error($conn)
    ]);
    exit;
}

$row = pg_fetch_assoc($insert);
$new_report_id = $row['id'];


$copy = pg_query_params(
    $conn,
    "INSERT INTO patient_report_tests (report_id, test_id, category)
     SELECT $1, test_id, 'General'
     FROM patient_tests
     WHERE patient_id = $2
     ON CONFLICT DO NOTHING",
    [$new_report_id, $patient_id]
);

if (!$copy) {
    echo json_encode([
        "status" => "error",
        "message" => pg_last_error($conn)
    ]);
    exit;
}

echo json_encode([
    "status" => "success",
    "report_id" => $new_report_id
]);
exit;
?>