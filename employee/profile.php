<?php
session_start();

include("../includes/connection.php");


// If not logged in

if (!isset($_SESSION['uid'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['uid'];

$query = "SELECT * FROM users WHERE uid = '$user_id'";
$result = mysqli_query($connection, $query);

if (!$result) {
    die("Query Failed: " . mysqli_error($connection));
}

if (mysqli_num_rows($result) == 0) {
    die("No matching user found.");
}

$user = mysqli_fetch_assoc($result);


if ($user['gender'] == 'female') {
    $profile_image = "https://img.icons8.com/bubbles/100/000000/user-female.png";
} else {
    $profile_image = "https://img.icons8.com/bubbles/100/000000/user.png";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Profile</title>

<style>
/* YOUR EXACT CSS */

body {
    background-color: #8d8c8a;
}


.padding {
    padding: 3rem !important;
}

.user-card-full {
    overflow: hidden;
}

.card {
    border-radius: 5px;
    box-shadow: 0 1px 20px 0 rgba(69,90,100,0.08);
    border: none;
    margin-bottom: 30px;
    background: #fff;
}

.user-card-full .user-profile {
    border-radius: 5px 0 0 5px;
}

.bg-c-lite-green {
    background: linear-gradient(to right, #ee5a6f, #f29263);
}

.user-profile {
    padding: 20px 0;
}

.card-block {
    padding: 1.25rem;
}

.m-b-25 {
    margin-bottom: 25px;
}

.img-radius {
    border-radius: 5px;
}

h6 {
    font-size: 14px;
}

.b-b-default {
    border-bottom: 1px solid #e0e0e0;
}

.f-w-600 {
    font-weight: 600;
}

.text-muted {
    color: #919aa3 !important;
}

.row {
    display: flex;
    flex-wrap: wrap;
}

.col-sm-4 {
    width: 35%;
}

.col-sm-8 {
    width: 65%;
}

.text-center {
    text-align: center;
}

.text-white {
    color: white;
}
</style>

</head>
<body>

<div class="page-content page-container">
<div class="padding">
<div class="row" style="justify-content:center;">
<div style="width:600px;">

<div class="card user-card-full">
<div class="row">

<!-- LEFT SIDE -->
<div class="col-sm-4 bg-c-lite-green user-profile">
<div class="card-block text-center text-white">

<div class="m-b-25">
<img src="<?php echo $profile_image; ?>" class="img-radius" width="100" height="100">
</div>

<h6 class="f-w-600">
<?php echo htmlspecialchars($user['firstname'] . " " . $user['lastname']); ?>
</h6>

<p><?php echo htmlspecialchars($user['role']); ?></p>

</div>
</div>

<!-- RIGHT SIDE -->
<div class="col-sm-8">
<div class="card-block">

<h6 class="m-b-20 p-b-5 b-b-default f-w-600">Information</h6>

<div class="row">

<div style="width:50%;">
<p class="f-w-600">First Name</p>
<h6 class="text-muted">
<?php echo htmlspecialchars($user['firstname']); ?>
</h6>
</div>

<div style="width:50%;">
<p class="f-w-600">Last Name</p>
<h6 class="text-muted">
<?php echo htmlspecialchars($user['lastname']); ?>
</h6>
</div>

<div style="width:50%; margin-top:15px;">
<p class="f-w-600">Email</p>
<h6 class="text-muted">
<?php echo htmlspecialchars($user['email']); ?>
</h6>
</div>

<div style="width:50%; margin-top:15px;">
<p class="f-w-600">Phone</p>
<h6 class="text-muted">
<?php echo htmlspecialchars($user['phone']); ?>
</h6>
</div>

<div style="width:50%; margin-top:15px;">
<p class="f-w-600">Role</p>
<h6 class="text-muted">
<?php echo htmlspecialchars($user['role']); ?>
</h6>
</div>

<div style="width:50%; margin-top:15px;">
<p class="f-w-600">Gender</p>
<h6 class="text-muted">
<?php echo htmlspecialchars($user['gender']); ?>
</h6>
</div>

</div>


</div>
</div>

</div>
</div>

</div>
</div>
</div>

</body>
</html>
