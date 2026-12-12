<?php
header('Content-Type: application/json');
include "db.php";

// 🔹 Total Patients
$patientRes = pg_query($conn, "SELECT COUNT(*) FROM patients");
$totalPatients = pg_fetch_result($patientRes, 0, 0);

// 🔹 Total Tests (report wise)
$testRes = pg_query($conn, "SELECT COUNT(*) FROM patient_report_tests");
$totalTests = pg_fetch_result($testRes, 0, 0);

// 🔹 Pending Reports (not sent to MD yet)
$pendingRes = pg_query($conn, "SELECT COUNT(*) FROM patient_reports WHERE status='techdraft'");
$pending = pg_fetch_result($pendingRes, 0, 0);

// 🔹 Sent to MD
$sentRes = pg_query($conn, "SELECT COUNT(*) FROM patient_reports WHERE status='sent_to_md'");
$sent = pg_fetch_result($sentRes, 0, 0);

// 🔹 Rejected / Query
$rejectRes = pg_query($conn, "SELECT COUNT(*) FROM patient_reports WHERE status='query'");
$rejected = pg_fetch_result($rejectRes, 0, 0);

echo json_encode([
    "status" => "success",
    "total_patients" => $totalPatients,
    "total_tests" => $totalTests,
    "pending" => $pending,
    "sent_to_md" => $sent,
    "rejected" => $rejected
]);
?>