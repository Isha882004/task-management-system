<?php
session_start();
include("../includes/connection.php");

// Check login
if(!isset($_SESSION['uid'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['uid'];
$date = date("Y-m-d");
$current_time = date("H:i:s");

// Check today's attendance
$checkQuery = mysqli_query($connection, 
    "SELECT * FROM attendance 
     WHERE uid='$user_id' 
     AND attendance_date='$date'"
);

$todayAttendance = mysqli_fetch_assoc($checkQuery);
$alreadyMarked = mysqli_num_rows($checkQuery) > 0;

// Handle Check In
if(isset($_POST['checkin']) && !$alreadyMarked){
    mysqli_query($connection, 
        "INSERT INTO attendance (uid, attendance_date, check_in, status) 
         VALUES ('$user_id', '$date', '$current_time', 'Present')"
    );
    header("Location: attendance.php");
    exit();
}

// Handle Check Out
if(isset($_POST['checkout']) && $alreadyMarked && empty($todayAttendance['check_out'])){
    mysqli_query($connection, 
        "UPDATE attendance 
         SET check_out='$current_time' 
         WHERE uid='$user_id' 
         AND attendance_date='$date'"
    );
    header("Location: attendance.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }
       .container {
    background: #ffffff;
    padding: 20px;
    border-radius: 8px;
    width: calc(100% - 220px);
    margin-left: 220px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

        h2 {
            margin-top: 0;
        }
        button {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }
        .checkin {
            background-color: #28a745;
            color: white;
        }
        .checkout {
            background-color: #dc3545;
            color: white;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 8px;
            text-align: center;
        }
        .status {
            margin-top: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <?php include 'layout.php'; ?>
<div class="container">
<div class="main-content">
    <h2>Attendance System</h2>
    <p><strong>Today:</strong> <?php echo $date; ?></p>

    <?php if(!$alreadyMarked): ?>
        <form method="POST">
            <button type="submit" name="checkin" class="checkin">
                Check In
            </button>
        </form>

    <?php elseif($alreadyMarked && empty($todayAttendance['check_out'])): ?>
        <div class="status">
            Checked In at: <?php echo $todayAttendance['check_in']; ?>
        </div>
        <form method="POST">
            <button type="submit" name="checkout" class="checkout">
                Check Out
            </button>
        </form>

    <?php else: ?>
        <div class="status">
            ✔ Attendance Completed Today  
            <br>
            Check In: <?php echo $todayAttendance['check_in']; ?>  
            <br>
            Check Out: <?php echo $todayAttendance['check_out']; ?>
        </div>
    <?php endif; ?>

    <h3>Attendance History</h3>

    <table>
        <tr>
            <th>Date</th>
            <th>Check In</th>
            <th>Check Out</th>
            <th>Status</th>
        </tr>

        <?php
        $historyQuery = mysqli_query($connection, 
            "SELECT * FROM attendance 
             WHERE uid='$user_id' 
             ORDER BY attendance_date DESC"
        );

        while($row = mysqli_fetch_assoc($historyQuery)){
            echo "<tr>
                    <td>{$row['attendance_date']}</td>
                    <td>{$row['check_in']}</td>
                    <td>{$row['check_out']}</td>
                    <td>{$row['status']}</td>
                  </tr>";
        }
        ?>
    </table>

</div>

</body>
</html>
