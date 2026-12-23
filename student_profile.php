<?php

require_once "./connection.php";
session_start();


if (!isset($_SESSION['id']) || !is_numeric($_SESSION['id'])) {
header("Location: login.php");
    
die("Invalid student ID.");
}
$id = $_SESSION['id'];

$query = "SELECT * FROM students WHERE id = $id";
$result = mysqli_query($connection, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Student not found.");
}

$student = mysqli_fetch_assoc($result);

$fee_query = "SELECT * FROM fees WHERE student_id = $id ORDER BY fee_id DESC LIMIT 1";
$fee_result = mysqli_query($connection, $fee_query);
$fee = mysqli_fetch_assoc($fee_result);

$attendance_query = "SELECT * FROM attendance WHERE student_id = $id ORDER BY attendance_id DESC LIMIT 1";
$attendance_result = mysqli_query($connection, $attendance_query);
$attendance = mysqli_fetch_assoc($attendance_result);

$result_query = "SELECT * FROM results WHERE student_id = $id ORDER BY result_id DESC LIMIT 10";
$result_result = mysqli_query($connection, $result_query);

$assignment_query = "SELECT * FROM assignments WHERE student_id = $id ORDER BY assignment_id DESC LIMIT 10";
$assignment_result = mysqli_query($connection, $assignment_query);

$notice_query = "SELECT * FROM notices ORDER BY notice_id DESC LIMIT 5";
$notice_result = mysqli_query($connection, $notice_query);

$pending_fee = $fee ? $fee["pending_fee"] : 0;
$attendance_percentage = $attendance ? $attendance["attendance_percentage"] : 0;

?>

<!DOCTYPE html>

<html lang="en">

<head>


<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
    <?php echo htmlspecialchars($student["sname"]); ?> | Student Profile
</title>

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
        color: white;
        padding: 15px 30px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, .12);
    }

    .logo {
        font-size: 22px;
        font-weight: 700;
    }

    .logo i {
        margin-right: 8px;
    }

    .back-btn {
        color: white;
        text-decoration: none;
        padding: 8px 15px;
        border-radius: 9px;
        transition: .3s;
    }

    .back-btn:hover {
        background: rgba(255, 255, 255, .15);
        color: white;
    }

    .logout-btn {
        background: #dc2626;
        color: white;
        text-decoration: none;
        padding: 8px 15px;
        border-radius: 9px;
        transition: .3s;
    }

    .logout-btn:hover {
        background: #b91c1c;
        color: white;
    }

    .dashboard {
        padding: 35px;
    }

    .page-heading {
        margin-bottom: 25px;
    }

    .page-heading h2 {
        font-weight: 700;
        margin-bottom: 5px;
    }

    .page-heading p {
        color: #64748b;
        margin: 0;
    }

    .profile-card {
        background: white;
        border-radius: 22px;
        padding: 35px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, .07);
        margin-bottom: 30px;
    }

    .profile-main {
        display: flex;
        align-items: center;
        gap: 30px;
    }

    .profile-image {
        width: 145px;
        height: 145px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid #2563eb;
        box-shadow: 0 10px 25px rgba(37, 99, 235, .25);
    }

    .default-profile {
        width: 145px;
        height: 145px;
        border-radius: 50%;
        background: #e8efff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 55px;
        border: 5px solid #2563eb;
    }

    .profile-info h2 {
        font-weight: 700;
        margin-bottom: 8px;
    }

    .course {
        display: inline-block;
        background: #e8efff;
        color: #2563eb;
        padding: 7px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .profile-info p {
        margin-bottom: 7px;
        color: #64748b;
    }

    .profile-info i {
        width: 25px;
        color: #2563eb;
    }

    .edit-btn {
        background: #2563eb;
        color: white;
        text-decoration: none;
        padding: 11px 20px;
        border-radius: 10px;
        display: inline-block;
        transition: .3s;
    }

    .edit-btn:hover {
        background: #1d4ed8;
        color: white;
        transform: translateY(-2px);
    }

    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 23px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, .07);
        height: 100%;
        transition: .3s;
    }

    .stat-card:hover {
        transform: translateY(-4px);
    }

    .stat-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: #e8efff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 14px;
    }

    .stat-card h4 {
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .stat-card p {
        color: #64748b;
        margin: 0;
        font-size: 14px;
    }

    .section-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, .07);
        height: 100%;
    }

    .section-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .section-title h4 {
        font-weight: 700;
        margin: 0;
    }

    .section-title i {
        color: #2563eb;
    }

    .table {
        margin-bottom: 0;
    }

    .table th {
        background: #2563eb;
        color: white;
        border: none;
        padding: 13px;
    }

    .table td {
        padding: 13px;
        vertical-align: middle;
    }

    .status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-success {
        background: #dcfce7;
        color: #15803d;
    }

    .status-warning {
        background: #fef3c7;
        color: #b45309;
    }

    .status-danger {
        background: #fee2e2;
        color: #dc2626;
    }

    .fee-number {
        font-size: 22px;
        font-weight: 700;
    }

    .fee-label {
        color: #64748b;
        font-size: 13px;
    }

    .progress {
        height: 12px;
        border-radius: 20px;
        background: #e2e8f0;
    }

    .progress-bar {
        background: #2563eb;
        border-radius: 20px;
    }

    .notice-item {
        background: #f8faff;
        border-left: 4px solid #2563eb;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 12px;
    }

    .notice-item:last-child {
        margin-bottom: 0;
    }

    .notice-item h6 {
        font-weight: 600;
        margin-bottom: 5px;
    }

    .notice-item p {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 6px;
    }

    .notice-date {
        color: #2563eb;
        font-size: 12px;
        font-weight: 600;
    }

    .empty-data {
        text-align: center;
        padding: 30px 10px;
        color: #94a3b8;
    }

    .empty-data i {
        font-size: 35px;
        margin-bottom: 10px;
    }

    .footer {
        text-align: center;
        padding: 25px;
        color: #64748b;
        font-size: 14px;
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

        .profile-main {
            flex-direction: column;
            text-align: center;
        }

        .profile-card {
            padding: 25px 15px;
        }

    }

