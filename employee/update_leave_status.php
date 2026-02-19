<?php
session_start();
include("../includes/connection.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'manager') {
    echo json_encode(['success'=>false,'message'=>'Access denied.']);
    exit();
}

$id = intval($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';

if ($id && in_array($status,['approved','rejected'])) {
    // get employee name
    $stmtName = $connection->prepare("SELECT u.firstname FROM leaves l JOIN users u ON l.employee_id = u.uid WHERE l.id=?");
    $stmtName->bind_param("i",$id);
    $stmtName->execute();
    $resultName = $stmtName->get_result();
    $employee = ($row = $resultName->fetch_assoc()) ? $row['firstname'] : 'Employee';
    $stmtName->close();

    // update status
    $stmt = $connection->prepare("UPDATE leaves SET status=? WHERE id=?");
    $stmt->bind_param("si",$status,$id);
    if($stmt->execute()){
        echo json_encode([
            'success'=>true,
            'statusText'=>ucfirst($status),
            'statusClass'=>$status,
            'message'=>"$employee is $status for leave request."
        ]);
    } else {
        echo json_encode(['success'=>false,'message'=>'Failed to update leave status.']);
    }
    $stmt->close();
} else {
    echo json_encode(['success'=>false,'message'=>'Invalid request.']);
}
?>
