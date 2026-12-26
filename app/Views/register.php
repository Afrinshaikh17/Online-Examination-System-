<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-12">
            <div class="card shadow">
                <div class="card-header text-center bg-primary text-white">
                    <h4>Student Registration</h4>
                </div>

                <div class="card-body">
                    <form method="post" action="<?= base_url('student-save') ?>" enctype="multipart/form-data">

                        
                        <!-- Role hidden field -->
                        <input type="hidden" name="role" value="student">

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label>Full Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Mobile</label>
                                <input type="text" name="mobile" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Course</label>
                                <select name="course" class="form-control" required>
                                    <option value="">Select Course</option>
                                    <option>MCA</option>
                                    <option>BCA</option>
                                    <option>BSc IT</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Semester</label>
                                <select name="semester" class="form-control" required>
                                    <option value="">Select Semester</option>
                                    <option>1</option>
                                    <option>2</option>
                                    <option>3</option>
                                    <option>4</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Enrollment No</label>
                                <input type="text" name="enrollment" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Gender</label><br>
                                <input type="radio" name="gender" value="Male" required> Male
                                <input type="radio" name="gender" value="Female" required> Female
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Date of Birth</label>
                                <input type="date" name="dob" class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Profile Photo</label>
                                <input type="file" name="photo" class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Confirm Password</label>
                                <input type="password" name="confirm_password" class="form-control" required>
                            </div>

                        </div>

                        <button type="submit" class="btn btn-success w-100">Register</button>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
