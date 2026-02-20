<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include('../includes/connection.php');

/* Role Protection */
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'manager'){
    header("Location: ../login.php");
    exit();
}

/* Create Task */
if(isset($_POST['create_task'])){

    $task_id     = $_POST['task_id'];
    $title       = $_POST['title'];
    $description = $_POST['description'];
    $start_date  = $_POST['start_date'];
    $end_date    = $_POST['end_date'];
    $assigned_to = $_POST['assigned_to'];
    $created_by  = $_SESSION['uid'];

    $stmt = $connection->prepare("INSERT INTO tasks 
        (task_id, title, description, start_date, end_date, assigned_to, created_by, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");

    $stmt->bind_param("sssssii", 
        $task_id, 
        $title, 
        $description, 
        $start_date, 
        $end_date, 
        $assigned_to, 
        $created_by
    );

    if($stmt->execute()){
        echo "<script>
                alert('Task Created Successfully');
                window.location.href='create.php';
              </script>";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Create Task</title>

<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded" />

<style>

body {
  margin: 0;
  font-family: Poppins, sans-serif;
  background: #f2f2f2;
}

/* Navbar */
.navbar {
  position: fixed;
  top: 0;
  width: 100%;
  height: 60px;
  background: #111827;
  color: white;
  line-height: 60px;
  padding-left: 20px;
  z-index: 1000;
}

/* Sidebar */
.sidebar {
  position: fixed;
  top: 60px;
  left: 0;
  width: 270px;
  height: calc(100vh - 60px);
  background: #151A2D;
  transition: 0.4s;
}


/* Form Styling */
.task-form-container {
  background: #fff;
  padding: 15px;
  border-radius: 8px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
    font-size: 14px;
}

.form-input {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 14px;
}

.form-input:focus {
    border-color: #2563eb;
    outline: none;
}

.create-task-btn {
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    background-color: #2563eb;
    color: #ffffff;
    font-weight: 600;
    cursor: pointer;
}

.create-task-btn:hover {
    background-color: #1d4ed8;
}
.title {
    text-align: center;
    margin-bottom: 20px;
    font-size: 24px;
    color: #1e293b;
}
</style>
</head>

<body>
   <h3 class="title">Create New Task</h3>
<?php include 'sidebar.php'; ?>

<div class="main-content">
<section class="section-1">
 
<div style="background:#fff; padding:20px; border-radius:8px; max-width:700px; margin-left=40px">
   
    <div class="task-form-container">
        <form method="POST">

            <div class="form-group"> 
                <label>Task ID</label>
                 <input type="text" name="task_id" class="form-input" 
                 placeholder="Enter Task ID" required> 
        </div>

          <div class="form-group">
             <label>Title</label>
              <input type="text" name="title" class="form-input" placeholder="Enter Task Title" required>
               </div>
                <div class="form-group">
                     <label>Description</label>
                      <textarea name="description" rows="5" class="form-input" placeholder="Enter Task Description" required>

                      </textarea>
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
         <label>Assign to Employee</label>
          <select name="assigned_to" class="form-input" required>
             <option >-Select -</option>
              <?php
                    $query = "SELECT uid, firstname FROM users WHERE role='employee'";
                    $result = mysqli_query($connection, $query);

                    while($row = mysqli_fetch_assoc($result)){
                        echo "<option value='".$row['uid']."'>".$row['firstname']."</option>";
                    }
                    ?>
                </select>
            </div>

            <button type="submit" name="create_task" class="create-task-btn">
                Create Task
            </button>

        </form>
    </div>

</div>

</body>
</html>

