<?php

require_once "./connection.php";
session_start();

if (
    !isset($_SESSION['id']) ||
    !is_numeric($_SESSION['id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] != 'faculty'
) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['id'];

$query = "SELECT * FROM faculty WHERE id = $id";
$result = mysqli_query($connection, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Faculty not found.");
}

$faculty = mysqli_fetch_assoc($result);
$default_profile_image = "assets/images/default-faculty-avatar.svg";
$profile_image = trim($faculty["profile_image"] ?? "") ?: $default_profile_image;

$student_query = "SELECT COUNT(*) AS total_students FROM students";
$student_result = mysqli_query($connection, $student_query);
$student_data = mysqli_fetch_assoc($student_result);

$result_query = "SELECT COUNT(*) AS total_results FROM results";
$result_result = mysqli_query($connection, $result_query);
$result_data = mysqli_fetch_assoc($result_result);

$assignment_query = "SELECT COUNT(*) AS total_assignments FROM assignments";
$assignment_result = mysqli_query($connection, $assignment_query);
$assignment_data = mysqli_fetch_assoc($assignment_result);

$notice_query = "SELECT * FROM notices ORDER BY notice_id DESC LIMIT 5";
$notice_result = mysqli_query($connection, $notice_query);

$total_students = $student_data["total_students"] ?? 0;
$total_results = $result_data["total_results"] ?? 0;
$total_assignments = $assignment_data["total_assignments"] ?? 0;

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
    <?php echo htmlspecialchars($faculty["fname"]); ?> | Faculty Profile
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
    box-shadow: 0 5px 20px rgba(0,0,0,.12);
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
    background: rgba(255,255,255,.15);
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
    box-shadow: 0 10px 30px rgba(0,0,0,.07);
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
    box-shadow: 0 10px 25px rgba(37,99,235,.25);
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

.department {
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
    box-shadow: 0 10px 25px rgba(0,0,0,.07);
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
    box-shadow: 0 10px 25px rgba(0,0,0,.07);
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

.management-btn {
    display: block;
    text-decoration: none;
    color: #1e293b;
    background: #f8faff;
    padding: 18px;
    border-radius: 12px;
    margin-bottom: 12px;
    transition: .3s;
}

.management-btn:hover {
    background: #e8efff;
    color: #2563eb;
    transform: translateX(5px);
}

.management-btn i {
    color: #2563eb;
    width: 30px;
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

@media(max-width:768px) {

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

<a href="front.php" class="back-btn">
    <i class="fa-solid fa-arrow-left me-2"></i>
    Dashboard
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
    Faculty Profile
</h2>

<p>
    Complete faculty information and academic management
</p>

</div>

<div class="profile-card">

<div class="row align-items-center">

<div class="col-lg-9">

<div class="profile-main">

<img
    src="<?php echo htmlspecialchars($profile_image); ?>"
    class="profile-image"
    alt="Profile picture of <?php echo htmlspecialchars($faculty["fname"]); ?>">

<div class="profile-info">

<h2>
    <?php echo htmlspecialchars($faculty["fname"]); ?>
</h2>

<span class="department">

<i class="fa-solid fa-building me-1"></i>

<?php echo htmlspecialchars($faculty["department"]); ?>

</span>

<p>

<i class="fa-solid fa-id-card"></i>

Faculty ID:
<?php echo htmlspecialchars($faculty["id"]); ?>

</p>



<p>

<i class="fa-solid fa-phone"></i>

<?php echo htmlspecialchars($faculty["mobile"]); ?>

</p>

<p>

<i class="fa-solid fa-envelope"></i>

<?php echo htmlspecialchars($faculty["email"]); ?>

</p>

</div>

</div>

</div>

<div class="col-lg-3 text-lg-end text-center mt-4 mt-lg-0">

<a href="faculty_edit.php" class="edit-btn">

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
    <i class="fa-solid fa-user-graduate"></i>
</div>

<h4>
    <?php echo $total_students; ?>
</h4>

<p>
    Total Students
</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="stat-card">

<div class="stat-icon">
    <i class="fa-solid fa-chart-line"></i>
</div>

<h4>
    <?php echo $total_results; ?>
</h4>

<p>
    Result Records
</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="stat-card">

<div class="stat-icon">
    <i class="fa-solid fa-file-pen"></i>
</div>

<h4>
    <?php echo $total_assignments; ?>
</h4>

<p>
    Assignments
</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="stat-card">

<div class="stat-icon">
    <i class="fa-solid fa-chalkboard-user"></i>
</div>

<h4>
    Faculty
</h4>

<p>
    Account Type
</p>

</div>

</div>

</div>

<div class="row g-4">

<div class="col-lg-6">

<div class="section-card">

<div class="section-title">

<h4>
    <i class="fa-solid fa-bars-progress me-2"></i>
    Academic Management
</h4>

</div>

<a href="admin.php" class="management-btn">
    <i class="fa-solid fa-user-graduate"></i>
    Manage Students
</a>
<!-- <a href="admin.php" class="management-btn">
    <i class="fa-solid fa-user-graduate"></i>
    Edit Students
</a> -->

<a href="result.php" class="management-btn">
    <i class="fa-solid fa-chart-line"></i>
    Manage Results
</a>

<a href="attendance.php" class="management-btn">
    <i class="fa-solid fa-calendar-check"></i>
    Manage Attendance
</a>

<a href="assignments.php" class="management-btn">
    <i class="fa-solid fa-clipboard-list"></i>
    Manage Assignments
</a>

</div>

</div>

<div class="col-lg-6">

<div class="section-card">

<div class="section-title">

<h4>
    <i class="fa-solid fa-building-columns me-2"></i>
    Other Management
</h4>

</div>

<a href="fees.php" class="management-btn">
    <i class="fa-solid fa-wallet"></i>
    Manage Fees
</a>

<a href="notices.php" class="management-btn">
    <i class="fa-solid fa-bullhorn"></i>
    Manage Notices
</a>

<a href="faculty_edit.php" class="management-btn">
    <i class="fa-solid fa-user-pen"></i>
    Edit My Profile
</a>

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
    <?php echo htmlspecialchars($notice["title"]); ?>
</h6>

<p>
    <?php echo htmlspecialchars($notice["description"]); ?>
</p>

<span class="notice-date">

<i class="fa-regular fa-calendar me-1"></i>

<?php echo htmlspecialchars($notice["notice_date"]); ?>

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
