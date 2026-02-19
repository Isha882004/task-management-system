<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Task System</title>

<link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    margin: 0;
    padding-top: 50px; /* navbar height */
}

/* Navbar */
.navbar {
    height: 50px;
}

/* Sidebar */
.sidebar {
    position: fixed;
    top: 50px;
    left: 0;
    width: 210px;
    height: 100%;
    background: #fff;
    padding-top: 20px;
}



/* Sidebar links */
.sidebar ul {
    list-style: none;
    padding: 0;
}

.sidebar ul li a {
    display: block;
    padding: 12px 20px;
    color: #fff;
    text-decoration: none;
}
.sidebar > ul>li > a {
    color: #0c0fa1;
}
.sidebar ul li a:hover,
.sidebar ul li.active a {
    background: #428bca;

}

/* Main Content */
.main-content {
    margin-left: 100px;   /* same as sidebar width */
    padding: 15px;
    min-height: 100vh;
    background: #f4f6f9;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-inverse navbar-fixed-top">
  <div class="container-fluid">
    <div class="navbar-header">
      <a class="navbar-brand">Task Management</a>
    </div>
    <ul class="nav navbar-nav navbar-right">
      <li><a href="dashboard.php">Dashboard</a></li>
      <li><a href="profile.php">Profile</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </div>
</nav>

<!-- SIDEBAR -->
<div class="sidebar">
  <ul>
    <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
      <a href="dashboard.php">Dashboard</a>
    </li>

    <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'task.php' ? 'active' : ''; ?>">
      <a href="task.php">MY Task</a>
    </li>

    <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'apply.php' ? 'active' : ''; ?>">
      <a href="apply.php">Apply Leave</a>
    </li>
    <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'leave.php' ? 'active' : ''; ?>">
      <a href="leave.php">Leave Status</a>
    </li>
     <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'attendance.php' ? 'active' : ''; ?>">
      <a href="attendance.php">Attendance</a>
    </li>
    <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'helpdesk.php' ? 'active' : ''; ?>">
      <a href="helpdesk.php">Support</a>
    </li>
  </ul>
</div>

<!-- MAIN CONTENT START -->
<div class="main-content">
