<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Students Management</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                <i class="fas fa-plus me-1"></i>Add Student
            </button>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Students List</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="studentsTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Department</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM student");
                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['Registration_No']}</td>
                                    <td>{$row['Fname']} {$row['Lname']}</td>
                                    <td>{$row['Student_Department']}</td>
                                    <td>{$row['Email']}</td>
                                    <td>
                                        <button class='btn btn-sm btn-info'><i class='fas fa-eye'></i></button>
                                        <button class='btn btn-sm btn-primary'><i class='fas fa-edit'></i></button>
                                        <button class='btn btn-sm btn-danger'><i class='fas fa-trash'></i></button>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center'>No students found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Student Modal -->
<div class="modal fade" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addStudentModalLabel">Add New Student</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addStudentForm">
                    <div class="mb-3">
                        <label for="registrationNo" class="form-label">Registration No</label>
                        <input type="text" class="form-control" id="registrationNo" required>
                    </div>
                    <div class="mb-3">
                        <label for="firstName" class="form-label">First Name</label>
                        <input type="text" class="form-control" id="firstName" required>
                    </div>
                    <div class="mb-3">
                        <label for="lastName" class="form-label">Last Name</label>
                        <input type="text" class="form-control" id="lastName" required>
                    </div>
                    <div class="mb-3">
                        <label for="department" class="form-label">Department</label>
                        <select class="form-select" id="department" required>
                            <option value="">Select Department</option>
                            <option value="Computer Science">Computer Science</option>
                            <option value="Information Technology">Information Technology</option>
                            <option value="Software Engineering">Software Engineering</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="tel" class="form-control" id="phone">
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Initialize DataTable
    $(document).ready(function() {
        $('#studentsTable').DataTable({
            responsive: true
        });
    });
    
    // Add Student Form Submission
    $('#addStudentForm').on('submit', function(e) {
        e.preventDefault();
        
        // Get form data
        const formData = {
            registrationNo: $('#registrationNo').val(),
            firstName: $('#firstName').val(),
            lastName: $('#lastName').val(),
            department: $('#department').val(),
            email: $('#email').val(),
            phone: $('#phone').val()
        };
        
        // Send AJAX request
        $.ajax({
            url: 'api/student_api.php?action=add',
            type: 'POST',
            data: formData,
            success: function(response) {
                // Show success message
                alert('Student added successfully!');
                // Close modal
                $('#addStudentModal').modal('hide');
                // Reload page
                location.reload();
            },
            error: function(xhr, status, error) {
                // Show error message
                alert('Error adding student: ' + error);
            }
        });
    });
</script>