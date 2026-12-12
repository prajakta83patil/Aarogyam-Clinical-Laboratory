<?php
// save_doctor.php
header('Content-Type: application/json');

$host = "localhost";
$dbname = "AarogyamLaboratory";
$user = "postgres";
$password = "kaju01";

$conn = pg_connect("host=$host dbname=$dbname user=$user password=$password");

if (!$conn) {
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit;
}

// Get POST data
$doctorName = $_POST['doctor-name'] ?? '';
$qualification = $_POST['doctor-qualification'] ?? '';
$specialization = $_POST['doctor-specialization'] ?? '';
$contact_no = $_POST['doctor-contact'] ?? '';

if (empty($doctorName) || empty($qualification)) {
    echo json_encode(["status" => "error", "message" => "Please fill required fields"]);
    exit;
}

$query = "INSERT INTO doctor_master (doctorName, qualification, specialization, contact_no) 
          VALUES ($1, $2, $3, $4)";

$result = pg_query_params($conn, $query, [$doctorName, $qualification, $specialization, $contact_no]);

if ($result) {
    echo json_encode(["status" => "success", "message" => "Doctor saved successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Error saving doctor"]);
}

pg_close($conn);
?>
