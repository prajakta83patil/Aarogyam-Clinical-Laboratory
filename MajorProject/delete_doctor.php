<?php
$conn = pg_connect("host=localhost dbname=AarogyamLaboratory user=postgres password=YOUR_PASSWORD");

$id = $_POST['doctor_id'];
pg_query($conn, "DELETE FROM doctor_master WHERE doctor_id=$id");

echo "Doctor deleted successfully";
?>
