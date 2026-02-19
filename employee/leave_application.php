<?php
date_default_timezone_set('Asia/Kolkata'); // or your local timezone

session_start();

include("../includes/connection.php");
date_default_timezone_set('Asia/Kolkata'); // or your local timezone

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'manager') {
    echo "Access denied.";
    exit();
}

// Fetch leave requests
$query = "SELECT l.id, u.firstname, l.subject, l.description, l.start_date, l.end_date, l.applied_at, l.status
          FROM leaves l
          JOIN users u ON l.employee_id = u.uid
          ORDER BY l.applied_at DESC";

$result = $connection->query($query);
if (!$result) die("Query failed: " . $connection->error);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manager Leave Requests</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    margin: 0;
    padding: 0;
}

.section-1 {
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 10px;
    margin-top: 5px;
}

.title {
    text-align: center;
    margin-bottom: 20px;
    font-size: 24px;
    color: #1e293b;
}

.leave-manage-container {
    background: #ffffff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    overflow-x: auto;
}

.leave-manage-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1000px;
}

.leave-manage-table th,
.leave-manage-table td {
    padding: 12px 15px;
    border: 1px solid #e5e7eb;
    font-size: 14px;
    text-align: left;
}

.leave-manage-table thead {
    background-color: #1e293b;
    color: #ffffff;
}

.leave-manage-table tr:nth-child(even) { background-color: #f8fafc; }
.leave-manage-table tr:hover { background-color: #f1f5f9; }

.leave-status {
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    color: #ffffff;
}

.pending { background-color: #f59e0b; }
.approved { background-color: #16a34a; }
.rejected { background-color: #dc2626; }

.approve-btn,
.reject-btn {
    padding: 6px 12px;
    border-radius: 5px;
    color: #fff;
    border: none;
    font-size: 13px;
    cursor: pointer;
    margin-right: 5px;
    transition: 0.3s ease;
}

.approve-btn { background-color: #16a34a; }
.approve-btn:hover { background-color: #15803d; }

.reject-btn { background-color: #dc2626; }
.reject-btn:hover { background-color: #b91c1c; }

.disabled { background-color: #94a3b8 !important; cursor: not-allowed; }
</style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
<section class="section-1">
<h4 class="title">Employee Leave Requests</h4>
<div class="leave-manage-container">
<table class="leave-manage-table">
    <thead>
        <tr>
            <th>SR No</th>
            <th>Employee Name</th>
            <th>Subject</th>
            <th>Description</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Duration</th>
            <th>Applied Date</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
<?php
$sr = 1;
while ($row = $result->fetch_assoc()) {
    $status_class = strtolower($row['status']);
    $disabled = ($status_class != 'pending') ? 'disabled' : '';

    $start = new DateTime($row['start_date']);
    $end = new DateTime($row['end_date']);
    $interval = $start->diff($end);
    $duration = $interval->days + 1;

    echo "<tr data-id='{$row['id']}'>
        <td>{$sr}</td>
        <td>".htmlspecialchars($row['firstname'])."</td>
        <td>".htmlspecialchars($row['subject'])."</td>
        <td>".htmlspecialchars($row['description'])."</td>
        <td>".date('d M Y', strtotime($row['start_date']))."</td>
        <td>".date('d M Y', strtotime($row['end_date']))."</td>
        <td>{$duration} day".($duration>1?'s':'')."</td>
        <td>".date('d M Y ', strtotime($row['applied_at']))."</td>
        <td><span class='leave-status {$status_class}'>".ucfirst($row['status'])."</span></td>
        <td>
            <button class='approve-btn {$disabled}' {$disabled} onclick='updateLeave({$row['id']}, \"approved\")'>Approve</button>
            <button class='reject-btn {$disabled}' {$disabled} onclick='updateLeave({$row['id']}, \"rejected\")'>Reject</button>
        </td>
    </tr>";
    $sr++;
}
?>
    </tbody>
</table>
</div>
</section>

<script>
function updateLeave(id, status) {
    fetch('update_leave_status.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: `id=${id}&status=${status}`
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            // Update the status cell dynamically
            let row = document.querySelector(`tr[data-id='${id}']`);
            let statusCell = row.querySelector('.leave-status');
            statusCell.textContent = data.statusText;
            statusCell.className = `leave-status ${data.statusClass}`;

            // Disable buttons after action
            row.querySelectorAll('button').forEach(btn => btn.disabled = true);
            row.querySelectorAll('button').forEach(btn => btn.classList.add('disabled'));

            // Show popup
            alert(data.message);
        } else {
            alert(data.message);
        }
    })
    .catch(err => {
        alert("Error updating leave: " + err);
    });
}
</script>
</body>
</html>
