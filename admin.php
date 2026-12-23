<?php

require_once "./connection.php";
session_start();

if (
    !isset($_SESSION['id']) ||
    !is_numeric($_SESSION['id']) ||
    !isset($_SESSION['role']) &&
    $_SESSION['role'] != 'faculty'
) {
    header("Location: login.php");
    exit;
}

$query = "SELECT * FROM `students`";

$result = mysqli_query($connection, $query);


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f4f7fc;
            font-family: 'Poppins', sans-serif;
        }

        .navbar-custom {
            background: #2563eb;
            padding: 15px 30px;
            color: #fff;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .1);
        }

        .logo {
            font-size: 24px;
            font-weight: 700;
        }

        .dashboard {
            padding: 30px;
        }

        .card-box {
            background: #fff;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .08);
            transition: .3s;
        }

        .card-box:hover {
            transform: translateY(-5px);
        }

        .card-box i {
            font-size: 35px;
            color: #2563eb;
        }

        .card-box h3 {
            margin-top: 10px;
            font-size: 28px;
            font-weight: 700;
        }

        .card-box p {
            color: #666;
            margin: 0;
        }

        .table-card {
            background: #fff;
            margin-top: 30px;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .08);
        }

        .table img {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #2563eb;
        }

        .default-profile {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #833ab4, #fd1d1d, #fcb045);
            color: #fff;
            border: 3px solid #2563eb;
            font-size: 23px;
        }

        .search-box {
            max-width: 300px;
        }

        .table th {
            background: #2563eb;
            color: #fff;
            border: none;
        }

        .table td {
            vertical-align: middle;
        }

        .btn-edit {
            background: #22c55e;
            color: #fff;
        }

        .btn-delete {
            background: #ef4444;
            color: #fff;
        }

        .btn-edit:hover,
        .btn-delete:hover {
            color: #fff;
        }

        .title {
            font-weight: 700;
        }
    </style>

</head>

<body>

    <nav class="navbar-custom d-flex justify-content-between align-items-center">

        <div class="logo">
            <i class="fa-solid fa-graduation-cap"></i>
            College Management System
        </div>

        <div>
            <i class="fa-solid fa-user"></i>
            Admin
        </div>

    </nav>

    <div class="dashboard">

        <div class="row g-4">

            <div class="col-md-4">

                <div class="card-box text-center">

                    <i class="fa-solid fa-users"></i>

                    <h3>
                        <?php
                        $count = mysqli_num_rows($result);
                        echo $count;
                        ?>
                    </h3>

                    <p>Total Students</p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card-box text-center">

                    <i class="fa-solid fa-book"></i>

                    <h3>5</h3>

                    <p>Total Courses</p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card-box text-center">

                    <i class="fa-solid fa-user-graduate"></i>

                    <h3>2026</h3>

                    <p>Academic Year</p>

                </div>

            </div>

        </div>

        <div class="table-card">

            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

                <h3 class="title mb-0">Student List</h3>

                <!-- Search Box and Add New Button Wrapper -->
                <div class="d-flex align-items-center gap-2">
                    <input
                        type="text"
                        id="search"
                        class="form-control search-box"
                        placeholder="Search Student...">

                    <a href="form.php" class="btn btn-primary text-nowrap">
                        <i class="fa-solid fa-plus me-1"></i> Add New
                    </a>
                </div>

            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle" id="studentTable">

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Profile</th>
                            <th>Full Name</th>
                            <th>Course</th>
                            <th>Mobile</th>
                            <th>Email</th>
                            <th>Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php
                        $ID = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                            $studentId = (int) $row['id'];
                            $profileImage = trim($row['profile_image'] ?? '');
                        ?>
                            <tr>
                                <td><?php echo $ID; ?></td>
                                <td>
                                    <?php if ($profileImage !== '') { ?>
                                        <img src="<?php echo htmlspecialchars($profileImage, ENT_QUOTES, 'UTF-8'); ?>"
                                            alt="Profile picture of <?php echo htmlspecialchars($row['sname'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <?php } else { ?>
                                        <div class="default-profile" role="img" aria-label="Default profile picture">
                                            <i class="fa-solid fa-user"></i>
                                        </div>
                                    <?php } ?>
                                </td>
                                <td><?php echo htmlspecialchars($row['sname'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($row['course'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($row['mobile'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <a href="edit.php?id=<?php echo $studentId; ?>" class="btn btn-edit btn-sm">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <a href="delete.php?id=<?php echo $studentId; ?>" class="btn btn-delete btn-sm">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php
                            $ID++;
                        }
                        ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <script>
        let search = document.getElementById("search");

        search.addEventListener("keyup", function() {

            let filter = this.value.toLowerCase();

            let rows = document.querySelectorAll("#studentTable tbody tr");

            rows.forEach(function(row) {

                let text = row.innerText.toLowerCase();

                row.style.display = text.includes(filter) ? "" : "none";

            });

        });
    </script>

</body>

</html>
