<?php
require_once '../includes/config.php';

 $action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'add':
        // Add new student
        $registrationNo = $_POST['registrationNo'];
        $firstName = $_POST['firstName'];
        $lastName = $_POST['lastName'];
        $department = $_POST['department'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        
        $sql = "INSERT INTO student (Registration_No, Fname, Lname, Student_Department, Email, Phone) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $registrationNo, $firstName, $lastName, $department, $email, $phone);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Student added successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error adding student: ' . $conn->error]);
        }
        
        $stmt->close();
        break;
        
    case 'edit':
        // Edit student
        $id = $_POST['id'];
        $firstName = $_POST['firstName'];
        $lastName = $_POST['lastName'];
        $department = $_POST['department'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        
        $sql = "UPDATE student SET Fname=?, Lname=?, Student_Department=?, Email=?, Phone=? WHERE Registration_No=?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $firstName, $lastName, $department, $email, $phone, $id);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Student updated successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error updating student: ' . $conn->error]);
        }
        
        $stmt->close();
        break;
        
    case 'delete':
        // Delete student
        $id = $_GET['id'];
        
        $sql = "DELETE FROM student WHERE Registration_No=?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Student deleted successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error deleting student: ' . $conn->error]);
        }
        
        $stmt->close();
        break;
        
    case 'get':
        // Get student details
        $id = $_GET['id'];
        
        $sql = "SELECT * FROM student WHERE Registration_No=?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $student = $result->fetch_assoc();
            echo json_encode(['status' => 'success', 'data' => $student]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Student not found']);
        }
        
        $stmt->close();
        break;
        
    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
        break;
}

 $conn->close();
?>