<?php
require_once "./connection.php";
session_start();

if (!isset($_SESSION['id']) || !is_numeric($_SESSION['id'])) {
    header("Location: login.php");
    die("Invalid faculty ID.");
}

$id = (int) $_SESSION['id'];

$query = "SELECT * FROM faculty WHERE id = $id";
$result = mysqli_query($connection, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Faculty not found.");
}

$faculty = mysqli_fetch_assoc($result);

function facultyValue($data, $keys, $default = "N/A") {
    foreach ($keys as $key) {
        if (isset($data[$key]) && $data[$key] !== "") {
            return $data[$key];
        }
    }
    return $default;
}

$name = facultyValue($faculty, ["fname", "faculty_name", "name", "full_name"]);
$email = facultyValue($faculty, ["email"]);
$mobile = facultyValue($faculty, ["mobile", "phone", "contact"]);
$department = facultyValue($faculty, ["department", "dept"]);
$designation = facultyValue($faculty, ["designation", "position", "role"]);
$qualification = facultyValue($faculty, ["qualification", "education"]);
$joining_date = facultyValue($faculty, ["joining_date", "date_of_joining"]);
$profile_image = facultyValue($faculty, ["profile_image", "image"], "");

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?php echo htmlspecialchars($name); ?> | Faculty Profile</title>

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

