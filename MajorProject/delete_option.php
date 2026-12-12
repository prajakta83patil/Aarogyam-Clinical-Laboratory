<?php
include "db.php";
$data = json_decode(file_get_contents("php://input"), true);

pg_query_params($conn,
    "DELETE FROM sub_parameter_options WHERE id=$1",
    [$data['id']]
);

echo " Option deleted";
?>
