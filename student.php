<?php

require_once "./connection.php";

$query = "SELECT * FROM students";
$result = mysqli_query($connection, $query);

if (!$result) {
    die("Database error: " . mysqli_error($connection));
}

$total_students = mysqli_num_rows($result);

?>

<!DOCTYPE html>

<html lang="en">

<head>

```
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Panel | College Management System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: #f4f7fc;
        font-family: 'Poppins', sans-serif;
        color: #1e293b;
    }

    .navbar-custom {
        background: #2563eb;
        padding: 15px 30px;
        color: #fff;
        box-shadow: 0 5px 20px rgba(0, 0, 0, .12);
    }

    .logo {
        font-size: 22px;
        font-weight: 700;
    }

    .logo i {
        margin-right: 8px;
    }

    .panel-name {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 500;
    }

    .dashboard {
        padding: 35px;
    }

    .welcome-section {
        margin-bottom: 30px;
    }

    .welcome-section h2 {
        font-weight: 700;
        margin-bottom: 5px;
    }

    .welcome-section p {
        color: #64748b;
        margin: 0;
    }

    .stat-card {
        background: #fff;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, .07);
        transition: .3s;
        height: 100%;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-icon {
        width: 55px;
        height: 55px;
        border-radius: 15px;
        background: #e8efff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 15px;
    }

    .stat-card h3 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .stat-card p {
        color: #64748b;
        margin: 0;
    }

    .table-card {
        background: #fff;
        margin-top: 30px;
        padding: 25px;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, .07);
    }

    .title {
        font-weight: 700;
    }

    .search-box {
        max-width: 320px;
        height: 45px;
        border-radius: 12px;
        border: 2px solid #e2e8f0;
    }

    .search-box:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
    }

    .table {
        margin-bottom: 0;
    }

    .table th {
        background: #2563eb;
        color: #fff;
        border: none;
        padding: 15px;
        white-space: nowrap;
    }

    .table td {
        vertical-align: middle;
        padding: 14px;
    }

    .table tbody tr {
        transition: .2s;
    }

    .table tbody tr:hover {
        background: #f5f8ff;
    }

    .profile-image {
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
        background: #e8efff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        border: 3px solid #2563eb;
    }

    .student-name {
        font-weight: 600;
    }

    .course-badge {
        background: #e8efff;
        color: #2563eb;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }

    .view-btn {
        background: #2563eb;
        color: #fff;
        border: none;
        padding: 8px 14px;
        border-radius: 9px;
        text-decoration: none;
        display: inline-block;
        transition: .3s;
    }

    .view-btn:hover {
        background: #1d4ed8;
        color: #fff;
        transform: translateY(-2px);
    }

    .footer {
        text-align: center;
        padding: 25px;
        color: #64748b;
        font-size: 14px;
    }

    .no-data {
        text-align: center;
        padding: 50px;
        color: #94a3b8;
    }

    .no-data i {
        font-size: 45px;
        margin-bottom: 15px;
    }

    @media(max-width: 768px) {

        .dashboard {
            padding: 20px 15px;
        }

        .navbar-custom {
            padding: 15px;
        }

        .logo {
            font-size: 17px;
        }

        .panel-name span {
            display: none;
        }

        .table-card {
            padding: 15px;
        }

        .search-box {
            max-width: 100%;
            width: 100%;
        }

    }

</style>
```

</head>

<body>

<nav class="navbar-custom d-flex justify-content-between align-items-center">

```
<div class="logo">

    <i class="fa-solid fa-graduation-cap"></i>

    College Management System

</div>


<div class="panel-name">

    <i class="fa-solid fa-user-graduate"></i>

    <span>Student Panel</span>

</div>
```

</nav>

<div class="dashboard">

```
<div class="welcome-section">

    <h2>
        Student Portal 👋
    </h2>

    <p>
        View student information and access your academic profile.
    </p>

</div>


<div class="row g-4 mb-4">


    <div class="col-lg-4 col-md-6">

        <div class="stat-card">

            <div class="stat-icon">

                <i class="fa-solid fa-users"></i>

            </div>

            <h3>
                <?php echo $total_students; ?>
            </h3>

            <p>
                Total Students
            </p>

        </div>

    </div>


    <div class="col-lg-4 col-md-6">

        <div class="stat-card">

            <div class="stat-icon">

                <i class="fa-solid fa-user-graduate"></i>

            </div>

            <h3>
                2026
            </h3>

            <p>
                Academic Year
            </p>

        </div>

    </div>


    <div class="col-lg-4 col-md-12">

        <div class="stat-card">

            <div class="stat-icon">

                <i class="fa-solid fa-book-open"></i>

            </div>

            <h3>
                5
            </h3>

            <p>
                Available Courses
            </p>

        </div>

    </div>


</div>


<div class="table-card">


    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">


        <div>

            <h3 class="title mb-1">
                Student List
            </h3>

            <small class="text-muted">
                Select a student to view their profile
            </small>

        </div>


        <input
            type="text"
            id="search"
            class="form-control search-box"
            placeholder="Search Student...">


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

                if ($total_students > 0) {

                    $display_id = 1;

                    while ($row = mysqli_fetch_assoc($result)) {

                ?>


                        <tr>


                            <td>
                                <?php echo $display_id; ?>
                            </td>


                            <td>

                                <?php

                                if (!empty($row["profile_image"])) {

                                    echo '<img
                                        src="' . htmlspecialchars($row["profile_image"]) . '"
                                        class="profile-image">';

                                } else {

                                    echo '<div class="default-profile">
                                        <i class="fa-solid fa-user"></i>
                                    </div>';

                                }

                                ?>

                            </td>


                            <td>

                                <span class="student-name">

                                    <?php
                                    echo htmlspecialchars($row["sname"]);
                                    ?>

                                </span>

                            </td>


                            <td>

                                <span class="course-badge">

                                    <?php
                                    echo htmlspecialchars($row["course"]);
                                    ?>

                                </span>

                            </td>


                            <td>

                                <?php
                                echo htmlspecialchars($row["mobile"]);
                                ?>

                            </td>


                            <td>

                                <?php
                                echo htmlspecialchars($row["email"]);
                                ?>

                            </td>


                            <td>

                                <a
                                   
                                
                                    class="view-btn">

                                    <i class="fa-solid fa-eye me-1"></i>

                                    View

                                </a>

                            </td>


                        </tr>


                <?php

                        $display_id++;

                    }

                } else {

                ?>


                    <tr>

                        <td colspan="7">

                            <div class="no-data">

                                <i class="fa-solid fa-user-slash"></i>

                                <h5>
                                    No Students Found
                                </h5>

                                <p>
                                    There are currently no students in the database.
                                </p>

                            </div>

                        </td>

                    </tr>


                <?php

                }

                ?>


            </tbody>


        </table>


    </div>


</div>


</div>

<div class="footer">

© 2026 College Management System


</div>

<script>

    let search = document.getElementById("search");

    search.addEventListener("keyup", function () {

        let filter = this.value.toLowerCase();

        let rows = document.querySelectorAll("#studentTable tbody tr");

        rows.forEach(function (row) {

            let text = row.innerText.toLowerCase();

            row.style.display = text.includes(filter) ? "" : "none";

        });

    });

</script>

</body>

</html>
