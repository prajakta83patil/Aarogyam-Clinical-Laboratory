<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

/* ==============================
   DATABASE CONNECTION
============================== */

$conn = pg_connect("host=localhost dbname=AarogyamLaboratory user=postgres password=kaju01");

if (!$conn) {
    echo json_encode([
        "status" => "error",
        "message" => "Database Connection Failed"
    ]);
    exit;
}

$report_id = $_GET['report_id'] ?? 0;

if (!$report_id) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid Report ID"
    ]);
    exit;
}


/* ==============================
   STEP 1: Get Report + Patient
============================== */

$patientQuery = "
    SELECT 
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
        pr.id AS report_id,
        pr.status,
        pr.created_at AS report_created_at
    FROM patient_reports pr
    JOIN patients p ON pr.patient_id = p.patient_id
    WHERE pr.id = $1
";

$patientResult = pg_query_params($conn, $patientQuery, [$report_id]);

if (!$patientResult || pg_num_rows($patientResult) == 0) {
    echo json_encode([
        "status" => "error",
        "message" => pg_last_error($conn)
    ]);
    exit;
}

$patientData = pg_fetch_assoc($patientResult);


/* ==============================
   STEP 2: Get Checked Tests
============================== */

$testsQuery = pg_query_params(
$conn,
"SELECT DISTINCT 
tm.test_id,
tm.test_name,
COALESCE(prt.description,'') AS description
FROM patient_report_tests prt
JOIN test_master tm
ON prt.test_id = tm.test_id
WHERE prt.report_id = $1",
[$report_id]
);

$all_tests = [];

while ($testRow = pg_fetch_assoc($testsQuery)) {

    $test_id = $testRow['test_id'];

    /* Get Main Test Name */
    $mainTestQuery = pg_query_params(
        $conn,
        "SELECT test_name FROM test_master WHERE test_id = $1",
        [$test_id]
    );

    $test = pg_fetch_assoc($mainTestQuery);


    

    /* ==============================
       STEP 3: Get Sub Tests
    ============================== */

    $paramQuery = pg_query_params($conn, "
        SELECT 
            st.sub_test_id,
            st.name AS sub_test_name,
            st.unit AS sub_unit,
            st.normal_range AS sub_range,
            st.options AS sub_options,

            sst.sub_sub_test_id,
            sst.name AS sub_sub_test_name,
            sst.unit AS sub_sub_unit,
            sst.normal_range AS sub_sub_range,
            sst.options AS sub_sub_options

        FROM sub_test_master st
        LEFT JOIN sub_sub_test_master sst
            ON st.sub_test_id = sst.sub_test_id
        WHERE st.test_id = $1
        ORDER BY st.sub_test_id
    ", [$test_id]);

    $grouped = [];

    while ($row = pg_fetch_assoc($paramQuery)) {

        $sub_test_id = $row['sub_test_id'];

        if (!isset($grouped[$sub_test_id])) {

            /* Fetch Saved Value */
            $valueQuery = pg_query_params(
                $conn,
                "SELECT result_value 
                 FROM patient_test_results 
                 WHERE report_id = $1 AND sub_test_id = $2",
                [$report_id, $sub_test_id]
            );

            $valueRow = pg_fetch_assoc($valueQuery);

            $grouped[$sub_test_id] = [
                "sub_test_id" => $sub_test_id,
                "sub_test_name" => $row['sub_test_name'],
                "unit" => $row['sub_unit'],
                "normal_range" => $row['sub_range'],
                "options" => $row['sub_options'],
                "result_value" => $valueRow['result_value'] ?? "",
                "parameters" => []
            ];
        }

        /* Sub Sub Parameters */
        if (!empty($row['sub_sub_test_id'])) {

            $paramValueQuery = pg_query_params(
                $conn,
                "SELECT result_value 
                 FROM patient_test_results 
                 WHERE report_id = $1 
                 AND sub_test_id = $2",
                [$report_id, $row['sub_sub_test_id']]
            );

            $paramValueRow = pg_fetch_assoc($paramValueQuery);

            $grouped[$sub_test_id]["parameters"][] = [
                "sub_sub_test_id" => $row['sub_sub_test_id'],
                "name" => $row['sub_sub_test_name'],
                "unit" => $row['sub_sub_unit'],
                "normal_range" => $row['sub_sub_range'],
                "options" => $row['sub_sub_options'],
                "result_value" => $paramValueRow['result_value'] ?? ""
            ];
        }
    }

    $all_tests[] = [
        "test_id" => $test_id,
        "test_name" => $test['test_name'] ?? '',
        "description" => $testRow['description'] ?? '',
        "sub_tests" => array_values($grouped)
    ];
}


/* ==============================
   FINAL RESPONSE
============================== */

echo json_encode([
    "status" => "success",
    "patient" => $patientData,
    "tests" => $all_tests
]);
exit;
?>