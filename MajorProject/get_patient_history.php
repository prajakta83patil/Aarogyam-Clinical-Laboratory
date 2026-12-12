<?php

header('Content-Type: application/json');
include "db.php";

$query = "

SELECT 
p.patient_id,
p.name,
p.created_at AS entry_date,

pr.id AS report_id,
pr.created_at AS report_date,

STRING_AGG(t.test_name, ', ') AS tests

FROM patient_reports pr

JOIN patients p 
ON p.patient_id = pr.patient_id

JOIN patient_report_tests prt
ON prt.report_id = pr.id

JOIN test_master t
ON t.test_id = prt.test_id

WHERE pr.status = 'printed'   -- ✅ CHANGE HERE

GROUP BY p.patient_id, pr.id
ORDER BY pr.created_at DESC

";

$result = pg_query($conn,$query);

$data = [];

while($row = pg_fetch_assoc($result)){
    $data[] = $row;
}

echo json_encode($data);

?>