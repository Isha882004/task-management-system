<?php
session_start();
include("../includes/connection.php");

$uid = $_SESSION['uid'];

// Handle AJAX request
if (isset($_POST['update_status'])) {
    $task_id = $_POST['task_id'];
    $status = $_POST['status'];

    $update = $connection->prepare("UPDATE tasks SET status = ? WHERE id = ? AND assigned_to = ?");
    $update->bind_param("sii", $status, $task_id, $uid);

    if($update->execute()){
        echo "success"; // send response to JS
    } else {
        echo "fail";
    }
    exit(); // end PHP for AJAX request
}

// Fetch tasks for table
$stmt = $connection->prepare("SELECT * FROM tasks WHERE assigned_to = ?");
$stmt->bind_param("i", $uid);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <style>
        /* body {
            padding-top: 10px;
        } */
    .main {
   background: #ffffff;
   
    padding: 10px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}
        .task-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: #ffffff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.task-table thead {
    background-color: #1e293b;
    color: #ffffff;
}

.task-table th {
    padding: 14px;
    text-align: left;
    font-size: 14px;
    font-weight: 600;
}

.task-table td {
    padding: 12px 14px;
    border-bottom: 1px solid #e5e7eb;
    font-size: 14px;
}

.task-table tr:hover {
    background-color: #f8fafc;
}

.task-table tr:nth-child(even) {
    background-color: #f9fafb;
}

/* Dropdown styling */
.status-dropdown {
    padding: 6px 8px;
    border-radius: 5px;
    border: 1px solid #cbd5e1;
    font-size: 13px;
    background: #ffffff;
    cursor: pointer;
}

/* Submit Button */
.submit-btn {
    padding: 6px 14px;
    border: none;
    border-radius: 5px;
    background-color: #2563eb;
    color: #ffffff;
    font-size: 13px;
    cursor: pointer;
    transition: 0.3s ease;
}

.submit-btn:hover {
    background-color: #1d4ed8;
}
.title {
    text-align: center;
    margin-bottom: 20px;
    font-size: 24px;
    color: #1e293b;
}
</style>
<body>
    <?php include 'layout.php'; ?>
    <h4 class="title">My Tasks</h4>
<div class="main">
 <table class="task-table">
    <thead>
        <tr>
            <th>SR No</th>
            <th>Task ID</th>
            <th>Title</th>
            <th>Description</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Status</th>
            <th>Update</th>
        </tr>
    </thead>
    <tbody>
        <?php $sr=1; while($row = $result->fetch_assoc()){ ?>
        <tr>
            <td><?= $sr++ ?></td>
            <td><?= $row['task_id'] ?></td>
            <td><?= $row['title'] ?></td>
            <td><?= $row['description'] ?></td>
            <td><?= $row['start_date'] ?></td>
            <td><?= $row['end_date'] ?></td>
            <td>
                <select class="status-dropdown" id="status-<?= $row['id'] ?>">
                    <option value="pending" <?= $row['status']=="pending"?"selected":"" ?>>Pending</option>
                    <option value="in_progress" <?= $row['status']=="in_progress"?"selected":"" ?>>In Progress</option>
                    <option value="submitted" <?= $row['status']=="submitted"?"selected":"" ?>>Submitted</option>
                </select>
            </td>
            <td>
                <button class="submit-btn" onclick="updateStatus(<?= $row['id'] ?>)">Update</button>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>
<script>
function updateStatus(taskId){
    const status = document.getElementById('status-' + taskId).value;

    fetch('task.php', {
        method: 'POST',
        headers: { 'Content-Type':'application/x-www-form-urlencoded' },
        body: `update_status=1&task_id=${taskId}&status=${status}`
    })
    .then(res => res.text())
    .then(data => {
        if(data.trim() === 'success'){
            alert('Task updated successfully!');
        } else {
            alert('Failed to update task!');
        }
        location.reload(); // reload table to show updated status
    });
}
</script>

</body>
</html>
