<?php
include "db.php";


if(!isset($_GET['report_id'])){
    die("Report ID Missing");
}

$report_id = intval($_GET['report_id']);  // Safe version

$query = "
SELECT 
    p.name,
    p.age,
    p.gender,
    tm.test_name,
    ssm.name AS sub_test_name,
    sssm.name AS sub_sub_test_name,
    sssm.unit,
    sssm.normal_range,
    ptr.result_value
FROM patient_reports pr
JOIN patients p 
    ON pr.patient_id = p.patient_id
JOIN patient_test_results ptr 
    ON ptr.report_id = pr.id
JOIN sub_sub_test_master sssm 
    ON ptr.sub_test_id = sssm.sub_sub_test_id
JOIN sub_test_master ssm 
    ON sssm.sub_test_id = ssm.sub_test_id
JOIN test_master tm 
    ON ssm.test_id = tm.test_id
WHERE pr.id = $report_id
ORDER BY tm.test_name;
";

$result = pg_query($conn, $query);

if(!$result){
    die("Query Failed: " . pg_last_error($conn));
}
?>



<h2>Patient Report</h2>

<table border="1" width="100%">
<tr>
    <th>Test</th>
    <th>Sub Test</th>
    <th>Parameter</th>
    <th>Result</th>
    <th>Unit</th>
    <th>Normal Range</th>
</tr>

<?php while($row = pg_fetch_assoc($result)) { ?>

<tr>
    <td><?php echo $row['test_name']; ?></td>
    <td><?php echo $row['sub_test_name']; ?></td>
    <td><?php echo $row['parameter_name']; ?></td>
    <td><?php echo $row['result_value']; ?></td>
    <td><?php echo $row['unit']; ?></td>
    <td><?php echo $row['normal_range']; ?></td>
</tr>

<?php } ?>

</table>

<br>
 <?php if($_SESSION['role']== 'md') { ?>
<button onclick="approveReport(<?php echo $patient_id; ?>)">
    Approve
</button>

<button onclick="queryReport(<?php echo $patient_id; ?>)">
    Raise Query
</button>

<?php } ?>