.back-btn,
.logout-btn {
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

.profile-card,
.section-card,
.stat-card {
    background: white;
    box-shadow: 0 10px 30px rgba(0, 0, 0, .07);
}

.profile-card {
    border-radius: 22px;
    padding: 35px;
    margin-bottom: 30px;
}

.profile-main {
    display: flex;
    align-items: center;
    gap: 30px;
}

.profile-image,
.default-profile {
    width: 145px;
    height: 145px;
    border-radius: 50%;
}

.profile-image {
    object-fit: cover;
    border: 5px solid #2563eb;
    box-shadow: 0 10px 25px rgba(37, 99, 235, .25);
}

.default-profile {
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

.badge-custom {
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
    border-radius: 20px;
    padding: 23px;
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
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 4px;
}

.stat-card p {
    color: #64748b;
    margin: 0;
    font-size: 14px;
}

.section-card {
    border-radius: 20px;
    padding: 25px;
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

.info-row {
    padding: 14px 0;
    border-bottom: 1px solid #e2e8f0;
}

.info-row:last-child {
    border-bottom: none;
}

.info-label {
    color: #64748b;
    font-size: 14px;
}

.info-value {
    font-weight: 600;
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

<a href="faculty.php" class="back-btn">
    <i class="fa-solid fa-arrow-left me-2"></i>
    Faculty
</a>

<a href="logout.php" class="logout-btn">
    <i class="fa-solid fa-right-from-bracket me-2"></i>
    Logout
</a>

</div>

</nav>

<div class="dashboard">

<div class="page-heading">
    <h2>Faculty Profile</h2>
    <p>Complete professional and personal information</p>
</div>

<div class="profile-card">

<div class="row align-items-center">

<div class="col-lg-9">

<div class="profile-main">

<?php
if ($profile_image !== "") {
    echo '<img src="' . htmlspecialchars($profile_image) . '" class="profile-image">';
} else {
    echo '<div class="default-profile">
        <i class="fa-solid fa-user-tie"></i>
    </div>';
}
?>

<div class="profile-info">

<h2><?php echo htmlspecialchars($name); ?></h2>

<span class="badge-custom">
    <i class="fa-solid fa-briefcase me-1"></i>
    <?php echo htmlspecialchars($designation); ?>
</span>

<p>
    <i class="fa-solid fa-id-card"></i>
    Faculty ID: <?php echo htmlspecialchars($faculty["id"] ?? $id); ?>
</p>

<p>
    <i class="fa-solid fa-building"></i>
    <?php echo htmlspecialchars($department); ?>
</p>

<p>
    <i class="fa-solid fa-phone"></i>
    <?php echo htmlspecialchars($mobile); ?>
</p>

<p>
    <i class="fa-solid fa-envelope"></i>
    <?php echo htmlspecialchars($email); ?>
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
    <i class="fa-solid fa-building"></i>
</div>

<h4><?php echo htmlspecialchars($department); ?></h4>
<p>Department</p>

</div>
</div>

<div class="col-lg-3 col-md-6">
<div class="stat-card">

<div class="stat-icon">
    <i class="fa-solid fa-user-tie"></i>
</div>

<h4><?php echo htmlspecialchars($designation); ?></h4>
<p>Designation</p>

</div>
</div>

<div class="col-lg-3 col-md-6">
<div class="stat-card">

<div class="stat-icon">
    <i class="fa-solid fa-graduation-cap"></i>
</div>

<h4><?php echo htmlspecialchars($qualification); ?></h4>
<p>Qualification</p>

</div>
</div>

<div class="col-lg-3 col-md-6">
<div class="stat-card">

<div class="stat-icon">
    <i class="fa-solid fa-calendar"></i>
</div>

<h4><?php echo htmlspecialchars($joining_date); ?></h4>
<p>Joining Date</p>

</div>
</div>

</div>

<div class="row g-4">

<div class="col-lg-6">

<div class="section-card">

<div class="section-title">
<h4>
    <i class="fa-solid fa-user me-2"></i>
    Personal Information
</h4>
</div>

<div class="info-row d-flex justify-content-between gap-3">
<span class="info-label">Full Name</span>
<span class="info-value text-end"><?php echo htmlspecialchars($name); ?></span>
</div>

<div class="info-row d-flex justify-content-between gap-3">
<span class="info-label">Email</span>
<span class="info-value text-end"><?php echo htmlspecialchars($email); ?></span>
</div>

<div class="info-row d-flex justify-content-between gap-3">
<span class="info-label">Mobile</span>
<span class="info-value text-end"><?php echo htmlspecialchars($mobile); ?></span>
</div>

<div class="info-row d-flex justify-content-between gap-3">
<span class="info-label">Qualification</span>
<span class="info-value text-end"><?php echo htmlspecialchars($qualification); ?></span>
</div>

</div>

</div>

<div class="col-lg-6">

<div class="section-card">

<div class="section-title">
<h4>
    <i class="fa-solid fa-briefcase me-2"></i>
    Professional Information
</h4>
</div>

<div class="info-row d-flex justify-content-between gap-3">
<span class="info-label">Faculty ID</span>
<span class="info-value text-end"><?php echo htmlspecialchars($faculty["id"] ?? $id); ?></span>
</div>

<div class="info-row d-flex justify-content-between gap-3">
<span class="info-label">Department</span>
<span class="info-value text-end"><?php echo htmlspecialchars($department); ?></span>
</div>

<div class="info-row d-flex justify-content-between gap-3">
<span class="info-label">Designation</span>
<span class="info-value text-end"><?php echo htmlspecialchars($designation); ?></span>
</div>

<div class="info-row d-flex justify-content-between gap-3">
<span class="info-label">Joining Date</span>
<span class="info-value text-end"><?php echo htmlspecialchars($joining_date); ?></span>
</div>

</div>

</div>

<div class="col-12">

<div class="section-card">

<div class="section-title">
<h4>
    <i class="fa-solid fa-address-card me-2"></i>
    Faculty Details
</h4>
</div>

<div class="row">

<?php
$skip = [
    "id",
    "fname",
    "faculty_name",
    "name",
    "full_name",
    "email",
    "mobile",
    "phone",
    "contact",
    "department",
    "dept",
    "designation",
    "position",
    "role",
    "qualification",
    "education",
    "joining_date",
    "date_of_joining",
    "profile_image",
    "image",
    "password"
];

foreach ($faculty as $key => $value) {
    if (in_array($key, $skip) || $value === "") {
        continue;
    }

    echo '<div class="col-md-6">
        <div class="info-row">
            <div class="info-label">' . htmlspecialchars(ucwords(str_replace("_", " ", $key))) . '</div>
            <div class="info-value mt-1">' . htmlspecialchars($value) . '</div>
        </div>
    </div>';
}
?>

</div>

</div>

</div>

</div>

</div>

<div class="footer">
© 2026 College Management System
</div>

</body>
</html>
