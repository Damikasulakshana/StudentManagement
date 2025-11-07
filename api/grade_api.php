<?php
require_once '../includes/config.php';

 $action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'assign':
        // Assign grade
        $studentId = $_POST['studentId'];
        $courseCode = $_POST['courseCode'];
        $caMark = $_POST['caMark'];
        $esaMark = $_POST['esaMark'];
        
        // Calculate total
        $total = $caMark + $esaMark;
        
        // Determine grade based on total
        if ($total >= 70) {
            $grade = 'A';
            $gradePoint = 4.0;
        } elseif ($total >= 60) {
            $grade = 'B';
            $gradePoint = 3.0;
        } elseif ($total >= 50) {
            $grade = 'C';
            $gradePoint = 2.0;
        } elseif ($total >= 40) {
            $grade = 'D';
            $gradePoint = 1.0;
        } else {
            $grade = 'F';
            $gradePoint = 0.0;
        }
        
        // Check if grade already exists for this student and course
        $checkSql = "SELECT * FROM grades WHERE ST_Id=? AND Course_code=?";
        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param("ss", $studentId, $courseCode);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
        
        if ($checkResult->num_rows > 0) {
            // Update existing grade
            $updateSql = "UPDATE grades SET CA_Mark=?, ESA_Mark=?, Total=?, Grade=?, Grade_Point=? 
                         WHERE ST_Id=? AND Course_code=?";
            $updateStmt = $conn->prepare($updateSql);
            $updateStmt->bind_param("dddsdss", $caMark, $esaMark, $total, $grade, $gradePoint, $studentId, $courseCode);
            
            if ($updateStmt->execute()) {
                echo json_encode(['status' => 'success', 'message' => 'Grade updated successfully']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Error updating grade: ' . $conn->error]);
            }
            
            $updateStmt->close();
        } else {
            // Insert new grade
            $insertSql = "INSERT INTO grades (ST_Id, Course_code, CA_Mark, ESA_Mark, Total, Grade, Grade_Point) 
                         VALUES (?, ?, ?, ?, ?, ?, ?)";
            $insertStmt = $conn->prepare($insertSql);
            $insertStmt->bind_param("ssddsds", $studentId, $courseCode, $caMark, $esaMark, $total, $grade, $gradePoint);
            
            if ($insertStmt->execute()) {
                echo json_encode(['status' => 'success', 'message' => 'Grade assigned successfully']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Error assigning grade: ' . $conn->error]);
            }
            
            $insertStmt->close();
        }
        
        $checkStmt->close();
        break;
        
    case 'report':
        // Generate grade report
        $courseCode = $_POST['courseCode'];
        
        // Get course details
        $courseSql = "SELECT * FROM course_unit WHERE Course_code=?";
        $courseStmt = $conn->prepare($courseSql);
        $courseStmt->bind_param("s", $courseCode);
        $courseStmt->execute();
        $courseResult = $courseStmt->get_result();
        $course = $courseResult->fetch_assoc();
        $courseStmt->close();
        
        // Get grades for this course
        $gradesSql = "SELECT g.*, s.Fname, s.Lname 
                     FROM grades g 
                     JOIN student s ON g.ST_Id = s.Registration_No 
                     WHERE g.Course_code=? 
                     ORDER BY s.Lname, s.Fname";
        $gradesStmt = $conn->prepare($gradesSql);
        $gradesStmt->bind_param("s", $courseCode);
        $gradesStmt->execute();
        $gradesResult = $gradesStmt->get_result();
        
        if ($gradesResult->num_rows > 0) {
            // Calculate grade statistics
            $totalStudents = $gradesResult->num_rows;
            $gradeCounts = [
                'A' => 0,
                'B' => 0,
                'C' => 0,
                'D' => 0,
                'F' => 0
            ];
            $totalGradePoints = 0;
            
            while ($row = $gradesResult->fetch_assoc()) {
                $gradeCounts[$row['Grade']]++;
                $totalGradePoints += $row['Grade_Point'];
            }
            
            $averageGPA = round($totalGradePoints / $totalStudents, 2);
            
            // Reset result pointer
            $gradesResult->data_seek(0);
            
            // Generate report HTML
            $html = '<div class="card">';
            $html .= '<div class="card-header bg-primary text-white">';
            $html .= '<h5 class="mb-0">Grade Report for ' . $course['Course_code'] . ' - ' . $course['Course_Name'] . '</h5>';
            $html .= '</div>';
            $html .= '<div class="card-body">';
            
            $html .= '<div class="row mb-3">';
            $html .= '<div class="col-md-3">';
            $html .= '<div class="card bg-success text-white">';
            $html .= '<div class="card-body text-center">';
            $html .= '<h5>' . $gradeCounts['A'] . '</h5>';
            $html .= '<p>Grade A</p>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '<div class="col-md-3">';
            $html .= '<div class="card bg-info text-white">';
            $html .= '<div class="card-body text-center">';
            $html .= '<h5>' . $gradeCounts['B'] . '</h5>';
            $html .= '<p>Grade B</p>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '<div class="col-md-3">';
            $html .= '<div class="card bg-primary text-white">';
            $html .= '<div class="card-body text-center">';
            $html .= '<h5>' . $gradeCounts['C'] . '</h5>';
            $html .= '<p>Grade C</p>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '<div class="col-md-3">';
            $html .= '<div class="card bg-warning text-white">';
            $html .= '<div class="card-body text-center">';
            $html .= '<h5>' . $averageGPA . '</h5>';
            $html .= '<p>Average GPA</p>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '</div>';
            
            $html .= '<div class="table-responsive mt-3">';
            $html .= '<table class="table table-bordered">';
            $html .= '<thead>';
            $html .= '<tr>';
            $html .= '<th>Student ID</th>';
            $html .= '<th>Name</th>';
            $html .= '<th>CA Mark</th>';
            $html .= '<th>ESA Mark</th>';
            $html .= '<th>Total</th>';
            $html .= '<th>Grade</th>';
            $html .= '<th>Grade Point</th>';
            $html .= '</tr>';
            $html .= '</thead>';
            $html .= '<tbody>';
            
            while ($row = $gradesResult->fetch_assoc()) {
                $html .= '<tr>';
                $html .= '<td>' . $row['ST_Id'] . '</td>';
                $html .= '<td>' . $row['Fname'] . ' ' . $row['Lname'] . '</td>';
                $html .= '<td>' . $row['CA_Mark'] . '</td>';
                $html .= '<td>' . $row['ESA_Mark'] . '</td>';
                $html .= '<td>' . $row['Total'] . '</td>';
                $html .= '<td><span class="badge bg-' . getGradeColor($row['Grade']) . '">' . $row['Grade'] . '</span></td>';
                $html .= '<td>' . $row['Grade_Point'] . '</td>';
                $html .= '</tr>';
            }
            
            $html .= '</tbody>';
            $html .= '</table>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '</div>';
            
            echo $html;
        } else {
            echo '<div class="alert alert-warning">No grade records found for this course.</div>';
        }
        
        $gradesStmt->close();
        break;
        
    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
        break;
}

 $conn->close();

// Helper function to get grade color
function getGradeColor($grade) {
    switch ($grade) {
        case 'A': return 'success';
        case 'B': return 'info';
        case 'C': return 'primary';
        case 'D': return 'warning';
        case 'F': return 'danger';
        default: return 'secondary';
    }
}
?>