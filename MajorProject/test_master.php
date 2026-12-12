<?php
header('Content-Type: application/json');


// PostgreSQL DB connection
$conn = pg_connect("host=localhost dbname=AarogyamLaboratory user=postgres password=kaju01");
if (!$conn) {
    die("Database connection failed");
}
?>

<h2>🧪 Test Master</h2>

<div class="box">

    <!-- MAIN TEST -->
    <label>Main Test Name</label>
    <input id="test_name" type="text" placeholder="e.g. CBC">

    <label>Price</label>
    <input id="price" type="number" placeholder="e.g. 350">

    <hr>

    <!-- PARAMETER GROUPS -->
    <h3>Test Parameters / Groups</h3>
    <div id="subTests"></div>

    <button type="button"  class="add-btn" onclick="addSubTest()">
        + Add Parameter Group
    </button>

    <br><br>
    <button class="save" type="button" onclick="saveTest()">
        💾 Save Test
    </button>
</div>

<hr>

<h3>📋 Saved Tests</h3>

<div id="testList">
<?php
$result = pg_query($conn, "
    SELECT id, main_test_name, price 
    FROM tests 
    ORDER BY id DESC
");

if ($result && pg_num_rows($result) > 0) {
    while ($row = pg_fetch_assoc($result)) {
        echo "<div class='saved-test'>";
        echo "<b>" . htmlspecialchars($row['main_test_name']) . "</b>";
        echo " &nbsp; ₹" . htmlspecialchars($row['price']);
        echo "</div>";
    }
} else {
    echo "<i>No tests found</i>";
}
?>
</div>

<link rel="stylesheet" href="./style/test_master.css">
<script src="./js/test_master.js"></script>
