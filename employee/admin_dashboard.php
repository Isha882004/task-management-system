<?php
session_start();
include("../includes/connection.php");

if (!isset($_SESSION['uid']) || $_SESSION['role'] !== 'manager') {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
  <link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>
<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>

<style>
body {
  padding-top: 50px;
}
body {
    background-image: url("https://tse3.mm.bing.net/th/id/OIP.U2lyjh5Qghv_FVqfXenVHwHaEo?cb=defcachec2&rs=1&pid=ImgDetMain&o=7&rm=3");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    /* Optional: slightly dim the image for better contrast */
    background-color: rgba(0,0,0,0.3);
}





.sub-header {
  padding-bottom: 10px;
  border-bottom: 1px solid #eee;
}

.navbar-fixed-top {
  border: 0;
}
.sidebar {
  display: none;
}
@media (min-width: 768px) {
  .sidebar {
    position: fixed;
    top: 51px;
    bottom: 0;
    left: 0;
    width: 210px;
    height: 100%;
    z-index: 1000;
    display: block;
    padding: 20px;
    overflow-x: hidden;
    overflow-y: auto; /* Scrollable contents if viewport is shorter than content. */
    background-color: #fff;
    border-right: 1px solid #eee;
  }
}

/* Sidebar navigation */
.nav-sidebar {
  margin-right: -21px; /* 20px padding + 1px border */
  margin-bottom: 20px;
  margin-left: -20px;
}
.nav-sidebar > li > a {
  padding-right: 20px;
  padding-left: 20px;
}
.nav-sidebar > li > a {
    color: #0c0fa1;
}
.nav-sidebar > .active > a,
.nav-sidebar > .active > a:hover,
.nav-sidebar > .active > a:focus {
 
  background-color: #428bca;
}


/*
 * Main content
 */

.main {
  padding: 20px;
}
@media (min-width: 768px) {
  .main {
    padding-right: 40px;
    padding-left: 40px;
  }
}
.main .page-header {
  margin-top: 0;
}


/*
 * Placeholder dashboard ideas
 */

.placeholders {
  margin-bottom: 30px;
  text-align: center;
}
.placeholders h4 {
  margin-bottom: 0;
}
.placeholder {
  margin-bottom: 20px;
}
.placeholder img {
  display: inline-block;
  border-radius: 50%;
}</style>

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="../../favicon.ico">
  </head>
<body>
<nav class="navbar navbar-inverse navbar-fixed-top">
      <div class="container-fluid">
        <div class="navbar-header">
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <a class="navbar-brand" href="#">Task management System</a>
        </div>
        <div id="navbar" class="navbar-collapse collapse">
          <ul class="nav navbar-nav navbar-right">
            <li><a href="admin_dashboard.php">Dashboard</a></li>
            <li><a href="profile.php">Profile</a></li>
            <li><a href="logout.php">Logout</a></li>
          </ul>
          <form class="navbar-form navbar-right">
            <input type="text" class="form-control" placeholder="Search...">
          </form>
        </div>
      </div>
    </nav>

    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-3 col-md-2 sidebar">
          <ul class="nav nav-sidebar">
            <li class="active"><a href="dashboard.php">Dashboard <span class="sr-only">(current)</span></a></li>
            <li><a href="create.php">Create Task</a></li>
            <li><a href="manage_task.php">Manage Task</a></li>
             <li><a href="user.php">Manage User</a></li>
            <li><a href="leave_application.php">Manage Leave</a></li>
            <li><a href="m_attendance.php">Attendance</a></li>
            <li><a href="m_helpdesk.php">Support</a></li>
            
          </ul>
        </div>
        <div class="col-sm-9 col-sm-offset-3 col-md-10 col-md-offset-2 main">
          <h1 class="page-header">Welcome</h1>
              <div class="row">
           <div class="col-xs-12 text-center">
  <img src="https://img.freepik.com/premium-vector/professional-logo-design-your-business-company_730819-8.jpg?w=2000" width="200" height="200"
       class="img-responsive center-block img-thumbnail"
       alt="Daily Tender Submission">

  <h4 class="text-primary" style="margin-top:15px;">
    Daily Tender Submission Required
  </h4>

  <p class="text-muted">
    All assigned tenders must be completed before leaving the system.
  </p>
</div>
</div>

          <h2 class="sub-header"></h2>
<div class="alert alert-cool">
  <strong>Important:</strong> You cannot leave the system until all
  assigned tenders are completed and submitted.
</div>

<div class="panel panel-default">
  <div class="panel-heading">
    <strong>Mandatory Daily Requirements</strong>
  </div>
  <div class="panel-body">
  <ul>
    <li>Review employee attendance records daily.</li>
    <li>Update and respond to support tickets promptly.</li>
    <li>Assign and monitor employee tasks.</li>
    <li>Approve or reject leave requests.</li>
    <li>Ensure all department operations run smoothly.</li>
  </ul>
</div>

</div>
<div class="alert alert-warning">
  <strong>Note:</strong> Incomplete submissions may affect reporting
  and performance tracking.
</div>

          </div>
        </div>
      </div>
    </div>
    <script>
       </script>
  </body>
</html>
