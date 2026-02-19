<?php
session_start();
include("../includes/connection.php");

if(!isset($_SESSION['uid']) || $_SESSION['role'] != 'manager'){
    header("Location: ../login.php");
    exit();
}

// Delete user
if(isset($_GET['delete'])){
    $delete_id = $_GET['delete'];
    mysqli_query($connection, "DELETE FROM users WHERE uid='$delete_id' AND role='employee'");
    header("Location: user.php?deleted=1");
    exit();
}

// Fetch users
$sno = 1;
$query = "SELECT * FROM users WHERE role = 'employee'";
$query_run = mysqli_query($connection, $query);


if(isset($_GET['success'])){
    echo "<script>alert('".$_GET['success']."');</script>";
}

if(isset($_GET['deleted'])){
    echo "<script>alert('Employee Deleted Successfully');</script>";
} 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
</head>
<body>

<style>

/* Container */
.manage-task-container {
    margin-left:60px;
    margin-top: 20px;
    background: #ffffff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

/* Title */
.title {
    text-align: center;
    margin-bottom: 20px;
    font-size: 24px;
    color: #1e293b;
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

/* Action buttons */
.action-buttons {
    display: flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
}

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

.edit-btn {
    background-color: #2563eb;
}

.edit-btn:hover {
    background-color: #1d4ed8;
}

.delete-btn {
    background-color: #dc2626;
}

.delete-btn:hover {
    background-color: #b91c1c;
}.create-task-btn {
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    background-color: #2563eb;
    color: #ffffff;
    font-weight: 600;
    cursor: pointer;
}

.create-task-btn:hover {
    background-color: #1d4ed8;
}

</style>

<?php include 'sidebar.php'; ?>

<section class="section-1">

<h4 class="title">Manage Users</h4>

<div class="manage-task-container">

<table class="manage-table">
    <thead>
        <tr>
            <th>SR No</th>
            <th>User ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Contact</th>
            <th>Gender</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php while($row = mysqli_fetch_assoc($query_run)){ ?>
        <tr>
            <td><?php echo $sno++; ?></td>
            <td><?php echo $row['uid']; ?></td>
            <td><?php echo $row['firstname']; ?></td>
            <td><?php echo $row['lastname']; ?></td>
            <td><?php echo $row['email']; ?></td>
             <td><?php echo $row['phone']; ?></td>
              <td><?php echo $row['gender']; ?></td>
            <td><?php echo ucfirst($row['role']); ?></td>
            <td>
                <div class="action-buttons">
                    <a href="edit_user.php?id=<?php echo $row['uid']; ?>" class="edit-btn">Edit</a>
                    <a href="user.php?delete=<?php echo $row['uid']; ?>"
                       class="delete-btn"
                       onclick="return confirm('Are you sure you want to delete this user?');">
                       Delete
                    </a>
                </div>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
 
</div>
</section>

</body>
</html>
