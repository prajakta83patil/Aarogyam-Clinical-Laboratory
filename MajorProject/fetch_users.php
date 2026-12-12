<?php
header('Content-Type: application/json');
header("Cache-Control: no-cache, no-store, must-revalidate");

session_start();

// 🔴 SECURITY CHECK
if(!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== "md"){
    echo json_encode([
        "status" => "error",
        "message" => "Access Denied"
    ]);
    exit();
}

$conn = pg_connect("host=localhost port=5432 dbname=AarogyamLaboratory user=postgres password=kaju01");

if (!$conn) {
    echo json_encode([]);
    exit;
}

$query = "
    SELECT 
        username,
        qualification,
        userId AS userid,
        TO_CHAR(registered_at, 'DD-MM-YYYY HH24:MI') AS registered_at
    FROM users
    ORDER BY registered_at DESC
";

$result = pg_query($conn, $query);

$users = [];

while ($row = pg_fetch_assoc($result)) {
    $users[] = $row;
}

echo json_encode($users);

pg_close($conn);
?>