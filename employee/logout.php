<?php
session_start();

// If user clicks YES
if (isset($_POST['confirm_logout'])) {

    // Clear all session variables
    $_SESSION = [];

    // Destroy session cookie (secure way)
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }

    // Destroy session
    session_destroy();

    // Redirect to login page
    header("Location: ../login.php");
    exit();
}

// If user clicks CANCEL
if (isset($_POST['cancel_logout'])) {

    if ($_SESSION['role'] === 'manager') {
        header("Location: admin_dashboard.php");
    } elseif ($_SESSION['role'] === 'employee') {
        header("Location: dashboard.php");
    } else {
        header("Location: ../login.php");
    }
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Confirm Logout</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .box {
            background: white;
            padding: 30px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 300px;
        }

        .btn {
            padding: 8px 15px;
            margin: 10px;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }

        .yes {
            background-color: #d9534f;
            color: white;
        }

        .no {
            background-color: gray;
            color: white;
        }
    </style>
</head>
<body>

<div class="box">
    <h3>Are you sure you want to logout?</h3>

    <form method="POST">
        <button type="submit" name="confirm_logout" class="btn yes">
            Yes, Logout
        </button>

        <button type="submit" name="cancel_logout" class="btn no">
            Cancel
        </button>
    </form>
</div>

</body>
</html>




<!-- <?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

session_start();


include("includes/connection.php");

if (isset($_POST['login'])) 
{


    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);

    if (empty($email) || empty($password) || empty($role)) {
        $error = "All fields are required.";
    } else {

       $stmt = $connection->prepare("SELECT uid, firstname, email, password, role FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {

    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {

        if (strtolower(trim($role)) === strtolower(trim($user['role']))) {

            $_SESSION['uid'] = $user['uid'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            header("Location: employee/dashboard.php");
            exit();

        } else {
            $error = "Role mismatch.";
        }

    } else {
        $error = "Wrong password.";
    }

} else {
    $error = "User not found.";
}


        $stmt->close();
    }
}
?> -->