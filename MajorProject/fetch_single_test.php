<?php
$conn = pg_connect("host=localhost dbname=AarogyamLaboratory user=postgres password=kaju01
");

$id = $_GET['id'];

$test = pg_fetch_assoc(pg_query_params(
    $conn,
    "SELECT * FROM test_master WHERE test_id=$1",
    [$id]
));

$subs = [];
$res = pg_query_params(
    $conn,
    "SELECT * FROM sub_test_master WHERE test_id=$1",
    [$id]
);

while ($s = pg_fetch_assoc($res)) {

    $params = [];
    $r2 = pg_query_params(
        $conn,
        "SELECT * FROM sub_sub_test_master WHERE sub_test_id=$1",
        [$s['sub_test_id']]
    );

    while ($p = pg_fetch_assoc($r2)) {
        $params[] = $p;
    }

    $s['parameters'] = $params;
    $subs[] = $s;
}

echo json_encode([
    "test_name" => $test['test_name'],
    "price" => $test['price'],
    "sub_tests" => $subs
]);
?>
