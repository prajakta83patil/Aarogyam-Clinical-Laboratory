<?php
header('Content-Type: application/json');
include "db.php";
// $conn = pg_connect("host=localhost dbname=AarogyamLaboratory user=postgres password=kaju01");

$data = json_decode(file_get_contents("php://input"), true);

pg_query($conn, "BEGIN");

$res = pg_query_params(
    $conn,
    "INSERT INTO test_master (test_name, price) VALUES ($1,$2) RETURNING test_id",
    [$data['test_name'], $data['price']]
);

$row = pg_fetch_assoc($res);
$test_id = $row['test_id'];

foreach ($data['sub_tests'] as $sub) {

    $res2 = pg_query_params(
        $conn,
        "INSERT INTO sub_test_master (test_id, name, unit, normal_range, options)
         VALUES ($1,$2,$3,$4,$5) RETURNING sub_test_id",
        [
            $test_id,
            $sub['name'],
            $sub['unit'],
            $sub['normal_range'],
            $sub['options']
        ]
    );

    $sub_row = pg_fetch_assoc($res2);
    $sub_test_id = $sub_row['sub_test_id'];

    foreach ($sub['parameters'] as $p) {
        pg_query_params(
            $conn,
            "INSERT INTO sub_sub_test_master 
             (sub_test_id, name, unit, normal_range, options)
             VALUES ($1,$2,$3,$4,$5)",
            [
                $sub_test_id,
                $p['name'],
                $p['unit'],
                $p['normal_range'],
                $p['options']
            ]
        );
    }
}

pg_query($conn, "COMMIT");

echo json_encode([
    "status" => "success",
    "message" => "Test saved successfully"
]);
?>
