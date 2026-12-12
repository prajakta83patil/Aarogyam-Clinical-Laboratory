<?php
$conn = pg_connect("host=localhost dbname=AarogyamLaboratory user=postgres password=kaju01
");

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['test_id'];

pg_query_params($conn,
    "DELETE FROM test_master WHERE test_id = $1",
    [$id]
);

echo json_encode([
    "status" => "success",
    "message" => "Test Deleted Successfully"
]);
?>