</style>

</head>

<body>

<nav class="navbar-custom d-flex justify-content-between align-items-center">


<div class="logo">

    <i class="fa-solid fa-graduation-cap"></i>

    College Management System

</div>


<div class="d-flex align-items-center gap-2">

<a href="student.php" class="back-btn">

    <i class="fa-solid fa-arrow-left me-2"></i>

    Back to Students

</a>

<a href="logout.php" class="logout-btn">

    <i class="fa-solid fa-right-from-bracket me-2"></i>

    Logout

</a>

</div>


</nav>

<div class="dashboard">


<div class="page-heading">

    <h2>
        Student Profile
    </h2>

    <p>
        Complete academic and personal information
    </p>

</div>


<div class="profile-card">


    <div class="row align-items-center">


        <div class="col-lg-9">


            <div class="profile-main">


                <?php

                if (!empty($student["profile_image"])) {

                    echo '<img
                        src="' . htmlspecialchars($student["profile_image"]) . '"
                        class="profile-image">';

                } else {

                    echo '<div class="default-profile">

                        <i class="fa-solid fa-user"></i>

                    </div>';

                }

                ?>


                <div class="profile-info">


                    <h2>

                        <?php
                        echo htmlspecialchars($student["sname"]);
                        ?>

                    </h2>


                    <span class="course">

                        <i class="fa-solid fa-book me-1"></i>

                        <?php
                        echo htmlspecialchars($student["course"]);
                        ?>

                    </span>


                    <p>

                        <i class="fa-solid fa-id-card"></i>

                        Student ID:
                        <?php echo $student["id"]; ?>

                    </p>


                    <p>

                        <i class="fa-solid fa-phone"></i>

                        <?php
                        echo htmlspecialchars($student["mobile"]);
                        ?>

                    </p>


                    <p>

                        <i class="fa-solid fa-envelope"></i>

                        <?php
                        echo htmlspecialchars($student["email"]);
                        ?>

                    </p>


                </div>


            </div>


        </div>


        <div class="col-lg-3 text-lg-end text-center mt-4 mt-lg-0">

            <a
                href="edit.php"
                class="edit-btn">

                <i class="fa-solid fa-pen me-2"></i>

                Edit Profile

            </a>

        </div>


    </div>


</div>


<div class="row g-4 mb-4">


    <div class="col-lg-3 col-md-6">

        <div class="stat-card">

            <div class="stat-icon">

                <i class="fa-solid fa-calendar-check"></i>

            </div>

            <h4>

                <?php

                echo $attendance
                    ? number_format($attendance["attendance_percentage"], 1) . "%"
                    : "N/A";

                ?>

            </h4>

            <p>
                Attendance
            </p>

        </div>

    </div>


    <div class="col-lg-3 col-md-6">

        <div class="stat-card">

            <div class="stat-icon">

                <i class="fa-solid fa-indian-rupee-sign"></i>

            </div>

            <h4>

                ₹<?php echo number_format($pending_fee, 2); ?>

            </h4>

            <p>
                Pending Fees
            </p>

        </div>

    </div>


    <div class="col-lg-3 col-md-6">

        <div class="stat-card">

            <div class="stat-icon">

                <i class="fa-solid fa-file-pen"></i>

            </div>

            <h4>

                <?php

                $pending_assignments = 0;

                while ($assignment_count = mysqli_fetch_assoc($assignment_result)) {

                    if (strtolower($assignment_count["status"]) == "pending") {

                        $pending_assignments++;

                    }

                }

                mysqli_data_seek($assignment_result, 0);

                echo $pending_assignments;

                ?>

            </h4>

            <p>
                Pending Assignments
            </p>

        </div>

    </div>


    <div class="col-lg-3 col-md-6">

        <div class="stat-card">

            <div class="stat-icon">

                <i class="fa-solid fa-book-open"></i>

            </div>

            <h4>

                <?php
                echo htmlspecialchars($student["course"]);
                ?>

            </h4>

            <p>
                Course
            </p>

        </div>

    </div>


