<?php
session_start();
include("../includes/connection.php");

if(!isset($_SESSION['uid']) || $_SESSION['role'] != 'manager'){
    header("Location: ../login.php");
    exit();
}

// Fetch attendance with employee name
$query = mysqli_query($connection,
    "SELECT attendance.*, users.firstname, users.lastname
     FROM attendance
     JOIN users ON attendance.uid = users.uid
     ORDER BY attendance.check_in DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Employee Attendance</title>

<style>

 .manage-task-container {
            margin-left:60px;
    margin-top: 20px;
    background: #ffffff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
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


.title {
    text-align: center;
    margin-bottom: 20px;
    font-size: 24px;
    color: #1e293b;
}

table {
    width:100%;
    border-collapse:collapse;
}

th {
    background:#1e293b;
    color:white;
    padding:12px;
    text-align:left;
}

td {
    padding:12px;
    border-bottom:1px solid #e5e7eb;
}

tr:nth-child(even){
    background:#f8fafc;
}

tr:hover{
    background:#f1f5f9;
}

.checkin {
    color:#16a34a;
    font-weight:600;
}

.checkout {
    color:#dc2626;
    font-weight:600;
}

.no-checkout {
    color:#94a3b8;
    font-style:italic;
}

</style>
</head>

<body>

<?php include 'sidebar.php'; ?>
<h4 class="title">Employee Attendance Records</h4>
 <div class="manage-task-container">

 <table class="manage-table">
<tr>
    <th>ID</th>
    <th>Employee</th>
    <th>Date</th>
    <th>Check In</th>
    <th>Check Out</th>
</tr>

<?php while($row = mysqli_fetch_assoc($query)){ ?>

<tr>
    <td><?php echo $row['id']; ?></td>

    <td>
        <?php echo $row['firstname']." ".$row['lastname']; ?>
    </td>

    <td>
        <?php echo date("d M Y", strtotime($row['check_in'])); ?>
    </td>

    <td class="checkin">
        <?php 
        echo $row['check_in'] 
            ? date("h:i A", strtotime($row['check_in'])) 
            : "-";
        ?>
    </td>

    <td>
        <?php 
        if($row['check_out']){
            echo "<span class='checkout'>".date("h:i A", strtotime($row['check_out']))."</span>";
        } else {
            echo "<span class='no-checkout'>Not Checked Out</span>";
        }
        ?>
    </td>
</tr>

<?php } ?>

</table>

</div>
</div>
</body>
</html>
