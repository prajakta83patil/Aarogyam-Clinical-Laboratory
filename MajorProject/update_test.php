<?php
include "db.php";
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["status"=>"error","message"=>"Invalid JSON"]);
    exit;
}

$test_id   = $data['test_id'];
$test_name = $data['test_name'];
$price     = $data['price'];
$sub_tests = $data['sub_tests'];

/* 1️⃣ Update main test */
$update = pg_query($conn,
    "UPDATE test_master 
     SET test_name='$test_name', price='$price' 
     WHERE test_id='$test_id'"
);

if (!$update) {
    echo json_encode(["status"=>"error","message"=>pg_last_error($conn)]);
    exit;
}

/* 2️⃣ Delete sub-sub tests using sub_test_id */
$subRes = pg_query($conn, 
    "SELECT sub_test_id FROM sub_test_master WHERE test_id='$test_id'"
);

while($row = pg_fetch_assoc($subRes)){
    $sid = $row['sub_test_id'];
    pg_query($conn, "DELETE FROM sub_sub_test_master WHERE sub_test_id='$sid'");
}

/* 3️⃣ Delete sub tests */
pg_query($conn, "DELETE FROM sub_test_master WHERE test_id='$test_id'");

/* 4️⃣ Insert new sub tests */
foreach ($sub_tests as $st) {

    $res = pg_query($conn,
        "INSERT INTO sub_test_master
        (test_id, name, unit, normal_range, options)
        VALUES
        ('$test_id','".$st['name']."','".$st['unit']."',
        '".$st['normal_range']."','".$st['options']."')
        RETURNING sub_test_id"
    );

    if (!$res) {
        echo json_encode(["status"=>"error","message"=>pg_last_error($conn)]);
        exit;
    }

    $sub = pg_fetch_assoc($res);
    $sub_test_id = $sub['sub_test_id'];

    /* 5️⃣ Insert sub-sub tests */
    if (!empty($st['parameters'])) {
        foreach ($st['parameters'] as $p) {

            $insert = pg_query($conn,
                "INSERT INTO sub_sub_test_master
                (sub_test_id, name, unit, normal_range, options)
                VALUES
                ('$sub_test_id','".$p['name']."',
                '".$p['unit']."','".$p['normal_range']."','".$p['options']."')"
            );

            if (!$insert) {
                echo json_encode(["status"=>"error","message"=>pg_last_error($conn)]);
                exit;
            }
        }
    }
}

echo json_encode([
    "status"=>"success",
    "message"=>"Test Updated Successfully"
]);
?>
