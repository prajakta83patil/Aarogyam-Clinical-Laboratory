<?php
$conn = pg_connect("host=localhost dbname=AarogyamLaboratory user=postgres password=kaju01");

$res = pg_query($conn, "SELECT test_id, test_name, price FROM test_master ORDER BY test_id");

$data = [];
while ($row = pg_fetch_assoc($res)) {
    $data[] = $row;
}

echo json_encode($data);
?>