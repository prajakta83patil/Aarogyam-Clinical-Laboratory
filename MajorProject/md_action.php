<?php
session_start();
header('Content-Type: application/json');
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$report_id = $data['report_id'] ?? null;
$action = $data['action'] ?? null;
$md_query = $data['md_query'] ?? null;

if(!$report_id || !$action){
    echo json_encode(["status"=>"error","message"=>"Invalid request"]);
    exit;
}

if($action === "query"){

    pg_query_params($conn,
        "UPDATE patient_reports
         SET status='query',
             query_note=$1
         WHERE id=$2",
        array($md_query, $report_id)
    );

    echo json_encode([
        "status"=>"success",
        "message"=>"Query sent to technician"
    ]);
    exit;
}



if($action === "approve"){
    if(!isset($_SESSION['userid'])){
    echo json_encode([
        "status"=>"error",
        "message"=>"MD not logged in"
    ]);
    exit;
}

$md_userid = $_SESSION['userid'];

pg_query_params($conn,
    "UPDATE patient_reports
     SET status='approved',
         query_note=NULL,
         approved_at=NOW(),
         approved_by=$1
     WHERE id=$2",
    array($md_userid, $report_id)
);

echo json_encode([
    "status"=>"success",
    "message"=>"Report approved successfully"
]);
exit;
}
?>