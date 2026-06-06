<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}

require_once 'Database.php';

if (isset($_GET['matric'])) {
    $database = new Database();
    $db = $database->getConnection();

    $query = "DELETE FROM users WHERE matric = :matric";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':matric', $_GET['matric']);

    if ($stmt->execute()) {
        header("location: read.php");
        exit;
    } else {
        echo "Gagal memadam data.";
    }
}
?>