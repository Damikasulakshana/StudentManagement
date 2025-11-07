<?php
require_once '../includes/config.php';

 $action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'add':
        // Add new course
        $courseCode = $_POST['courseCode'];
        $courseName = $_POST['courseName'];
        $credits = $_POST['credits'];
        $department = $_POST['department'];
        $description = $_POST['description'];
        
        $sql = "INSERT INTO course_unit (Course_code, Course_Name, Credits, Department, Description) 
                VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssiss", $courseCode, $courseName, $credits, $department, $description);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Course added successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error adding course: ' . $conn->error]);
        }
        
        $stmt->close();
        break;
        
    case 'edit':
        // Edit course
        $id = $_POST['id'];
        $courseName = $_POST['courseName'];
        $credits = $_POST['credits'];
        $department = $_POST['department'];
        $description = $_POST['description'];
        
        $sql = "UPDATE course_unit SET Course_Name=?, Credits=?, Department=?, Description=? WHERE Course_code=?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sisss", $courseName, $credits, $department, $description, $id);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Course updated successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error updating course: ' . $conn->error]);
        }
        
        $stmt->close();
        break;
        
    case 'delete':
        // Delete course
        $id = $_GET['id'];
        
        $sql = "DELETE FROM course_unit WHERE Course_code=?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Course deleted successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error deleting course: ' . $conn->error]);
        }
        
        $stmt->close();
        break;
        
    case 'get':
        // Get course details
        $id = $_GET['id'];
        
        $sql = "SELECT * FROM course_unit WHERE Course_code=?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $course = $result->fetch_assoc();
            echo json_encode(['status' => 'success', 'data' => $course]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Course not found']);
        }
        
        $stmt->close();
        break;
        
    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
        break;
}

 $conn->close();
?>