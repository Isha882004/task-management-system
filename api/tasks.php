<?php
// echo json_encode([
//     "session_role" => $_SESSION['role'] ?? null,
//     "header_role" => $headers['Role'] ?? null,
//     "final_role" => $role
// ]);
// exit;

header("Content-Type: application/json");
require_once("../includes/connection.php");
session_start();

// ================= ROLE CHECK =================
// Fetch role from session if logged in, else from header (for API testing)
$headers = array_change_key_case(getallheaders(), CASE_LOWER);

$role = $_SESSION['role'] ?? ($headers['role'] ?? 'guest');
$user_id = $_SESSION['uid'] ?? intval($headers['uid'] ?? 0);


$method = $_SERVER['REQUEST_METHOD'];

// ================= API SWITCH =================
switch($method) {

    // ================= GET TASKS =================
    case 'GET':
        if($role !== 'employee' && $role !== 'manager'){
            http_response_code(403);
            echo json_encode(["error"=>"Access denied"]);
            exit;
        }

        if(isset($_GET['id'])){
            $id = intval($_GET['id']);
            // Manager can fetch any task, Employee only fetch if assigned
            if($role === 'employee'){
                $stmt = $connection->prepare("SELECT * FROM tasks WHERE id=? AND assigned_to=?");
                if(!$stmt){ echo json_encode(["error"=>$connection->error]); exit; }
                $stmt->bind_param("ii", $id, $user_id);
            } else {
                $stmt = $connection->prepare("SELECT * FROM tasks WHERE id=?");
                if(!$stmt){ echo json_encode(["error"=>$connection->error]); exit; }
                $stmt->bind_param("i", $id);
            }
        } else {
            // Fetch all tasks
            if($role === 'employee'){
                $stmt = $connection->prepare("SELECT * FROM tasks WHERE assigned_to=?");
                if(!$stmt){ echo json_encode(["error"=>$connection->error]); exit; }
                $stmt->bind_param("i", $user_id);
            } else {
                $stmt = $connection->prepare("SELECT * FROM tasks");
                if(!$stmt){ echo json_encode(["error"=>$connection->error]); exit; }
            }
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_all(MYSQLI_ASSOC);
        echo json_encode($data);
        $stmt->close();
        break;

    // ================= POST CREATE TASK =================
    case 'POST':
        if($role !== 'manager'){
            http_response_code(403);
            echo json_encode(["error"=>"Only managers can create tasks"]);
            exit;
        }

        $data = json_decode(file_get_contents("php://input"), true);

        // Validate required fields
        $task_id = $data['task_id'] ?? '';
        $title = $data['title'] ?? '';
        $description = $data['description'] ?? '';
        $start_date = $data['start_date'] ?? '';
        $end_date = $data['end_date'] ?? '';
        $assigned_to = intval($data['assigned_to'] ?? 0);
        $created_by = $user_id;
        $status = 'Pending';

        $stmt = $connection->prepare("
            INSERT INTO tasks 
            (task_id, title, description, start_date, end_date, assigned_to, created_by, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        if(!$stmt){ echo json_encode(["error"=>$connection->error]); exit; }

        $stmt->bind_param(
            "sssssiss",
            $task_id,
            $title,
            $description,
            $start_date,
            $end_date,
            $assigned_to,
            $created_by,
            $status
        );

        if($stmt->execute()){
            echo json_encode(["message"=>"Task created", "id"=>$stmt->insert_id]);
        } else {
            echo json_encode(["error"=>$stmt->error]);
        }
        $stmt->close();
        break;

    // ================= PUT UPDATE TASK =================
   case 'PUT':

    parse_str($_SERVER['QUERY_STRING'], $params);
    $id = intval($params['id'] ?? 0);

    $data = json_decode(file_get_contents("php://input"), true);

    if($role === 'employee'){

        // Employee can update ONLY their own task status

        $status = $data['status'] ?? '';

        if(empty($status)){
            http_response_code(400);
            echo json_encode(["error"=>"Status is required"]);
            exit;
        }

        $stmt = $connection->prepare("
            UPDATE tasks 
            SET status=? 
            WHERE id=? AND assigned_to=?
        ");

        if(!$stmt){
            echo json_encode(["error"=>$connection->error]);
            exit;
        }

        $stmt->bind_param("sii", $status, $id, $user_id);

    } 
    else if($role === 'manager'){

        // Manager can update full task

        $title = $data['title'] ?? '';
        $description = $data['description'] ?? '';
        $start_date = $data['start_date'] ?? '';
        $end_date = $data['end_date'] ?? '';
        $assigned_to = intval($data['assigned_to'] ?? 0);
        $status = $data['status'] ?? 'Pending';

        $stmt = $connection->prepare("
            UPDATE tasks 
            SET title=?, description=?, start_date=?, end_date=?, assigned_to=?, status=? 
            WHERE id=?
        ");

        if(!$stmt){
            echo json_encode(["error"=>$connection->error]);
            exit;
        }

        $stmt->bind_param(
            "ssssisi",
            $title,
            $description,
            $start_date,
            $end_date,
            $assigned_to,
            $status,
            $id
        );
    }
    else{
        http_response_code(403);
        echo json_encode(["error"=>"Access denied"]);
        exit;
    }

    if($stmt->execute()){
        if($stmt->affected_rows > 0){
            echo json_encode(["message"=>"Task updated successfully"]);
        } else {
            echo json_encode(["error"=>"No permission or task not found"]);
        }
    } else {
        echo json_encode(["error"=>$stmt->error]);
    }

    $stmt->close();
    break;


    // ================= DELETE TASK =================
    case 'DELETE':
        if($role !== 'manager'){
            http_response_code(403);
            echo json_encode(["error"=>"Only managers can delete tasks"]);
            exit;
        }

        parse_str($_SERVER['QUERY_STRING'], $params);
        $id = intval($params['id'] ?? 0);

        $stmt = $connection->prepare("DELETE FROM tasks WHERE id=?");
        if(!$stmt){ echo json_encode(["error"=>$connection->error]); exit; }

        $stmt->bind_param("i", $id);

        if($stmt->execute()){
            echo json_encode(["message"=>"Task deleted"]);
        } else {
            echo json_encode(["error"=>$stmt->error]);
        }
        $stmt->close();
        break;

    // ================= INVALID METHOD =================
    default:
        http_response_code(405);
        echo json_encode(["error"=>"Invalid request method"]);
}

$connection->close();
