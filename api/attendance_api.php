<?php
require_once '../includes/config.php';

 $action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'record':
        // Record attendance
        $courseCode = $_POST['courseCode'];
        $sessionDate = $_POST['sessionDate'];
        $weekNumber = $_POST['weekNumber'];
        $sessionType = $_POST['sessionType'];
        $attendanceData = json_decode($_POST['attendanceData'], true);
        
        // Generate attendance ID
        $prefix = 'ATT';
        $result = $conn->query("SELECT MAX(CAST(SUBSTRING(Attendance_Id, 4) AS UNSIGNED)) as max_id FROM attendance");
        $row = $result->fetch_assoc();
        $nextId = $row['max_id'] + 1;
        $attendanceId = $prefix . str_pad($nextId, 4, '0', STR_PAD_LEFT);
        
        // Record attendance for each student
        $success = true;
        $error = '';
        
        foreach ($attendanceData as $data) {
            $studentId = $data['studentId'];
            $status = $data['status'];
            
            // Check if attendance already exists for this student, course, and date
            $checkSql = "SELECT * FROM attendance WHERE ST_Id=? AND Course_code=? AND Session_Date=?";
            $checkStmt = $conn->prepare($checkSql);
            $checkStmt->bind_param("sss", $studentId, $courseCode, $sessionDate);
            $checkStmt->execute();
            $checkResult = $checkStmt->get_result();
            
            if ($checkResult->num_rows > 0) {
                // Update existing record
                $updateSql = "UPDATE attendance SET Status=?, Week_Number=?, Session_Type=? 
                             WHERE ST_Id=? AND Course_code=? AND Session_Date=?";
                $updateStmt = $conn->prepare($updateSql);
                $updateStmt->bind_param("ssssss", $status, $weekNumber, $sessionType, $studentId, $courseCode, $sessionDate);
                
                if (!$updateStmt->execute()) {
                    $success = false;
                    $error = $conn->error;
                }
                
                $updateStmt->close();
            } else {
                // Insert new record
                $insertSql = "INSERT INTO attendance (Attendance_Id, ST_Id, Course_code, Session_Date, Week_Number, Session_Type, Status) 
                             VALUES (?, ?, ?, ?, ?, ?, ?)";
                $insertStmt = $conn->prepare($insertSql);
                $insertStmt->bind_param("ssssiss", $attendanceId, $studentId, $courseCode, $sessionDate, $weekNumber, $sessionType, $status);
                
                if (!$insertStmt->execute()) {
                    $success = false;
                    $error = $conn->error;
                }
                
                $insertStmt->close();
                
                // Increment attendance ID for next student
                $nextId++;
                $attendanceId = $prefix . str_pad($nextId, 4, '0', STR_PAD_LEFT);
            }
            
            $checkStmt->close();
        }
        
        if ($success) {
            echo json_encode(['status' => 'success', 'message' => 'Attendance recorded successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error recording attendance: ' . $error]);
        }
        break;
        
    case 'report':
        // Generate attendance report
        $studentId = $_POST['studentId'];
        $courseCode = $_POST['courseCode'];
        
        $sql = "SELECT a.*, c.Course_Name 
                FROM attendance a 
                JOIN course_unit c ON a.Course_code = c.Course_code 
                WHERE a.ST_Id=?";
        
        if (!empty($courseCode)) {
            $sql .= " AND a.Course_code=?";
        }
        
        $sql .= " ORDER BY a.Session_Date DESC";
        
        $stmt = $conn->prepare($sql);
        
        if (!empty($courseCode)) {
            $stmt->bind_param("ss", $studentId, $courseCode);
        } else {
            $stmt->bind_param("s", $studentId);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            // Get student details
            $studentSql = "SELECT * FROM student WHERE Registration_No=?";
            $studentStmt = $conn->prepare($studentSql);
            $studentStmt->bind_param("s", $studentId);
            $studentStmt->execute();
            $studentResult = $studentStmt->get_result();
            $student = $studentResult->fetch_assoc();
            $studentStmt->close();
            
            // Calculate attendance statistics
            $totalSessions = $result->num_rows;
            $presentCount = 0;
            $absentCount = 0;
            $medicalCount = 0;
            
            while ($row = $result->fetch_assoc()) {
                if ($row['Status'] == 'Present') {
                    $presentCount++;
                } elseif ($row['Status'] == 'Absent') {
                    $absentCount++;
                } elseif ($row['Status'] == 'Medical') {
                    $medicalCount++;
                }
            }
            
            $presentPercentage = round(($presentCount / $totalSessions) * 100, 2);
            
            // Reset result pointer
            $result->data_seek(0);
            
            // Generate report HTML
            $html = '<div class="card">';
            $html .= '<div class="card-header bg-primary text-white">';
            $html .= '<h5 class="mb-0">Attendance Report for ' . $student['Fname'] . ' ' . $student['Lname'] . ' (' . $studentId . ')</h5>';
            $html .= '</div>';
            $html .= '<div class="card-body">';
            
            if (!empty($courseCode)) {
                $courseRow = $result->fetch_assoc();
                $html .= '<h6>Course: ' . $courseRow['Course_code'] . ' - ' . $courseRow['Course_Name'] . '</h6>';
                $result->data_seek(0);
            }
            
            $html .= '<div class="row mb-3">';
            $html .= '<div class="col-md-3">';
            $html .= '<div class="card bg-success text-white">';
            $html .= '<div class="card-body text-center">';
            $html .= '<h5>' . $presentCount . '</h5>';
            $html .= '<p>Present</p>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '<div class="col-md-3">';
            $html .= '<div class="card bg-danger text-white">';
            $html .= '<div class="card-body text-center">';
            $html .= '<h5>' . $absentCount . '</h5>';
            $html .= '<p>Absent</p>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '<div class="col-md-3">';
            $html .= '<div class="card bg-warning text-white">';
            $html .= '<div class="card-body text-center">';
            $html .= '<h5>' . $medicalCount . '</h5>';
            $html .= '<p>Medical</p>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '<div class="col-md-3">';
            $html .= '<div class="card bg-info text-white">';
            $html .= '<div class="card-body text-center">';
            $html .= '<h5>' . $presentPercentage . '%</h5>';
            $html .= '<p>Attendance Rate</p>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '</div>';
            
            $html .= '<div class="table-responsive mt-3">';
            $html .= '<table class="table table-bordered">';
            $html .= '<thead>';
            $html .= '<tr>';
            $html .= '<th>Date</th>';
            $html .= '<th>Course</th>';
            $html .= '<th>Week</th>';
            $html .= '<th>Session Type</th>';
            $html .= '<th>Status</th>';
            $html .= '</tr>';
            $html .= '</thead>';
            $html .= '<tbody>';
            
            while ($row = $result->fetch_assoc()) {
                $html .= '<tr>';
                $html .= '<td>' . $row['Session_Date'] . '</td>';
                $html .= '<td>' . $row['Course_code'] . ' - ' . $row['Course_Name'] . '</td>';
                $html .= '<td>' . $row['Week_Number'] . '</td>';
                $html .= '<td>' . $row['Session_Type'] . '</td>';
                $html .= '<td><span class="badge bg-' . ($row['Status'] == 'Present' ? 'success' : ($row['Status'] == 'Absent' ? 'danger' : 'warning')) . '">' . $row['Status'] . '</span></td>';
                $html .= '</tr>';
            }
            
            $html .= '</tbody>';
            $html .= '</table>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '</div>';
            
            echo $html;
        } else {
            echo '<div class="alert alert-warning">No attendance records found for this student.</div>';
        }
        
        $stmt->close();
        break;
        
    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
        break;
}

 $conn->close();
?>