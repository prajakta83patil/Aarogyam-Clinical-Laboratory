<?php
include "db.php";
$id = $_GET['id'];

pg_query_params($conn,
    "UPDATE patient_reports
     SET status='query'
     WHERE id=$1",
    array($id)
);

header("Location: md_panel.php");
?>
