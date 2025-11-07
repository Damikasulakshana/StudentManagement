<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Reports</h1>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Student Attendance Report</h6>
            </div>
            <div class="card-body">
                <form id="attendanceReportForm">
                    <div class="mb-3">
                        <label for="reportStudent" class="form-label">Select Student</label>
                        <select class="form-select" id="reportStudent" required>
                            <option value="">Select Student</option>
                            <?php
                            $result = $conn->query("SELECT Registration_No, Fname, Lname FROM student");
                            while ($row = $result->fetch_assoc()) {
                                echo "<option value='{$row['Registration_No']}'>{$row['Registration_No']} - {$row['Fname']} {$row['Lname']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="reportCourse" class="form-label">Select Course (Optional)</label>
                        <select class="form-select" id="reportCourse">
                            <option value="">All Courses</option>
                            <?php
                            $result = $conn->query("SELECT Course_code, Course_Name FROM course_unit");
                            while ($row = $result->fetch_assoc()) {
                                echo "<option value='{$row['Course_code']}'>{$row['Course_code']} - {$row['Course_Name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Generate Report</button>
                </form>
                
                <div id="attendanceReportResult" class="mt-4"></div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Course Grade Report</h6>
            </div>
            <div class="card-body">
                <form id="gradeReportForm">
                    <div class="mb-3">
                        <label for="reportCourseGrade" class="form-label">Select Course</label>
                        <select class="form-select" id="reportCourseGrade" required>
                            <option value="">Select Course</option>
                            <?php
                            $result = $conn->query("SELECT Course_code, Course_Name FROM course_unit");
                            while ($row = $result->fetch_assoc()) {
                                echo "<option value='{$row['Course_code']}'>{$row['Course_code']} - {$row['Course_Name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Generate Report</button>
                </form>
                
                <div id="gradeReportResult" class="mt-4"></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Department Performance</h6>
            </div>
            <div class="card-body">
                <canvas id="departmentPerformanceChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Attendance Report Form Submission
    $('#attendanceReportForm').on('submit', function(e) {
        e.preventDefault();
        
        // Get form data
        const studentId = $('#reportStudent').val();
        const courseCode = $('#reportCourse').val();
        
        // Send AJAX request
        $.ajax({
            url: 'api/attendance_api.php?action=report',
            type: 'POST',
            data: {
                studentId: studentId,
                courseCode: courseCode
            },
            success: function(response) {
                // Display report
                $('#attendanceReportResult').html(response);
            },
            error: function(xhr, status, error) {
                // Show error message
                $('#attendanceReportResult').html('<div class="alert alert-danger">Error generating report: ' + error + '</div>');
            }
        });
    });
    
    // Grade Report Form Submission
    $('#gradeReportForm').on('submit', function(e) {
        e.preventDefault();
        
        // Get form data
        const courseCode = $('#reportCourseGrade').val();
        
        // Send AJAX request
        $.ajax({
            url: 'api/grade_api.php?action=report',
            type: 'POST',
            data: {
                courseCode: courseCode
            },
            success: function(response) {
                // Display report
                $('#gradeReportResult').html(response);
            },
            error: function(xhr, status, error) {
                // Show error message
                $('#gradeReportResult').html('<div class="alert alert-danger">Error generating report: ' + error + '</div>');
            }
        });
    });
    
    // Department Performance Chart
    const ctx = document.getElementById('departmentPerformanceChart').getContext('2d');
    const departmentPerformanceChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Computer Science', 'Information Technology', 'Software Engineering'],
            datasets: [{
                label: 'Average GPA',
                data: [3.2, 3.5, 3.0],
                backgroundColor: [
                    'rgba(54, 162, 235, 0.8)',
                    'rgba(75, 192, 192, 0.8)',
                    'rgba(255, 206, 86, 0.8)'
                ],
                borderColor: [
                    'rgba(54, 162, 235, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(255, 206, 86, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 4.0
                }
            }
        }
    });
</script>