</div>


<div class="row g-4">


    <div class="col-lg-7">


        <div class="section-card">


            <div class="section-title">

                <h4>

                    <i class="fa-solid fa-chart-line me-2"></i>

                    Results

                </h4>

            </div>


            <?php if (mysqli_num_rows($result_result) > 0) { ?>


                <div class="table-responsive">

                    <table class="table table-hover">


                        <thead>

                            <tr>

                                <th>Subject</th>

                                <th>Marks</th>

                                <th>Grade</th>

                                <th>Semester</th>

                            </tr>

                        </thead>


                        <tbody>


                            <?php while ($row = mysqli_fetch_assoc($result_result)) { ?>


                                <tr>

                                    <td>

                                        <?php
                                        echo htmlspecialchars($row["subject"]);
                                        ?>

                                    </td>

                                    <td>

                                        <strong>

                                            <?php
                                            echo htmlspecialchars($row["marks"]);
                                            ?>

                                        </strong>

                                    </td>

                                    <td>

                                        <span class="status status-success">

                                            <?php
                                            echo htmlspecialchars($row["grade"]);
                                            ?>

                                        </span>

                                    </td>

                                    <td>

                                        <?php
                                        echo htmlspecialchars($row["semester"]);
                                        ?>

                                    </td>

                                </tr>


                            <?php } ?>


                        </tbody>


                    </table>

                </div>


            <?php } else { ?>


                <div class="empty-data">

                    <i class="fa-solid fa-chart-column"></i>

                    <p>
                        No results available.
                    </p>

                </div>


            <?php } ?>


        </div>


    </div>


    <div class="col-lg-5">


        <div class="section-card">


            <div class="section-title">

                <h4>

                    <i class="fa-solid fa-wallet me-2"></i>

                    Fees

                </h4>

            </div>


            <?php if ($fee) { ?>


                <div class="row text-center">


                    <div class="col-4">

                        <div class="fee-number">

                            ₹<?php echo number_format($fee["total_fee"], 0); ?>

                        </div>

                        <div class="fee-label">
                            Total
                        </div>

                    </div>


                    <div class="col-4">

                        <div class="fee-number text-success">

                            ₹<?php echo number_format($fee["paid_fee"], 0); ?>

                        </div>

                        <div class="fee-label">
                            Paid
                        </div>

                    </div>


                    <div class="col-4">

                        <div class="fee-number text-danger">

                            ₹<?php echo number_format($fee["pending_fee"], 0); ?>

                        </div>

                        <div class="fee-label">
                            Pending
                        </div>

                    </div>


                </div>


                <?php

                $fee_percentage = 0;

                if ($fee["total_fee"] > 0) {

                    $fee_percentage =
                        ($fee["paid_fee"] / $fee["total_fee"]) * 100;

                }

                ?>


                <div class="mt-4">

                    <div class="d-flex justify-content-between mb-2">

                        <small>
                            Fee Payment
                        </small>

                        <small>

                            <?php
                            echo number_format($fee_percentage, 0);
                            ?>%

                        </small>

                    </div>


                    <div class="progress">

                        <div
                            class="progress-bar"
                            style="width: <?php echo $fee_percentage; ?>%">

                        </div>

                    </div>

                </div>


                <div class="text-center mt-4">

                    <span class="status

                    <?php

                    if (strtolower($fee["payment_status"]) == "paid") {

                        echo "status-success";

                    } elseif (strtolower($fee["payment_status"]) == "pending") {

                        echo "status-warning";

                    } else {

                        echo "status-danger";

                    }

                    ?>">

                        <?php
                        echo htmlspecialchars($fee["payment_status"]);
                        ?>

                    </span>

                </div>


            <?php } else { ?>


                <div class="empty-data">

                    <i class="fa-solid fa-wallet"></i>

                    <p>
                        No fee information available.
                    </p>

                </div>


            <?php } ?>


        </div>


    </div>


    <div class="col-lg-6">


        <div class="section-card">


            <div class="section-title">

                <h4>

                    <i class="fa-solid fa-clipboard-list me-2"></i>

                    Assignments

                </h4>

            </div>


            <?php if (mysqli_num_rows($assignment_result) > 0) { ?>


                <div class="table-responsive">

                    <table class="table table-hover">


                        <thead>

                            <tr>

                                <th>Subject</th>

                                <th>Assignment</th>

                                <th>Status</th>

                            </tr>

                        </thead>


                        <tbody>


                            <?php while ($assignment = mysqli_fetch_assoc($assignment_result)) { ?>


                                <tr>

                                    <td>

                                        <?php
                                        echo htmlspecialchars($assignment["subject"]);
                                        ?>

                                    </td>

                                    <td>

                                        <?php
                                        echo htmlspecialchars($assignment["title"]);
                                        ?>

                                    </td>

                                    <td>


                                        <?php

                                        if (strtolower($assignment["status"]) == "submitted") {

                                            echo '<span class="status status-success">
                                                Submitted
                                            </span>';

                                        } elseif (strtolower($assignment["status"]) == "pending") {

                                            echo '<span class="status status-warning">
                                                Pending
                                            </span>';

                                        } else {

                                            echo '<span class="status status-danger">' .
                                                htmlspecialchars($assignment["status"]) .
                                                '</span>';

                                        }

                                        ?>


                                    </td>

                                </tr>


                            <?php } ?>


                        </tbody>


                    </table>

                </div>


            <?php } else { ?>


                <div class="empty-data">

                    <i class="fa-solid fa-clipboard"></i>

                    <p>
                        No assignments available.
                    </p>

                </div>


            <?php } ?>


        </div>


    </div>


    <div class="col-lg-6">


        <div class="section-card">


            <div class="section-title">

                <h4>

                    <i class="fa-solid fa-calendar-check me-2"></i>

                    Attendance

                </h4>

            </div>


            <?php if ($attendance) { ?>


                <div class="text-center">


                    <div class="stat-icon mx-auto">

                        <i class="fa-solid fa-user-check"></i>

                    </div>


                    <h2 class="fw-bold">

                        <?php
                        echo number_format(
                            $attendance["attendance_percentage"],
                            1
                        );
                        ?>%

                    </h2>


                    <p class="text-muted">
                        Overall Attendance
                    </p>


                </div>


                <div class="progress mt-3">

                    <div
                        class="progress-bar"
                        style="width: <?php echo $attendance["attendance_percentage"]; ?>%">

                    </div>

                </div>


                <div class="row text-center mt-4">


                    <div class="col-6">

                        <h5 class="text-success fw-bold">

                            <?php
                            echo $attendance["present_days"];
                            ?>

                        </h5>

                        <small class="text-muted">
                            Present Days
                        </small>

                    </div>


                    <div class="col-6">

                        <h5 class="text-danger fw-bold">

                            <?php
                            echo $attendance["absent_days"];
                            ?>

                        </h5>

                        <small class="text-muted">
                            Absent Days
                        </small>

                    </div>


                </div>


            <?php } else { ?>


                <div class="empty-data">

                    <i class="fa-solid fa-calendar-xmark"></i>

                    <p>
                        No attendance information available.
                    </p>

                </div>


            <?php } ?>


        </div>


    </div>


    <div class="col-12">


        <div class="section-card">


            <div class="section-title">

                <h4>

                    <i class="fa-solid fa-bullhorn me-2"></i>

                    Latest Notices

                </h4>

            </div>


            <?php if (mysqli_num_rows($notice_result) > 0) { ?>


                <?php while ($notice = mysqli_fetch_assoc($notice_result)) { ?>


                    <div class="notice-item">


                        <h6>

                            <?php
                            echo htmlspecialchars($notice["title"]);
                            ?>

                        </h6>


                        <p>

                            <?php
                            echo htmlspecialchars($notice["description"]);
                            ?>

                        </p>


                        <span class="notice-date">

                            <i class="fa-regular fa-calendar me-1"></i>

                            <?php
                            echo htmlspecialchars($notice["notice_date"]);
                            ?>

                        </span>


                    </div>


                <?php } ?>


            <?php } else { ?>


                <div class="empty-data">

                    <i class="fa-solid fa-bell-slash"></i>

                    <p>
                        No notices available.
                    </p>

                </div>


            <?php } ?>


        </div>


    </div>


</div>


</div>

<div class="footer">


© 2026 College Management System


</div>

</body>

</html>
