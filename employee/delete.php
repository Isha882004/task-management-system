<?php
include('../includes/connection.php');
session_start();

/* ========= CHECK LOGIN ========= */
if(!isset($_SESSION['uid'])){
    header("Location: ../login.php");
    exit();
}

/* ========= CHECK ID ========= */
if(!isset($_GET['id']) || empty($_GET['id'])){
    header("Location: manage_task.php");
    exit();
}

$id = $_GET['id'];

/* ========= DELETE QUERY ========= */
$query = "DELETE FROM tasks WHERE id = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param("i", $id);

if($stmt->execute()){
    header("Location: manage_task.php?deleted=i");
    exit();
} else {
    echo "Error deleting task: " . $stmt->error;
}
?>
