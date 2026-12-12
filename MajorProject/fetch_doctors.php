<?php
header('Content-Type: application/json');

$conn = pg_connect("host=localhost dbname=AarogyamLaboratory user=postgres password=kaju01");

$result = pg_query($conn, "SELECT * FROM doctor_master ORDER BY doctor_id ASC");
$doctors = [];

while ($row = pg_fetch_assoc($result)) {
    $doctors[] = $row;
}

echo json_encode($doctors);
pg_close($conn);
?>
