<?php
session_start();
include("../includes/connection.php");

if(!isset($_SESSION['uid']) || $_SESSION['role'] != 'manager'){
    header("Location: ../login.php");
    exit();
}

if(!isset($_GET['id'])){
    header("Location: user.php");
    exit();
}

$id = $_GET['id'];

$result = mysqli_query($connection,
    "SELECT * FROM users WHERE uid='$id' AND role='employee'"
);

$user = mysqli_fetch_assoc($result);

if(!$user){
    header("Location: user.php");
    exit();
}

if(isset($_POST['update_user'])){

    $firstname = $_POST['firstname'];
    $lastname  = $_POST['lastname'];
    $phone     = $_POST['phone'];
    $gender    = $_POST['gender'];
    $email     = $_POST['email'];

    $messages = [];

    // Check what actually changed
    if($firstname != $user['firstname']){
        $messages[] = "First name updated successfully";
    }

    if($lastname != $user['lastname']){
        $messages[] = "Last name updated successfully";
    }

    if($email != $user['email']){
        $messages[] = "Email updated successfully";
    }

    if($phone != $user['phone']){
        $messages[] = "Phone updated successfully";
    }

    if($gender != $user['gender']){
        $messages[] = "Gender updated successfully";
    }

    // If nothing changed, just redirect
    if(empty($messages)){
        header("Location: user.php");
        exit();
    }

    // Run update query
    mysqli_query($connection,
        "UPDATE users
         SET firstname='$firstname',
             lastname='$lastname',
             phone='$phone',
             gender='$gender',
             email='$email'
         WHERE uid='$id'"
    );

    // Convert messages to string and pass via URL
    $msg = urlencode(implode("<br>", $messages));
    header("Location: user.php?success=$msg");
    exit();

}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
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

.title {
    text-align: center;
    margin-bottom: 20px;
    font-size: 24px;
    color: #1e293b;
}

.form-group {
    margin-bottom: 15px;
}

input {
    width: 100%;
    padding: 8px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
}

.update-btn {
    background-color: #2563eb;
    color: white;
    padding: 8px 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

.update-btn:hover {
    background-color: #1d4ed8;
}
</style>

<?php include 'sidebar.php'; ?>

<section class="section-1">
<h4 class="title">Edit Employee</h4>

<div class="manage-task-container">

<form method="POST">

    <div class="form-group">
        <label>First Name</label>
        <input type="text" name="firstname"
               value="<?php echo $user['firstname']; ?>" required>
    </div>
    <div class="form-group">
        <label>Last Name</label>
        <input type="text" name="lastname"
               value="<?php echo $user['lastname']; ?>" required>
    </div>
    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email"
               value="<?php echo $user['email']; ?>" required>
    </div>
    <div class="form-group">
        <label>Contact</label>
        <input type="text" name="phone"
               value="<?php echo $user['phone']; ?>" required>
    </div>
    <div class="form-group">
        <label>Gender</label>
        <input type="text" name="gender"
               value="<?php echo $user['gender']; ?>" required>
    </div>

    <button type="submit" name="update_user" class="update-btn">
        Update User
    </button>

</form>

</div>
</section>

</body>
</html>
