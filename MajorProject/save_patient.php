<?php
session_start();
// $user_id = $_SESSION['userid'];
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);
error_reporting(E_ALL);
include "db.php";

/* ---------- READ JSON INPUT ---------- */
$data = json_decode(file_get_contents("php://input"), true);
if (!$data) {
    echo json_encode(["status"=>"error","message"=>"No JSON data received"]);
    exit;
}

/* ---------- Patient Data ---------- */
$patient_id = $data['patient_id'] ?? '';
$title            = $data['title'] ?? '';
$name             = $data['name'] ?? '';
$age              = $data['age'] ?? '';
$age_unit          = $data['age_unit'] ?? '';
$gender            = $data['gender'] ?? '';
$phone             = $data['phone'] ?? '';
$doctor_id         = $data['doctor_id'] ?? null;
$doctor_name       = $data['doctor_name'] ?? '';
$sample_collected  = $data['sample_collected'] ?? '';
$total_bill        = (int)($data['total_bill'] ?? 0);
$tests             = $data['tests'] ?? [];


/* ---------- Logged-in User ---------- */
$user_id = $_SESSION['userid'] ?? null;

if (!$user_id) {
    echo json_encode([
        "status" => "error",
        "message" => "User not logged in"
    ]);
    exit;
}


/* ---------- Validation ---------- */
if ($name === '' || $age === '') {
    echo json_encode([
        "status" => "error",
        "message" => "Patient Name and Age required"
    ]);
    exit;
}

pg_query($conn, "BEGIN");


/* ---------- INSERT OR UPDATE ---------- */

if(!empty($patient_id)){

    // 🔥 UPDATE
    $result = pg_query_params($conn, "
        UPDATE patients SET
        title=$1,
        name=$2,
        age=$3,
        age_unit=$4,
        gender=$5,
        phone=$6,
        doctor_id=$7,
        sample_collected=$8,
        total_bill=$9
        WHERE patient_id=$10
    ", [
        $title,
        $name,
        $age,
        $age_unit,
        $gender,
        $phone,
        $doctor_id,
        $sample_collected,
        $total_bill,
        $patient_id
    ]);

    if (!$result) {
        pg_query($conn, "ROLLBACK");
        echo json_encode(["status"=>"error","message"=>pg_last_error($conn)]);
        exit;
    }

} else {

    // 🔥 INSERT
    $result = pg_query_params($conn, "
        INSERT INTO patients
        (user_id, title, name, age, age_unit, gender, phone, doctor_id, sample_collected, total_bill)
        VALUES
        ($1,$2,$3,$4,$5,$6,$7,$8,$9,$10)
        RETURNING patient_id
    ", [
        $user_id,
        $title,
        $name,
        $age,
        $age_unit,
        $gender,
        $phone,
        $doctor_id,
        $sample_collected,
        $total_bill
    ]);

    if (!$result) {
        pg_query($conn, "ROLLBACK");
        echo json_encode(["status"=>"error","message"=>pg_last_error($conn)]);
        exit;
    }

    $row = pg_fetch_assoc($result);
    $patient_id = $row['patient_id'];
}

//* ---------- Update Patient Tests ---------- */

// 🔥 delete old tests
pg_query($conn, "DELETE FROM patient_tests WHERE patient_id=$patient_id");

// 🔥 insert new tests
foreach ($tests as $t) {
    $test_id = $t['test_id'];
    $price   = $t['price'];

    $res = pg_query_params($conn,
        "INSERT INTO patient_tests (patient_id, test_id, price)
         VALUES ($1,$2,$3)",
        [$patient_id, $test_id, $price]
    );

    if (!$res) {
        pg_query($conn, "ROLLBACK");
        echo json_encode(["status"=>"error","message"=>pg_last_error($conn)]);
        exit;
    }
}

pg_query($conn, "COMMIT");

echo json_encode([
    "status" => "success",
    "message" => "Patient & Tests saved successfully",
    "patient_id" => $patient_id
]);
?>
