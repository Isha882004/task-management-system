<?php
session_start();
include("../includes/connection.php");

if(!isset($_SESSION['uid']) || $_SESSION['role'] != 'manager'){
    header("Location: ../login.php");
    exit();
}

// ================= UPDATE TICKET =================
if(isset($_POST['update_ticket'])){

    $ticket_id = $_POST['id'];
    $reply = mysqli_real_escape_string($connection, $_POST['reply']);
    $status = mysqli_real_escape_string($connection, $_POST['status']);

    $sql = "UPDATE helpdesk 
            SET reply='$reply', status='$status' 
            WHERE id='$ticket_id'";

    if(mysqli_query($connection, $sql)){
        header("Location: m_helpdesk.php?success=1");
        exit();
    } else {
        header("Location: m_helpdesk.php?error=1");
        exit();
    }
}


// ================= FETCH TICKETS =================
$query = mysqli_query($connection,
    "SELECT helpdesk.*, users.firstname, users.lastname
     FROM helpdesk
     JOIN users ON helpdesk.uid = users.uid
     ORDER BY helpdesk.id DESC"
);
?>

<?php if(isset($_GET['success'])){ ?>
<script>
alert("Ticket Updated Successfully!");
</script>
<?php } ?>

<?php if(isset($_GET['error'])){ ?>
<script>
alert("Error updating ticket!");
</script>
<?php } ?>


<!DOCTYPE html>
<html>
<head>
<title>Manage Support Tickets</title>

<style>

/* Container */
.manage-task-container {
    margin-left:60px;
    margin-top:20px;
    background:#ffffff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
}

.title {
    text-align:center;
    margin-bottom:20px;
    font-size:24px;
    color:#1e293b;
}

/* Table */
.manage-table {
    width:100%;
    border-collapse:collapse;
}

.manage-table thead {
    background-color:#1e293b;
    color:#ffffff;
}

.manage-table th,
.manage-table td {
    padding:12px;
    border-bottom:1px solid #e5e7eb;
    font-size:14px;
    text-align:left;
}

.manage-table tr:nth-child(even) {
    background-color:#f8fafc;
}

.manage-table tr:hover {
    background-color:#f1f5f9;
}

/* Inputs */
textarea,
select {
    width:100%;
    padding:8px;
    border:1px solid #d1d5db;
    border-radius:6px;
    font-size:14px;
}

textarea {
    resize:vertical;
}

/* Status Badges */
.ticket-status {
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
    color:white;
    display:inline-block;
    margin-top:6px;
}

.open { background-color:#f59e0b; }
.inprogress { background-color:#2563eb; }
.resolved { background-color:#16a34a; }

/* Buttons */
.edit-btn {
    padding:6px 12px;
    background-color:#2563eb;
    color:#ffffff;
    border-radius:4px;
    font-size:13px;
    border:none;
    cursor:pointer;
}

.edit-btn:hover {
    background-color:#1d4ed8;
}

.no-reply {
    color:#cbd5e1;
    font-style:italic;
}

</style>
</head>

<body>

<?php include 'sidebar.php'; ?>

<section class="section-1">
<h4 class="title">Manage Support Tickets</h4>

<div class="manage-task-container">

<table class="manage-table">

<thead>
<tr>
    <th>ID</th>
    <th>Employee</th>
    <th>Subject</th>
    <th>Message</th>
    <th>Status</th>
    <th>Reply</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($query)){ ?>

<tr>
<form method="POST">

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['firstname'].' '.$row['lastname']; ?></td>
<td><?php echo $row['subject']; ?></td>
<td><?php echo $row['message']; ?></td>

<td>
    <!-- Status Dropdown -->
    <select name="status">
        <option value="Open" <?php if($row['status']=='Open') echo 'selected'; ?>>Open</option>
        <option value="in_progress" <?php if($row['status']=='in_progress') echo 'selected'; ?>>In Progress</option>
        <option value="resolved" <?php if($row['status']=='resolved') echo 'selected'; ?>>Resolved</option>
    </select>

    <!-- Status Badge -->
    <?php
    $badgeClass = '';
    if($row['status'] == 'Open'){
        $badgeClass = 'open';
    } elseif($row['status'] == 'in_progress'){
        $badgeClass = 'in_progress';
    } elseif($row['status'] == 'resolved'){
        $badgeClass = 'resolved';
    }
    ?>

    <span class="ticket-status <?php echo $badgeClass; ?>">
        <?php echo $row['status']; ?>
    </span>
</td>

<td>
    <textarea name="reply"><?php echo $row['reply']; ?></textarea>

    <?php if(empty($row['reply'])){ ?>
        <div class="no-reply">No reply yet</div>
    <?php } ?>
</td>

<td>
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    <button type="submit" name="update_ticket" class="edit-btn">Update</button>
</td>

</form>
</tr>

<?php } ?>

</tbody>
</table>

</div>
</section>

</body>
</html>
