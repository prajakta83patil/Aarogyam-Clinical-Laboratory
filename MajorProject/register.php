<?php
$conn = pg_connect("host=localhost port=5432 dbname=AarogyamLaboratory user=postgres password=kaju01");

if (!$conn) {
    die("Connection failed!");
}

$username = $_POST['username'];
$userId   = $_POST['userId'];
$password = $_POST['password'];
$qualification = $_POST['qualification'];
$role = $_POST['role'];


if (empty($username) || empty($role) || empty($qualification) || empty($userId) || empty($password)){
    echo "<script>
        alert('All fields are required');
        window.history.back();
    </script>";
    exit;
}

/* CHECK IF USER ID EXISTS */
$checkQuery = "SELECT 1 FROM users WHERE userId = $1";
$checkResult = pg_query_params($conn, $checkQuery, array($userId));

if (pg_num_rows($checkResult) > 0) {
    echo "<script>
        alert('User ID already exists. Please choose another one.');
        window.history.back();
    </script>";
    exit;
}

/* CURRENT DATE & TIME */
// $registerTime = date("Y-m-d H:i:s");

/* INSERT NEW USER */
$insertQuery = "
    INSERT INTO users (username, role, qualification, userId, password)
    VALUES ($1, $2, $3, $4, $5)
";

$result = pg_query_params(
    $conn,
    $insertQuery,
    array($username,$role, $qualification, $userId, $password)
);

if ($result) {
    echo "<script>
        window.location.href = 'login.html?registered=1';
    </script>";
} else {
    echo "<script>
        alert('Registration failed. Please try again.');
        window.history.back();
    </script>";
}

pg_close($conn);
?>
