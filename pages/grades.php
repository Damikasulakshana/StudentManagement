<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Grades Management</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#assignGradeModal">
                <i class="fas fa-plus me-1"></i>Assign Grade
            </button>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Grades List</h6>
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
                <label for="filterGrade" class="form-label">Filter by Grade</label>
                <select class="form-select" id="filterGrade">
                    <option value="">All Grades</option>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                    <option value="E">E</option>
                    <option value="F">F</option>
                </select>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered" id="gradesTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Course</th>
                        <th>CA Mark</th>
                        <th>ESA Mark</th>
                        <th>Total</th>
                        <th>Grade</th>
                        <th>Grade Point</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT g.*, c.Course_Name, s.Fname, s.Lname 
                                           FROM grades g 
                                           JOIN course_unit c ON g.Course_code = c.Course_code 
                                           JOIN student s ON g.ST_Id = s.Registration_No 
                                           ORDER BY g.Course_code, s.Lname");
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['ST_Id']}</td>
                                <td>{$row['Fname']} {$row['Lname']}</td>
                                <td>{$row['Course_code']} - {$row['Course_Name']}</td>
                                <td>{$row['CA_Mark']}</td>
                                <td>{$row['ESA_Mark']}</td>
                                <td>{$row['Total']}</td>
                                <td><span class='badge bg-" . getGradeColor($row['Grade']) . "'>{$row['Grade']}</span></td>
                                <td>{$row['Grade_Point']}</td>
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

<!-- Assign Grade Modal -->
<div class="modal fade" id="assignGradeModal" tabindex="-1" aria-labelledby="assignGradeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assignGradeModalLabel">Assign Grade</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="assignGradeForm">
                    <div class="mb-3">
                        <label for="studentSelect" class="form-label">Select Student</label>
                        <select class="form-select" id="studentSelect" required>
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
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="caMark" class="form-label">CA Mark (0-30)</label>
                            <input type="number" class="form-control" id="caMark" min="0" max="30" required>
                        </div>
                        <div class="col-md-6">
                            <label for="esaMark" class="form-label">ESA Mark (0-70)</label>
                            <input type="number" class="form-control" id="esaMark" min="0" max="70" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit Grade</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
// Helper function to get grade color
function getGradeColor($grade) {
    switch ($grade) {
        case 'A': return 'success';
        case 'B': return 'info';
        case 'C': return 'primary';
        case 'D': return 'warning';
        case 'E': return 'danger';
        case 'F': return 'dark';
        default: return 'secondary';
    }
}
?>

<script>
    // Initialize DataTable
    $(document).ready(function() {
        $('#gradesTable').DataTable({
            responsive: true
        });
    });
    
    // Assign Grade Form Submission
    $('#assignGradeForm').on('submit', function(e) {
        e.preventDefault();
        
        // Get form data
        const studentId = $('#studentSelect').val();
        const courseCode = $('#courseSelect').val();
        const caMark = $('#caMark').val();
        const esaMark = $('#esaMark').val();
        
        // Send AJAX request
        $.ajax({
            url: 'api/grade_api.php?action=assign',
            type: 'POST',
            data: {
                studentId: studentId,
                courseCode: courseCode,
                caMark: caMark,
                esaMark: esaMark
            },
            success: function(response) {
                // Show success message
                alert('Grade assigned successfully!');
                // Close modal
                $('#assignGradeModal').modal('hide');
                // Reload page
                location.reload();
            },
            error: function(xhr, status, error) {
                // Show error message
                alert('Error assigning grade: ' + error);
            }
        });
    });
</script>