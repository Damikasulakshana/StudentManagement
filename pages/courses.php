<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Courses Management</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#addCourseModal">
                <i class="fas fa-plus me-1"></i>Add Course
            </button>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Courses List</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="coursesTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Course Code</th>
                        <th>Course Name</th>
                        <th>Credits</th>
                        <th>Department</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM course_unit");
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['Course_code']}</td>
                                <td>{$row['Course_Name']}</td>
                                <td>{$row['Credits']}</td>
                                <td>{$row['Department']}</td>
                                <td>
                                    <button class='btn btn-sm btn-info'><i class='fas fa-eye'></i></button>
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

<!-- Add Course Modal -->
<div class="modal fade" id="addCourseModal" tabindex="-1" aria-labelledby="addCourseModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addCourseModalLabel">Add New Course</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addCourseForm">
                    <div class="mb-3">
                        <label for="courseCode" class="form-label">Course Code</label>
                        <input type="text" class="form-control" id="courseCode" required>
                    </div>
                    <div class="mb-3">
                        <label for="courseName" class="form-label">Course Name</label>
                        <input type="text" class="form-control" id="courseName" required>
                    </div>
                    <div class="mb-3">
                        <label for="credits" class="form-label">Credits</label>
                        <input type="number" class="form-control" id="credits" min="1" max="10" required>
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
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" rows="3"></textarea>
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
        $('#coursesTable').DataTable({
            responsive: true
        });
    });
    
    // Add Course Form Submission
    $('#addCourseForm').on('submit', function(e) {
        e.preventDefault();
        
        // Get form data
        const formData = {
            courseCode: $('#courseCode').val(),
            courseName: $('#courseName').val(),
            credits: $('#credits').val(),
            department: $('#department').val(),
            description: $('#description').val()
        };
        
        // Send AJAX request
        $.ajax({
            url: 'api/course_api.php?action=add',
            type: 'POST',
            data: formData,
            success: function(response) {
                // Show success message
                alert('Course added successfully!');
                // Close modal
                $('#addCourseModal').modal('hide');
                // Reload page
                location.reload();
            },
            error: function(xhr, status, error) {
                // Show error message
                alert('Error adding course: ' + error);
            }
        });
    });
</script>