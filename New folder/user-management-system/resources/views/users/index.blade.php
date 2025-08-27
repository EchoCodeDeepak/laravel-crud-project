<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>User Management System</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <!-- Bootstrap Table CSS -->
    <link rel="stylesheet" href="https://unpkg.com/bootstrap-table@1.16.0/dist/bootstrap-table.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        .profile-img-preview {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #ddd;
        }
    </style>
</head>

<body style="background:linear-gradient(109.6deg, rgb(226, 113, 220), rgb(77, 183, 209), rgb(226, 114, 198));">

    <!-- User Registration Form -->
    <div class="container w-75 p-4 mt-5 bg-light" style="border-radius: 10px; box-shadow: 0px 1px 7px rgb(219, 207, 207);">

        <div class="row mt-3">
            <div class="col-12 text-center fs-1">
                <label style="box-shadow: 0px 1px 7px rgb(219, 207, 207);" class="py-2 px-4">User Registration Form</label>
            </div>
        </div>

        <form id="userForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="userId" name="user_id">

            <!-- Profile Picture -->
            <div class="row mt-4">
                <div class="col-12 text-center">
                    <div class="mb-3">
                        <img id="profilePreview" class="profile-img-preview" src="https://via.placeholder.com/100x100?text=Photo" alt="Profile Preview">
                    </div>
                    <input type="file" class="form-control" id="profilePicture" name="profile_picture" accept="image/*">
                    <small class="text-muted">Upload profile picture (optional)</small>
                </div>
            </div>

            <!-- First Name and Last Name -->
            <div class="row mt-4">
                <div class="col-md-6">
                    <label for="firstName" class="form-label">First Name *</label>
                    <input type="text" class="form-control" id="firstName" name="first_name" placeholder="First Name" required>
                </div>
                <div class="col-md-6">
                    <label for="lastName" class="form-label">Last Name *</label>
                    <input type="text" class="form-control" id="lastName" name="last_name" placeholder="Last Name" required>
                </div>
            </div>

            <!-- Username and Email -->
            <div class="row mt-3">
                <div class="col-md-6">
                    <label for="username" class="form-label">Username *</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email *</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
                </div>
            </div>

            <!-- Contact and DOB -->
            <div class="row mt-3">
                <div class="col-md-6">
                    <label for="contactNo" class="form-label">Contact No *</label>
                    <input type="tel" class="form-control" id="contactNo" name="contact_no" placeholder="Contact Number" required>
                </div>
                <div class="col-md-6">
                    <label for="dob" class="form-label">Date of Birth *</label>
                    <input type="date" class="form-control" id="dob" name="dob" required>
                </div>
            </div>

            <!-- Address -->
            <div class="row mt-3">
                <div class="col-12">
                    <label for="address" class="form-label">Address *</label>
                    <textarea class="form-control" id="address" name="address" rows="3" placeholder="Enter your address" required></textarea>
                </div>
            </div>

            <!-- Buttons -->
            <div class="row mt-4">
                <div class="col-12">
                    <button type="submit" class="btn btn-success me-2" id="saveBtn">Save User</button>
                    <button type="button" class="btn btn-secondary" id="resetBtn">Reset Form</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="container-fluid mt-5 px-4">
        <div class="row">
            <div class="col-12">
                <div class="bg-light p-4" style="border-radius: 10px; box-shadow: 0px 1px 7px rgb(219, 207, 207);">
                    <h3 class="text-center mb-4">Users List</h3>

                    <table id="usersTable"
                        class="table table-striped border-success"
                        data-search="true"
                        data-show-header="true"
                        data-pagination="true"
                        data-page-list="[5, 10, 25, 50, 100]"
                        data-page-size="5"
                        data-sort-name="id"
                        data-sort-order="desc">
                        <thead>
                            <tr>
                                <th data-field="id" data-sortable="true">
                                    <span class="text-success">ID</span>
                                </th>
                                <th data-field="profile_picture" data-formatter="imageFormatter">
                                    <span class="text-success">Profile</span>
                                </th>
                                <th data-field="first_name" data-sortable="true">
                                    <span class="text-success">First Name</span>
                                </th>
                                <th data-field="last_name" data-sortable="true">
                                    <span class="text-success">Last Name</span>
                                </th>
                                <th data-field="username" data-sortable="true">
                                    <span class="text-success">Username</span>
                                </th>
                                <th data-field="email" data-sortable="true">
                                    <span class="text-success">Email</span>
                                </th>
                                <th data-field="contact_no">
                                    <span class="text-success">Contact</span>
                                </th>
                                <th data-field="age" data-formatter="ageFormatter" data-sortable="true">
                                    <span class="text-success">Age</span>
                                </th>
                                <th data-field="actions" data-formatter="actionFormatter">
                                    <span class="text-success">Actions</span>
                                </th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
        integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
        integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

    <!-- Bootstrap Table JS -->
    <script src="https://unpkg.com/bootstrap-table@1.16.0/dist/bootstrap-table.min.js"></script>

    <script>
        $(document).ready(function() {
            // Set CSRF token for all AJAX requests
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Load users table
            loadUsersTable();

            // Profile picture preview
            $('#profilePicture').change(function() {
                if (this.files && this.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $('#profilePreview').attr('src', e.target.result);
                    }
                    reader.readAsDataURL(this.files[0]);
                }
            });

            // Form submission
            $('#userForm').submit(function(e) {
                e.preventDefault();

                // Client-side validation
                if (!validateForm()) {
                    return;
                }

                var formData = new FormData(this);
                var userId = $('#userId').val();
                var url = userId ? '/users/' + userId : '/users';
                var method = userId ? 'PUT' : 'POST';

                if (method === 'PUT') {
                    formData.append('_method', 'PUT');
                }

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            alert(response.message);
                            resetForm();
                            loadUsersTable();
                        } else {
                            alert(response.message);
                        }
                    },
                    error: function(xhr) {
                        alert('Error: ' + xhr.responseJSON.message);
                    }
                });
            });

            // Reset form
            $('#resetBtn').click(function() {
                resetForm();
            });

            // Edit user
            $(document).on('click', '.edit-btn', function() {
                var userId = $(this).data('id');
                editUser(userId);
            });

            // Delete user
            $(document).on('click', '.delete-btn', function() {
                var userId = $(this).data('id');
                if (confirm('Are you sure you want to delete this user?')) {
                    deleteUser(userId);
                }
            });

            // Functions
            function loadUsersTable() {
                $.get('/users/all', function(data) {
                    $('#usersTable').bootstrapTable('destroy');
                    $('#usersTable').bootstrapTable({
                        data: data
                    });
                });
            }

            function validateForm() {
                var firstName = $('#firstName').val().trim();
                var lastName = $('#lastName').val().trim();
                var username = $('#username').val().trim();
                var email = $('#email').val().trim();
                var contactNo = $('#contactNo').val().trim();
                var address = $('#address').val().trim();
                var dob = $('#dob').val();

                if (!firstName) {
                    alert('Please enter first name');
                    $('#firstName').focus();
                    return false;
                }

                if (!lastName) {
                    alert('Please enter last name');
                    $('#lastName').focus();
                    return false;
                }

                if (!username) {
                    alert('Please enter username');
                    $('#username').focus();
                    return false;
                }

                if (!email) {
                    alert('Please enter email');
                    $('#email').focus();
                    return false;
                }

                // Email validation
                var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email)) {
                    alert('Please enter a valid email address');
                    $('#email').focus();
                    return false;
                }

                if (!contactNo) {
                    alert('Please enter contact number');
                    $('#contactNo').focus();
                    return false;
                }

                // Contact number validation (basic)
                var phoneRegex = /^[0-9]{10,15}$/;
                if (!phoneRegex.test(contactNo.replace(/\s+/g, ''))) {
                    alert('Please enter a valid contact number');
                    $('#contactNo').focus();
                    return false;
                }

                if (!address) {
                    alert('Please enter address');
                    $('#address').focus();
                    return false;
                }

                if (!dob) {
                    alert('Please select date of birth');
                    $('#dob').focus();
                    return false;
                }

                // Age validation (must be at least 1 year old)

                // /
                var today = new Date();
                var birthDate = new Date(dob);

                var age = today.getFullYear() - birthDate.getFullYear();
                var m = today.getMonth() - birthDate.getMonth();

                // Adjust age if the birthday hasn't occurred yet this year
                if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                    age--;
                }
                // 
                // var today = new Date();
                // var birthDate = new Date(dob);
                // var age = today.getFullYear() - birthDate.getFullYear();

                if (age < 1) {
                    alert('Invalid date of birth');
                    $('#dob').focus();
                    return false;
                }

                return true;
            }

            function resetForm() {
                $('#userForm')[0].reset();
                $('#userId').val('');
                $('#profilePreview').attr('src', 'https://via.placeholder.com/100x100?text=Photo');
                $('#saveBtn').text('Save User');
            }

            function editUser(userId) {
                $.get('/users/' + userId, function(response) {
                    if (response.success) {
                        var user = response.user;
                        $('#userId').val(user.id);
                        $('#firstName').val(user.first_name);
                        $('#lastName').val(user.last_name);
                        $('#username').val(user.username);
                        $('#email').val(user.email);
                        $('#contactNo').val(user.contact_no);
                        $('#address').val(user.address);
                        $('#dob').val(user.dob);

                        if (user.profile_picture) {
                            $('#profilePreview').attr('src', '{{ asset("") }}' + user.profile_picture);
                        }

                        $('#saveBtn').text('Update User');

                        // Scroll to form
                        $('html, body').animate({
                            scrollTop: $('#userForm').offset().top - 100
                        }, 500);
                    } else {
                        alert(response.message);
                    }
                });
            }

            function deleteUser(userId) {
                $.ajax({
                    url: '/users/' + userId,
                    type: 'DELETE',
                    success: function(response) {
                        if (response.success) {
                            alert(response.message);
                            loadUsersTable();
                        } else {
                            alert(response.message);
                        }
                    },
                    error: function(xhr) {
                        alert('Error: ' + xhr.responseJSON.message);
                    }
                });
            }
        });

        function ageFormatter(value, row, index) {
            return Math.floor(value); // or use Math.round(value)
        }


        // Bootstrap table formatters
        function imageFormatter(value, row, index) {
            if (value) {
                return '<img src="' + value + '" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">';
            }
            return '<div style="width: 40px; height: 40px; border-radius: 50%; background: #ddd; display: flex; align-items: center; justify-content: center; font-size: 12px;">No Img</div>';
        }

        function actionFormatter(value, row, index) {
            return '<button class="btn btn-sm btn-primary edit-btn me-1" data-id="' + row.id + '">Edit</button>' +
                '<button class="btn btn-sm btn-danger delete-btn" data-id="' + row.id + '">Delete</button>';
        }
    </script>
</body>

</html>