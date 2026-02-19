<?php
session_start();
include("../includes/connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $employee_id = $_SESSION['uid'];
    $subject = trim($_POST['subject']);
    $description = trim($_POST['description']);
    $start_date = $_POST['start_date']; // YYYY-MM-DD
    $end_date = $_POST['end_date'];     // YYYY-MM-DD
    $duration = trim($_POST['duration']); // Number of days or text
 

    // Insert into leaves table
    $stmt = $connection->prepare("
    INSERT INTO leaves 
    (employee_id, subject, description, start_date, end_date, duration, status, applied_at) 
    VALUES (?, ?, ?, ?, ?, ?, 'pending', NOW())
");

    if(!$stmt){
        die("Prepare failed: " . $connection->error);
    }

    $stmt->bind_param("isssss", $employee_id, $subject, $description, $start_date, $end_date, $duration);

    if($stmt->execute()){
        echo "<script>
                alert('Leave request submitted successfully!');
                window.location.href='leave.php';
              </script>";
    } else {
        echo "<script>
                alert('Failed to submit leave request. Please try again.');
              </script>";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Apply Leave</title>
<style>
.leave-form-container {
    max-width: 600px;
    background: #ffffff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    margin-top: 20px;
    margin-left: 320px;
}
.form-group { margin-bottom: 20px; }
.form-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; color: #334155; }
.form-input { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; transition: 0.3s ease; }
.form-input:focus { border-color: #2563eb; outline: none; box-shadow: 0 0 0 2px rgba(37,99,235,0.15); }
textarea.form-input { resize: vertical; }
.submit-btn { padding: 10px 18px; border: none; border-radius: 6px; background-color: #2563eb; color: #ffffff; font-size: 14px; cursor: pointer; transition: 0.3s ease; }
.submit-btn:hover { background-color: #1d4ed8; }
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
    <h4 class="title">Apply for Leave</h4>
<section class="section-1">
    
    <div class="leave-form-container">
        <form action="" method="POST">

            <div class="form-group">
                <label>Subject</label>
                <input type="text" name="subject" class="form-input" placeholder="Enter leave subject" required>
            </div>

            <div class="form-group">
                <label>Description / Reason</label>
                <textarea name="description" rows="4" class="form-input" placeholder="Enter detailed reason for leave" required></textarea>
            </div>

            <div class="form-group">
                <label>Start Date</label>
                <input type="date" name="start_date" class="form-input" required>
            </div>

            <div class="form-group">
                <label>End Date</label>
                <input type="date" name="end_date" class="form-input" required>
            </div>

            <div class="form-group">
                <label>Duration</label>
                <input type="text" name="duration" class="form-input" placeholder="Number of days or text like '6 days'" required>
            </div>

            <div class="form-group">
                <button type="submit" class="submit-btn">Submit Leave Request</button>
            </div>

        </form>
    </div>
</section>
</body>
</html>
