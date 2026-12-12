<?php
$conn = pg_connect("host=localhost dbname=AarogyamLaboratory user=postgres password=kaju01");

if (!$conn) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Database connection failed"
    ]);
    exit();
}
?>
