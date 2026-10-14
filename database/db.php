<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

session_start();

// ---------------- CONFIG ----------------
$dbHost = 'localhost';
$dbName = 'qpoc';
$dbUser = 'developer';
$dbPass = 'R@hul2developer';

// Logo path
$logoPath = __DIR__ .'/../logo/newlogoccras_questionnaire.jpeg';

function connect_pdo($dbHost,$dbName,$dbUser,$dbPass){
    return new PDO("mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4", $dbUser, $dbPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
}

// ---------------- AUTHENTICATION ----------------
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit;
}

$loginError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    try {
        $pdo = connect_pdo($dbHost, $dbName, $dbUser, $dbPass);
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :u");
        $stmt->execute([':u' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
            exit;
        } else {
            $loginError = 'Invalid credentials.';
        }
    } catch (PDOException $e) {
        $loginError = 'DB Error: ' . $e->getMessage();
    }
}