<?php
require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "Invalid request";
    exit;
}

$username = trim($_POST['username']);
$password = trim($_POST['password']);

if (empty($username) || empty($password)) {
    echo "Username and password are required";
    exit;
}

/* Fetch user */
$sql = "SELECT role, school_id, username, password_hash 
        FROM users 
        WHERE username = :username";

$stmt = $conn->prepare($sql);
$stmt->execute(['username' => $username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "User does not exist";
    exit;
}

/* Verify password */
$hashedInput =strtoupper( hash('sha256', $password));

if ($hashedInput === $user['password_hash']) {
     session_start();

    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['school_id'] = $user['school_id'];

   /* Redirect based on role */
    if ($user['role'] === 'super_admin') {
        header("Location: ../dashboards/super_admindashboard.php");
} else {
    echo "Incorrect password";
}
exit;
}
