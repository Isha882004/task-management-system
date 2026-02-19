<?php
session_start();
include("../includes/connection.php");

$uid = $_SESSION['uid'] ?? 0;

$stmt = $connection->prepare("SELECT * FROM leaves WHERE employee_id = ? ORDER BY id DESC");
$stmt->bind_param("i", $uid);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Leave Status</title>
<style>
.leave-status-table {
    width: 100%;
    margin-left:105px;
    margin-right: 15px;
    border-collapse: collapse;
    margin-top: 20px;
    background: #ffffff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}
.leave-status-table thead {
    background-color: #1e293b;
    color: #ffffff;
}
.leave-status-table th, .leave-status-table td {
    padding: 12px 6px;
    text-align: left;
    font-size: 14px;
}
.leave-status-table tr:nth-child(even) {
    background-color: #f8fafc;
}
.leave-status-table tr:hover {
    background-color: #f1f5f9;
}
/* Status Styles */
.status {
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    color: #ffffff;
}
.approved { background-color: #16a34a; }
.rejected { background-color: #dc2626; }
.pending { background-color: #f59e0b; }
.title {
    text-align: center;
    margin-bottom: 20px;
    font-size: 24px;
    color: #1e293b;
}
</style>
</head>
<body>
    <?php include 'layout.php'; ?>
    <h4 class="title">My Leave Status</h4>
<section class="section-1">


<table class="leave-status-table">
    <thead>
        <tr>
            <th>SR No</th>
            <th>Subject</th>
            <th>Description</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Duration</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>

<?php
$sr = 1;
while ($row = $result->fetch_assoc()) {
    // Calculate duration in days
    $start = new DateTime($row['start_date']);
    $end = new DateTime($row['end_date']);
    $interval = $start->diff($end);
    $duration = $interval->days + 1; // inclusive

    // Status display
    $status = $row['status']; // pending / approved / rejected
    $statusClass = $status;   // CSS class
    if ($status == "approved") $icon = "✔ ";
    elseif ($status == "rejected") $icon = "✖ ";
    else $icon = "⏳ ";
?>

<tr>
    <td><?php echo $sr++; ?></td>
    <td><?php echo htmlspecialchars($row['subject']); ?></td>
    <td><?php echo htmlspecialchars($row['description']); ?></td>
    <td><?php echo date("d M Y", strtotime($row['start_date'])); ?></td>
    <td><?php echo date("d M Y", strtotime($row['end_date'])); ?></td>
    <td><?php echo $duration . " day" . ($duration > 1 ? "s" : ""); ?></td>
    <td>
        <span class="status <?php echo $statusClass; ?>">
            <?php echo $icon . ucfirst($status); ?>
        </span>
    </td>
</tr>

<?php } ?>

    </tbody>
</table>
</section>
</body>
</html>
