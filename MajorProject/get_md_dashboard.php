<?php
header('Content-Type: application/json');
include "db.php";

// 🔹 Total Reports
$totalRes = pg_query($conn, "SELECT COUNT(*) FROM patient_reports");
$total = pg_fetch_result($totalRes, 0, 0);

// 🔹 Approved Reports
$approvedRes = pg_query($conn, "SELECT COUNT(*) FROM patient_reports WHERE status='approved'");
$approved = pg_fetch_result($approvedRes, 0, 0);

// 🔹 Rejected / Query Reports
$queryRes = pg_query($conn, "SELECT COUNT(*) FROM patient_reports WHERE status='query'");
$query = pg_fetch_result($queryRes, 0, 0);

// 🔹 Pending (sent to MD but not approved)
$pendingRes = pg_query($conn, "SELECT COUNT(*) FROM patient_reports WHERE status='sent_to_md'");
$pending = pg_fetch_result($pendingRes, 0, 0);

echo json_encode([
    "status" => "success",
    "total_reports" => $total,
    "approved" => $approved,
    "rejected" => $query,
    "pending" => $pending
]);
?>