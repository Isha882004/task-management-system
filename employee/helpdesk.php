<?php
session_start();
include('../includes/connection.php');

if(!isset($_SESSION['uid']) || $_SESSION['role'] != 'employee'){
    header("Location: ../login.php");
    exit();
}

$uid = $_SESSION['uid'];

// Submit Ticket
if(isset($_POST['submit_ticket'])){
    $subject = mysqli_real_escape_string($connection, $_POST['subject']);
    $message = mysqli_real_escape_string($connection, $_POST['message']);

    mysqli_query($connection,
        "INSERT INTO helpdesk (uid, subject, message)
         VALUES ('$uid', '$subject', '$message')"
    );

    header("Location: helpdesk.php?added=1");
    exit();
}

// Fetch tickets
$query = mysqli_query($connection,
    "SELECT * FROM helpdesk
     WHERE uid='$uid'
     ORDER BY id DESC"
);
?>

<?php
if(isset($_GET['added'])){
    echo "<script>alert('Ticket Submitted Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<style>
    .manage-task-container {
    margin-left:110px;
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

/* Form Inputs */
input[type="text"],
textarea,
select {
    width: 100%;
    padding: 8px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 14px;
}

textarea {
    resize: vertical;
}

/* Status Badges */
.ticket-status {
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    color: #ffffff;
}

.open {
    background-color: #f59e0b;
}

.in_progress {
    background-color: #2563eb;
}

.resolved {
    background-color: #16a34a;
}

/* Buttons */
.action-buttons {
    display: flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
}

.create-btn {
    padding: 8px 16px;
    background-color: #16a34a;
    color: #ffffff;
    text-decoration: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    border: none;
    cursor: pointer;
}

.create-btn:hover {
    background-color: #15803d;
}

.edit-btn {
    padding: 5px 10px;
    background-color: #2563eb;
    color: #ffffff;
    border-radius: 4px;
    font-size: 13px;
    border: none;
    cursor: pointer;
}

.edit-btn:hover {
    background-color: #1d4ed8;
}
.no-reply {
    color: #9ca3af;  /* light grey */
    font-style: italic;
}

.has-reply {
    color: #1e293b;
    font-weight: 500;
}


    </style>
<body>

<?php include 'layout.php'; ?>

<section class="section-1">
<h4 class="title">My Support Tickets</h4>

<div class="manage-task-container">

<!-- Ticket Form -->
<form method="POST" style="margin-bottom:20px;">
    <input type="text" name="subject" placeholder="Subject" required><br><br>
    <textarea name="message" placeholder="Describe your issue..." required style="width:100%; padding:8px;"></textarea><br><br>
    <button type="submit" name="submit_ticket" class="create-btn">Submit Ticket</button>
</form>

<!-- Tickets Table -->
<table class="manage-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Subject</th>
            <th>Status</th>
            <th>Reply</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($query)){ ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['subject']; ?></td>
     <td>
<?php 
$status = trim($row['status']); 

$class = '';
if(strtolower($status) == 'open'){
    $class = 'open';
}
elseif(strtolower($status) == 'in_progress'){
    $class = 'in_progress';
}
elseif(strtolower($status) == 'resolved'){
    $class = 'resolved';
}
?>

<span class="ticket-status <?php echo $class; ?>">
    <?php echo $status; ?>
</span>
</td>


          <td>
<?php if(empty($row['reply'])){ ?>
    <span class="no-reply">No reply yet</span>
<?php } else { ?>
    <span class="has-reply"><?php echo $row['reply']; ?></span>
<?php } ?>
</td>

        </tr>
        <?php } ?>
    </tbody>
</table>

</div>
</section>
</body>
</html>
