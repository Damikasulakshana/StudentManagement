<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Attendance Management</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#recordAttendanceModal">
                <i class="fas fa-plus me-1"></i>Record Attendance
            </button>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Attendance Records</h6>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="filterCourse" class="form-label">Filter by Course</label>
                <select class="form-select" id="filterCourse">
                    <option value="">All Courses</option>
                    <?php
                    $result = $conn->query("SELECT Course_code, Course_Name FROM course_unit");
                    while ($row = $result->fetch_assoc()) {
                        echo "<option value='{$row['Course_code']}'>{$row['Course_code']} - {$row['Course_Name']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-4">
                <label for="filterStudent" class="form-label">Filter by Student</label>
                <select class="form-select" id="filterStudent">
                    <option value="">All Students</option>
                    <?php
                    $result = $conn->query("SELECT Registration_No, Fname, Lname FROM student");
                    while ($row = $result->fetch_assoc()) {
                        echo "<option value='{$row['Registration_No']}'>{$row['Registration_No']} - {$row['Fname']} {$row['Lname']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-4">
                <label for="filterDate" class="form-label">Filter by Date</label>
                <input type="date" class="form-control" id="filterDate">
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered" id="attendanceTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Attendance ID</th>
                        <th>Student ID</th>
                        <th>Course</th>
                        <th>Date</th>
                        <th>Week</th>
                        <th>Session Type</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT a.*, c.Course_Name, s.Fname, s.Lname 
                                           FROM attendance a 
                                           JOIN course_unit c ON a.Course_code = c.Course_code 
                                           JOIN student s ON a.ST_Id = s.Registration_No 
                                           ORDER BY a.Session_Date DESC");
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['Attendance_Id']}</td>
                                <td>{$row['ST_Id']} - {$row['Fname']} {$row['Lname']}</td>
                                <td>{$row['Course_code']} - {$row['Course_Name']}</td>
                                <td>{$row['Session_Date']}</td>
                                <td>{$row['Week_Number']}</td>
                                <td>{$row['Session_Type']}</td>
                                <td><span class='badge bg-" . ($row['Status'] == 'Present' ? 'success' : ($row['Status'] == 'Absent' ? 'danger' : 'warning')) . "'>{$row['Status']}</span></td>
                                <td>
                                    <button class='btn btn-sm btn-primary'><i class='fas fa-edit'></i></button>
                                    <button class='btn btn-sm btn-danger'><i class='fas fa-trash'></i></button>
                                </td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Record Attendance Modal -->
<div class="modal fade" id="recordAttendanceModal" tabindex="-1" aria-labelledby="recordAttendanceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="recordAttendanceModalLabel">Record Attendance</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="recordAttendanceForm">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="courseSelect" class="form-label">Select Course</label>
                            <select class="form-select" id="courseSelect" required>
                                <option value="">Select Course</option>
                                <?php
                                $result = $conn->query("SELECT Course_code, Course_Name FROM course_unit");
                                while ($row = $result->fetch_assoc()) {
                                    echo "<option value='{$row['Course_code']}'>{$row['Course_code']} - {$row['Course_Name']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="sessionDate" class="form-label">Session Date</label>
                            <input type="date" class="form-control" id="sessionDate" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="weekNumber" class="form-label">Week Number</label>
                            <input type="number" class="form-control" id="weekNumber" min="1" max="15" required>
                        </div>
                        <div class="col-md-6">
                            <label for="sessionType" class="form-label">Session Type</label>
                            <select class="form-select" id="sessionType" required>
                                <option value="Theory">Theory</option>
                                <option value="Practical">Practical</option>
                                <option value="Lab">Lab</option>
                            </select>
                        </div>
                    </div>
                    
                    <h5 class="mt-4 mb-3">Student Attendance</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered" id="studentAttendanceTable">
                            <thead>
                                <tr>
                                    <th>Student ID</th>
                                    <th>Name</th>
                                    <th>Attendance Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $result = $conn->query("SELECT Registration_No, Fname, Lname FROM student");
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>
                                            <td>{$row['Registration_No']}</td>
                                            <td>{$row['Fname']} {$row['Lname']}</td>
                                            <td>
                                                <div class='form-check form-check-inline'>
                                                    <input class='form-check-input' type='radio' name='attendance_{$row['Registration_No']}' id='present_{$row['Registration_No']}' value='Present' checked>
                                                    <label class='form-check-label' for='present_{$row['Registration_No']}'>Present</label>
                                                </div>
                                                <div class='form-check form-check-inline'>
                                                    <input class='form-check-input' type='radio' name='attendance_{$row['Registration_No']}' id='absent_{$row['Registration_No']}' value='Absent'>
                                                    <label class='form-check-label' for='absent_{$row['Registration_No']}'>Absent</label>
                                                </div>
                                                <div class='form-check form-check-inline'>
                                                    <input class='form-check-input' type='radio' name='attendance_{$row['Registration_No']}' id='medical_{$row['Registration_No']}' value='Medical'>
                                                    <label class='form-check-label' for='medical_{$row['Registration_No']}'>Medical</label>
                                                </div>
                                            </td>
                                          </tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <button type="submit" class="btn btn-primary mt-3">Submit Attendance</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Initialize DataTable
    $(document).ready(function() {
        $('#attendanceTable').DataTable({
            responsive: true
        });
    });
    
    // Record Attendance Form Submission
    $('#recordAttendanceForm').on('submit', function(e) {
        e.preventDefault();
        
        // Get form data
        const courseCode = $('#courseSelect').val();
        const sessionDate = $('#sessionDate').val();
        const weekNumber = $('#weekNumber').val();
        const sessionType = $('#sessionType').val();
        
        // Get student attendance data
        const attendanceData = [];
        $('#studentAttendanceTable tbody tr').each(function() {
            const studentId = $(this).find('td:first').text();
            const status = $(this).find('input[name="attendance_' + studentId + '"]:checked').val();
            attendanceData.push({
                studentId: studentId,
                status: status
            });
        });
        
        // Send AJAX request
        $.ajax({
            url: 'api/attendance_api.php?action=record',
            type: 'POST',
            data: {
                courseCode: courseCode,
                sessionDate: sessionDate,
                weekNumber: weekNumber,
                sessionType: sessionType,
                attendanceData: attendanceData
            },
            success: function(response) {
                // Show success message
                alert('Attendance recorded successfully!');
                // Close modal
                $('#recordAttendanceModal').modal('hide');
                // Reload page
                location.reload();
            },
            error: function(xhr, status, error) {
                // Show error message
                alert('Error recording attendance: ' + error);
            }
        });
    });
</script>