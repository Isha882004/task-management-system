<?php
include('../includes/connection.php');
session_start();

if(!isset($_SESSION['uid'])){
    header("Location: ../login.php");
    exit();
}

if(!isset($_GET['id'])){
    header("Location: manage-task.php");
    exit();
}

$id = $_GET['id'];

/* ================= FETCH EXISTING DATA ================= */

$query = "SELECT * FROM tasks WHERE id = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    echo "Task not found";
    exit();
}

$task = $result->fetch_assoc();

/* ================= UPDATE LOGIC ================= */

if(isset($_POST['update_task'])){

    $title = $_POST['title'];
    $description = $_POST['description'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $assigned_to = $_POST['assigned_to'];
    $status = $_POST['status'];

    $update_query = "UPDATE tasks 
                     SET title=?, description=?, start_date=?, end_date=?, assigned_to=?, status=? 
                     WHERE id=?";

    $stmt = $connection->prepare($update_query);
    $stmt->bind_param("ssssisi", 
        $title, 
        $description, 
        $start_date, 
        $end_date, 
        $assigned_to, 
        $status, 
        $id
    );

   if($stmt->execute()){
    echo "<script>
            alert('Task Updated Successfully');
            window.location.href='manage_task.php';
          </script>";
    exit();
}

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>edit</title>
</head>
<body>
    
    <style>
    .title {
    text-align: center;
    margin-bottom: 20px;
    font-size: 24px;
    color: #1e293b;
}
.task-form-container {
    max-width: 650px;
    background: #ffffff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    margin-top: 20px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
    font-size: 14px;
    color: #1e293b;
}

.form-input {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 14px;
    transition: 0.3s ease;
}

.form-input:focus {
    border-color: #2563eb;
    outline: none;
    box-shadow: 0 0 0 2px rgba(37,99,235,0.15);
}

textarea.form-input {
    resize: vertical;
}

.create-task-btn {
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    background-color: #2563eb;
    color: #ffffff;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s ease;
}

.create-task-btn:hover {
    background-color: #1d4ed8;
}
</style>
<h4 class="title">Edit Task</h4>
   <section class="section-1">
    

    <div class="task-form-container">
        <form action="" method="POST">

            <div class="form-group">
                <label>Task ID</label>
                <input type="text" 
                       name="task_id" 
                       class="form-input"
                       value="<?php echo $task['task_id']; ?>" 
                       readonly>
            </div>

            <div class="form-group">
                <label>Title</label>
                <input type="text" 
                       name="title" 
                       class="form-input"
                       value="<?php echo $task['title']; ?>" 
                       required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" 
                          rows="5" 
                          class="form-input"
                          required><?php echo $task['description']; ?></textarea>
            </div>

            <div class="form-group">
                <label>Start Date</label>
                <input type="date" 
                       name="start_date" 
                       class="form-input"
                       value="<?php echo $task['start_date']; ?>" 
                       required>
            </div>

            <div class="form-group">
                <label>End Date</label>
                <input type="date" 
                       name="end_date" 
                       class="form-input"
                       value="<?php echo $task['end_date']; ?>" 
                       required>
            </div>

            <div class="form-group">
                <label>Assign To</label>
                <select name="assigned_to" class="form-input" required>
                    <?php
                    $emp_query = "SELECT uid, firstname FROM users WHERE role='employee'";
                    $emp_result = mysqli_query($connection, $emp_query);

                    while($emp = mysqli_fetch_assoc($emp_result)){
                        $selected = ($emp['uid'] == $task['assigned_to']) ? "selected" : "";
                        echo "<option value='{$emp['uid']}' $selected>{$emp['firstname']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-input" required>
                    <option value="pending" <?php if($task['status']=='pending') echo 'selected'; ?>>Pending</option>
                    <option value="in_progress" <?php if($task['status']=='in_progress') echo 'selected'; ?>>In Progress</option>
                    <option value="completed" <?php if($task['status']=='completed') echo 'selected'; ?>>Completed</option>
                </select>
            </div>

            <button type="submit" name="update_task" class="create-task-btn">
                Update Task
            </button>

        </form>
    </div>
</section>

</body>
</html>
