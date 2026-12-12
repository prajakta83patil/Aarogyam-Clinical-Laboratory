<?php
session_start();

$conn = pg_connect("host=localhost port=5432 dbname=AarogyamLaboratory user=postgres password=kaju01");

if(!$conn){
    die("Database connection failed");
}

$userId = $_POST['userId'];
$password = $_POST['password'];

if(empty($userId) || empty($password)){
    header("Location: login.html?error=Enter UserID and Password");
    exit();
}

$query = "SELECT * FROM users WHERE userid = $1 AND password = $2";
$result = pg_query_params($conn, $query, array($userId, $password));

if (pg_num_rows($result) > 0) {

    $user = pg_fetch_assoc($result);

    $_SESSION['userid'] = $user['userid'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['username'] = $user['username'];

    $insertLog = "
        INSERT INTO user_login_history (userid, username, login_time)
        VALUES ($1, $2, CURRENT_TIMESTAMP)
        RETURNING id
    ";

    $logResult = pg_query_params($conn,$insertLog,array($user['userid'],$user['username']));
    $logRow = pg_fetch_assoc($logResult);

    $_SESSION['login_history_id'] = $logRow['id'];

    setcookie("userId",$user['userid'],time()+3600,"/");
    setcookie("role",$user['role'],time()+3600,"/");
    setcookie("loginTime",date("H:i:s"),time()+3600,"/");

    header("Location: dashboard.html");
    exit();
}
else{
    header("Location: login.html?error=Invalid Credentials");
}
?>