<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Table CSS -->
    <link rel="stylesheet" href="https://unpkg.com/bootstrap-table@1.16.0/dist/bootstrap-table.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

    <style>
        body {
            background: linear-gradient(109.6deg, rgb(226, 113, 220), rgb(77, 183, 209), rgb(226, 114, 198));
            min-height: 100vh;
        }

        .container-form {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0px 1px 7px rgb(219, 207, 207);
            margin-top: 50px;
            margin-bottom: 30px;
            padding: 20px;
        }

        .form-title {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .profile-picture-preview {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 10px;
            border: 2px solid #ddd;
        }

        .invalid-feedback {
            display: none;
            color: #dc3545;
        }

        .is-invalid~.invalid-feedback {
            display: block;
        }
    </style>
</head>

<body>
    <div class="container container-form">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="form-title">User Registration Form</h1>
            </div>
        </div>

        <form id="userForm" enctype="multipart/form-data">
            <input type="hidden" id="userId" value="">

            <!-- Profile Picture -->
            <div class="row mb-3">
                <div class="col-md-6 offset-md-3 text-center">
                    <img id="profilePicturePreview" src="https://via.placeholder.com/100" class="profile-picture-preview" alt="Profile Preview">
                    <input type="file" class="form-control" id="profilePicture" name="profile_picture" accept="image/*">
                    <div class="invalid-feedback" id="profilePictureError"></div>
                </div>
            </div>

            <!-- Name Fields -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="firstName" class="form-label">First Name</label>
                    <input type="text" class="form-control" id="firstName" name="first_name" placeholder="First Name">
                    <div class="invalid-feedback" id="firstNameError"></div>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="lastName" class="form-label">Last Name</label>
                    <input type="text" class="form-control" id="lastName" name="last_name" placeholder="Last Name">
                    <div class="invalid-feedback" id="lastNameError"></div>
                </div>
            </div>

            <!-- Username and DOB -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Username">
                    <div class="invalid-feedback" id="usernameError"></div>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="dob" class="form-label">Date of Birth</label>
                    <input type="date" class="form-control" id="dob" name="dob">
                    <div class="invalid-feedback" id="dobError"></div>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Email">
                    <div class="invalid-feedback" id="emailError"></div>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="contactNo" class="form-label">Contact Number</label>
                    <input type="text" class="form-control" id="contactNo" name="contact_no" placeholder="Contact Number">
                    <div class="invalid-feedback" id="contactNoError"></div>
                </div>
            </div>

            <!-- Address -->
            <div class="row">
                <div class="col-12 mb-3">
                    <label for="address" class="form-label">Address</label>
                    <textarea class="form-control" id="address" name="address" rows="3" placeholder="Address"></textarea>
                    <div class="invalid-feedback" id="addressError"></div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="row">
                <div class="col-12 text-center">
                    <button type="submit" class="btn btn-success me-2" id="btnSave">Save</button>
                    <button type="button" class="btn btn-secondary" id="btnReset">Reset</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="container">
        <table id="usersTable"
            class="table-striped"
            data-toggle="table"
            data-search="true"
            data-pagination="true"
            data-page-size="10"
            data-page-list="[5, 10, 25, 50, 100, ALL]">
            <thead>
                <tr>
                    <th data-field="id" data-sortable="true">ID</th>
                    <th data-field="profile_picture" data-formatter="imageFormatter">Photo</th>
                    <th data-field="full_name" data-sortable="true">Name</th>
                    <th data-field="username" data-sortable="true">Username</th>
                    <th data-field="email" data-sortable="true">Email</th>
                    <th data-field="contact_no">Contact</th>
                    <th data-field="age" data-sortable="true">Age</th>
                    <th data-field="actions" data-formatter="actionFormatter">Actions</th>
                </tr>
            </thead>
        </table>
    </div>

    <!-- jQuery, Bootstrap, Bootstrap Table JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/bootstrap-table@1.16.0/dist/bootstrap-table.min.js"></script>

    <script>
        // Image formatter for the table
        function imageFormatter(value, row) {
            return value ? `<img src="${value}" width="50" height="50" class="rounded-circle">` :
                '<i class="fas fa-user-circle fa-2x"></i>';
        }

        // Action formatter for the table
        function actionFormatter(value, row) {
            return `
                <button class="btn btn-sm btn-primary btn-edit" data-id="${row.id}">
                    <i class="fas fa-edit"></i>
                </button>
                <button class="btn btn-sm btn-danger btn-delete" data-id="${row.id}">
                    <i class="fas fa-trash"></i>
                </button>
            `;
        }

        // Calculate age from DOB
        function calculateAge(dob) {
            const birthDate = new Date(dob);
            const today = new Date();
            let age = today.getFullYear() - birthDate.getFullYear();
            const monthDiff = today.getMonth() - birthDate.getMonth();

            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }

            return age;
        }

        // Preview profile picture
        $('#profilePicture').change(function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#profilePicturePreview').attr('src', e.target.result);
                }
                reader.readAsDataURL(file);
            }
        });

        // Load all users
        function loadUsers() {
            $.ajax({
                url: '/api/users',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    // Calculate age for each user
                    data.forEach(user => {
                        user.age = calculateAge(user.dob);
                        user.full_name = `${user.first_name} ${user.last_name}`;
                    });

                    $('#usersTable').bootstrapTable('load', data);
                },
                error: function(xhr, status, error) {
                    console.error(error);
                    alert('Error loading users');
                }
            });
        }

        // Form submission
        $('#userForm').submit(function(e) {
            e.preventDefault();

            // Client-side validation
            let isValid = true;

            // Reset validation
            $('.form-control').removeClass('is-invalid');

            // Validate required fields
            const requiredFields = ['firstName', 'lastName', 'username', 'email', 'contactNo', 'dob'];
            requiredFields.forEach(field => {
                if (!$(`#${field}`).val()) {
                    $(`#${field}`).addClass('is-invalid');
                    $(`#${field}Error`).text('This field is required');
                    isValid = false;
                }
            });

            // Validate email format
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if ($('#email').val() && !emailRegex.test($('#email').val())) {
                $('#email').addClass('is-invalid');
                $('#emailError').text('Please enter a valid email address');
                isValid = false;
            }

            if (!isValid) return;

            // Prepare form data
            const formData = new FormData();
            const userId = $('#userId').val();
            const isUpdate = !!userId;

            // Append all form fields
            $.each($('#userForm').serializeArray(), function(i, field) {
                formData.append(field.name, field.value);
            });

            // Append file if selected
            const profilePicture = $('#profilePicture')[0].files[0];
            if (profilePicture) {
                formData.append('profile_picture', profilePicture);
            }

            // Determine URL and method
            const url = isUpdate ? `/api/users/${userId}` : '/api/users';
            const method = isUpdate ? 'PUT' : 'POST';

            // Add _method for Laravel to recognize PUT
            if (isUpdate) {
                formData.append('_method', 'PUT');
            }

            // Submit form
            $.ajax({
                url: url,
                type: 'POST', // Always POST when using FormData
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    alert(response.message);
                    loadUsers();
                    resetForm();
                },
                error: function(xhr) {
                    const errors = xhr.responseJSON.errors;
                    for (const field in errors) {
                        $(`#${field}`).addClass('is-invalid');
                        $(`#${field}Error`).text(errors[field][0]);
                    }
                }
            });
        });

        // Edit user
        $(document).on('click', '.btn-edit', function() {
            const userId = $(this).data('id');

            $.ajax({
                url: `/api/users/${userId}`,
                type: 'GET',
                dataType: 'json',
                success: function(user) {
                    $('#userId').val(user.id);
                    $('#firstName').val(user.first_name);
                    $('#lastName').val(user.last_name);
                    $('#username').val(user.username);
                    $('#email').val(user.email);
                    $('#contactNo').val(user.contact_no);
                    $('#address').val(user.address);
                    $('#dob').val(user.dob);

                    if (user.profile_picture) {
                        $('#profilePicturePreview').attr('src', user.profile_picture);
                    }

                    $('#btnSave').text('Update');
                    $('html, body').animate({
                        scrollTop: 0
                    }, 'slow');
                },
                error: function(xhr, status, error) {
                    console.error(error);
                    alert('Error loading user data');
                }
            });
        });

        // Delete user
        $(document).on('click', '.btn-delete', function() {
            if (confirm('Are you sure you want to delete this user?')) {
                const userId = $(this).data('id');

                $.ajax({
                    url: `/api/users/${userId}`,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        alert(response.message);
                        loadUsers();
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                        alert('Error deleting user');
                    }
                });
            }
        });

        // Reset form
        $('#btnReset').click(function() {
            resetForm();
        });

        function resetForm() {
            $('#userForm')[0].reset();
            $('#userId').val('');
            $('#profilePicturePreview').attr('src', 'https://via.placeholder.com/100');
            $('.form-control').removeClass('is-invalid');
            $('#btnSave').text('Save');
        }

        // Initialize
        $(document).ready(function() {
            loadUsers();
        });
    </script>
</body>

</html>