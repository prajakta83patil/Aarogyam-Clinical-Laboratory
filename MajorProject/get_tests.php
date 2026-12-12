<?php
header('Content-Type: application/json');

include "db.php";

/* -------------------------
   Fetch Main Tests
--------------------------*/
$tests = pg_query($conn, "
    SELECT id, main_test_name, price
    FROM tests
    ORDER BY id DESC
");

if (!$tests || pg_num_rows($tests) == 0) {
    echo "<i>No tests found</i>";
    exit;
}

while ($test = pg_fetch_assoc($tests)) {

    echo "<div class='saved-test'>";

    /* ---------- TEST DELETE ---------- */
    echo "
        <h4>
            🧪 {$test['main_test_name']} — ₹{$test['price']}
            <button class='del-test'
                onclick='deleteTest({$test['id']})'>❌</button>
        </h4>
    ";

    /* -------------------------
       Fetch Parameter Groups (Sub Tests)
    --------------------------*/
    $groups = pg_query_params(
        $conn,
        "SELECT id, parameter_name
         FROM test_parameters
         WHERE test_id = $1",
        [$test['id']]
    );

    while ($g = pg_fetch_assoc($groups)) {

        echo "<div class='group-box'>";

        /* ---------- SUB TEST DELETE ---------- */
        echo "
            <b>
                {$g['parameter_name']}
                <button class='del-group'
                    onclick='deleteGroup({$g['id']})'>❌</button>
            </b>
        ";

        /* -------------------------
           Fetch Parameters
        --------------------------*/
        $params = pg_query_params(
            $conn,
            "SELECT id, name, type, unit, normal_range
             FROM sub_parameters
             WHERE parameter_id = $1",
            [$g['id']]
        );

        echo "<ul>";

        while ($p = pg_fetch_assoc($params)) {

            echo "<li>";
            echo $p['name'];

            if ($p['type'] === 'numeric') {
                echo " ({$p['unit']} | {$p['normal_range']})";
            }

            /* ---------- SUB PARAMETER DELETE ---------- */
            echo "
                <button class='del-param'
                    onclick='deleteSubParam({$p['id']})'>❌</button>
            ";

            /* ---------- OPTIONS (SUB-SUB PARAMETERS) ---------- */
            if ($p['type'] === 'option') {

                $opts = pg_query_params(
                    $conn,
                    "SELECT id, option_value
                     FROM sub_parameter_options
                     WHERE sub_parameter_id = $1",
                    [$p['id']]
                );

                echo "<ul>";

                while ($o = pg_fetch_assoc($opts)) {

                    echo "<li>";
                    echo $o['option_value'];

                    /* ---------- OPTION DELETE ---------- */
                    echo "
                        <button class='del-opt'
                            onclick='deleteOption({$o['id']})'>❌</button>
                    ";

                    echo "</li>";
                }

                echo "</ul>";
            }

            echo "</li>";
        }

        echo "</ul>";
        echo "</div>";
    }

    echo "</div><hr>";
}
?>
