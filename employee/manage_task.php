<?php
if(isset($_GET['deleted'])){
    echo "<script>alert('Task Deleted Successfully');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <style>
        .manage-task-container {
            margin-left:60px;
    margin-top: 20px;
    background: #ffffff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

/* Top Bar */
.top-bar {
    margin-bottom: 15px;
    text-align: right;
}
.title {
    text-align: center;
    margin-bottom: 20px;
    font-size: 24px;
    color: #1e293b;
}


.create-btn {
    padding: 8px 16px;
    background-color: #16a34a;
    color: #ffffff;
    text-decoration: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    transition: 0.3s ease;
}

.create-btn:hover {
    background-color: #15803d;
}

/* Table */
.manage-table {
    width: 100%;
    border-collapse: collapse;
}

.manage-table thead {
    background-color: #1e293b;
    color: #ffffff;
}

.manage-table th {
    padding: 12px;
    text-align: left;
    font-size: 14px;
}

.manage-table td {
    padding: 12px;
    border-bottom: 1px solid #e5e7eb;
    font-size: 14px;
}

.manage-table tr:nth-child(even) {
    background-color: #f8fafc;
}

.manage-table tr:hover {
    background-color: #f1f5f9;
}

/* Status Badges */
.task-status {
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    color: #ffffff;
}

.pending {
    background-color: #f59e0b;
}

.completed {
    background-color: #16a34a;
}

.inprogress {
    background-color: #2563eb;
}

/* Action Buttons */
/* Action column container */
.action-buttons {
    display: flex;
    align-items: center;
    gap: 6px;          /* space between buttons */
    white-space: nowrap;
}

/* Common button style */
.edit-btn,
.delete-btn {
    padding: 5px 10px;
    color: #ffffff;
    text-decoration: none;
    border-radius: 4px;
    font-size: 13px;
    transition: 0.3s ease;
    display: inline-block;
}

/* Edit button */
.edit-btn {
    background-color: #2563eb;
}

.edit-btn:hover {
    background-color: #1d4ed8;
}

/* Delete button */
.delete-btn {
    background-color: #dc2626;
}

.delete-btn:hover {
    background-color: #b91c1c;
}

</style>
<?php include 'sidebar.php'; ?>
    <section class="section-1">
    <h4 class="title">Manage Tasks</h4>
<!-- 
<div style="background:#fff; padding:20px; border-radius:8px; max-width:700px; "> -->
   
    <div class="manage-task-container">

        <div class="top-bar">
            <a href="create.php" class="create-btn">+ Create Task</a>
        </div>

        <table class="manage-table">
            <thead>
                <tr>
                    <th>SR No</th>
                    <th>Task ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Assigned To</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
            <?php
include('../includes/connection.php');

$sno = 1;

$query = "SELECT tasks.*, users.firstname 
          FROM tasks 
          JOIN users ON tasks.assigned_to = users.uid";

$query_run = mysqli_query($connection, $query);

while($row = mysqli_fetch_assoc($query_run)){
?>
<tr>
    <td><?php echo $sno++; ?></td>
    <td><?php echo $row['task_id']; ?></td>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['description']; ?></td>
    <td><?php echo $row['firstname']; ?></td>
    <td><?php echo $row['end_date']; ?></td>
    <td><?php echo $row['status']; ?></td>
    <td>
    <div class="action-buttons">
        <a href="edit.php?id=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>
       <a href="delete.php?id=<?php echo $row['id']; ?>" 
   class="delete-btn"
   onclick="return confirm('Are you sure you want to delete this task?');">
   Delete
</a>

    </div>
</td>

</tr>
<?php
}
?>
</tbody>
</table>

    </div>
</section>

</body>
</html>