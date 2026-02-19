<?php
include("includes/connection.php"); // your MySQLi connection
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['login'])) {

    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = trim($_POST['role'] ?? '');

    // Prepare SQL using MySQLi
    $stmt = $connection->prepare("SELECT uid, firstname, email, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    
    // Fetch result properly for MySQLi
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $stored_password = $row['password'];
        $stored_role = $row['role'];
        $uid = $row['uid'];

        // Check password and role
 if (password_verify($password, $stored_password) && $role === $stored_role) {
            $_SESSION['uid'] = $uid;
            $_SESSION['role'] = $stored_role;
            $_SESSION['email'] = $email;

            // Redirect based on role
            if ($stored_role == 'manager') {
                echo "
                <script>
                    alert('Login Successful! Role = Manager');
                    window.location.href = 'http://localhost/task%20management%20system/employee/admin_dashboard.php';
                </script>
                ";
            } else if ($stored_role == 'employee') {
                echo "
                <script>
                    alert('Login Successful! Role = Employee');
                    window.location.href = 'http://localhost/task%20management%20system/employee/dashboard.php';
                </script>
                ";
            }
        } else {
            echo "
            <script>
                alert('Login Failed! Incorrect email/password or role.');
                window.location.href = 'http://localhost/task%20management%20system/login.php';
            </script>
            ";
        }

    } else {
        echo "
        <script>
            alert('Login Failed! User not found.');
            window.location.href = 'http://localhost/task%20management%20system/login.php';
        </script>
        ";
    }

    $stmt->close();
}
?>



<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task management system</title>
   
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css" rel="stylesheet"/>


</head>
<body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.js"></script>
   <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet"/>
 <style>

.border-md {
    border-width: 2px;
}

.btn-facebook {
    background: #405D9D;
    border: none;
}
.signup-box {
    background: #ffffff;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    border: 1px solid #eee;
}


.btn-facebook:hover, .btn-facebook:focus {
    background: #314879;
}

.btn-twitter {
    background: #42AEEC;
    border: none;
}

.btn-twitter:hover, .btn-twitter:focus {
    background: #1799e4;
}


body {
    min-height: 100vh;
}

.form-control:not(select) {
    padding: 1.5rem 0.5rem;
}

select.form-control {
    height: 52px;
    padding-left: 0.5rem;
}

.form-control::placeholder {
    color: #ccc;
    font-weight: bold;
    font-size: 0.9rem;
}
.form-control:focus {
    box-shadow: none;
}


</style>


<div class="container">
    <div class="row py-5 mt-4 align-items-center">
        <!-- For Demo Purpose -->
        <div class="col-md-5 pr-lg-5 mb-5 mb-md-0">
            <img src="https://img.freepik.com/premium-vector/professional-logo-design-your-business-company_730819-8.jpg?w=2000" alt="" class="img-fluid mb-3 d-none d-md-block">
           
        </div>

        <!-- Registeration Form -->
        <div class="col-md-7 col-lg-6 ml-auto">
                <div class="signup-box">
            <form action="login.php" method="post">
                <h3 class="text-center mb-4">Login</h3>

                <div class="row">

                    <!-- Email Address -->
                    <div class="input-group col-lg-12 mb-4">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white px-4 border-md border-right-0">
                                <i class="fa fa-envelope text-muted"></i>
                            </span>
                        </div>
                        <input id="email" type="email" name="email" placeholder="Email Address" class="form-control bg-white border-left-0 border-md">
                    </div>

                    <!-- Password -->
                    <div class="input-group col-lg-6 mb-4">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white px-4 border-md border-right-0">
                                <i class="fa fa-lock text-muted"></i>
                            </span>
                        </div>
                        <input id="password" type="password" name="password" placeholder="Password" class="form-control bg-white border-left-0 border-md">
                    </div>
                    <div class="input-group col-lg-12 mb-4">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white px-4 border-md border-right-0">
                                <i class="fa fa-black-tie text-muted"></i>
                            </span>
                        </div>
                        <select id="role" name="role" class="form-control custom-select bg-white border-left-0 border-md" required="">
                            <option value="">Role</option>
                            <option value="manager">manager</option>
                             <option value="employee">employee</option>
                           
                        </select>
                    </div>

                    
                    <!-- Submit Button -->
                    <div class="form-group col-lg-12 mx-auto mb-0">
                      <button type="submit" name="login" class="btn btn-primary btn-block py-2 font-weight-bold">
                            Login
</button>
                    </div>
                      <!-- Divider Text -->
                    <div class="form-group col-lg-12 mx-auto d-flex align-items-center my-4">
                        <div class="border-bottom w-100 ml-5"></div>
                        <span class="px-2 small text-muted font-weight-bold text-muted">OR</span>
                        <div class="border-bottom w-100 mr-5"></div>
                    </div>
                     <!-- Already Registered -->
                    <div class="text-center w-100">
                        <p class="text-muted font-weight-bold">Create Your Account <a href="index.php" class="text-primary ml-2">Sign Up</a></p>
                    </div> 
                   </div>
            </form>
</div>
        </div>
    </div>
</div>


</body>
</html>