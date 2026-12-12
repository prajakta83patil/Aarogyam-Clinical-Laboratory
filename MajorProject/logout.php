<?php
session_start();

$conn = pg_connect("host=localhost port=5432 dbname=AarogyamLaboratory user=postgres password=kaju01");

if (isset($_SESSION['login_history_id'])) {

    $id = $_SESSION['login_history_id'];

    $updateQuery = "
        UPDATE user_login_history
        SET logout_time = CURRENT_TIMESTAMP
        WHERE id = $1
    ";

    pg_query_params($conn, $updateQuery, array($id));
}

session_unset();
session_destroy();

header("Location: login.html");
exit();
?>
