<?php
header('Content-Type: application/json');

$conn = pg_connect("host=localhost dbname=AarogyamLaboratory user=postgres password=kaju01");
if (!$conn) {
    echo json_encode([]);
    exit;
}

$name = $_GET['name'] ?? '';
$date = $_GET['date'] ?? '';

$sql = "
SELECT 
    p.patient_id,
    p.name,
    p.age,
    p.age_unit,
    to_char(p.created_at,'DD-MM-YYYY') as date,
    pr.status,
    pr.query_note,
    pr.id as report_id
FROM patients p
LEFT JOIN LATERAL (
    SELECT *
    FROM patient_reports pr
    WHERE pr.patient_id = p.patient_id
    ORDER BY pr.created_at DESC
    LIMIT 1
) pr ON TRUE
WHERE 
(
    pr.id IS NULL
    OR pr.status='techdraft'
    OR pr.status='query'
    OR pr.status='sent_to_md'
    OR pr.status='resent_to_md'
)
AND (pr.status IS NULL OR pr.status != 'approved')
";

$params = [];
$idx = 1;

if ($name !== '') {
    $sql .= " AND p.name ILIKE $" . $idx;
    $params[] = "%$name%";
    $idx++;
}

if ($date !== '') {
    $sql .= " AND DATE(p.created_at) = $" . $idx;
    $params[] = $date;
    $idx++;
}

$sql .= " ORDER BY 
CASE 
    WHEN pr.status = 'query' THEN 1
    WHEN pr.status = 'techdraft' THEN 2
    ELSE 3
END,
p.created_at DESC";

$result = pg_query_params($conn, $sql, $params);

$data = [];
while ($row = pg_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
exit;
?>