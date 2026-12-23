<?php
require_once "./connection.php";
session_start();

$query = "SELECT id, profile_image, fname, department, email, mobile FROM faculty ORDER BY id DESC";
$result = mysqli_query($connection, $query);

if (!$result) {
    die("Error loading faculty data: " . mysqli_error($connection));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Faculty Management</title>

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

.toolbar {
    background: white;
    padding: 20px;
    border-radius: 18px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, .07);
    margin-bottom: 25px;
}

.search-box {
    position: relative;
}

.search-box i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #64748b;
}

.search-box input {
    padding-left: 42px;
    border-radius: 10px;
    border: 1px solid #dbe2ea;
    height: 45px;
}

.add-btn {
    background: #2563eb;
    color: white;
    text-decoration: none;
    padding: 11px 20px;
    border-radius: 10px;
    display: inline-block;
    transition: .3s;
}

.add-btn:hover {
    background: #1d4ed8;
    color: white;
}

.table-card {
    background: white;
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, .07);
}

.table {
    margin-bottom: 0;
}

.table th {
    background: #2563eb;
    color: white;
    border: none;
    padding: 14px;
    white-space: nowrap;
}

.table td {
    padding: 14px;
    vertical-align: middle;
}

.table tbody tr {
    transition: .2s;
}

.table tbody tr:hover {
    background: #f8faff;
}

.faculty-image {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #2563eb;
}

.default-image {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: #e8efff;
    color: #2563eb;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.name {
    font-weight: 600;
}

.department {
    background: #e8efff;
    color: #2563eb;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.action-btn {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    margin-right: 5px;
}

.edit-btn {
    background: #dbeafe;
    color: #2563eb;
}

.edit-btn:hover {
    background: #bfdbfe;
    color: #1d4ed8;
}

.delete-btn {
    background: #fee2e2;
    color: #dc2626;
}

.delete-btn:hover {
    background: #fecaca;
    color: #b91c1c;
}

.empty-data {
    text-align: center;
    padding: 40px;
    color: #94a3b8;
}

.empty-data i {
    font-size: 40px;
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

    .toolbar {
        padding: 15px;
    }

    .add-btn {
        width: 100%;
        text-align: center;
        margin-top: 12px;
    }

    .table-card {
        padding: 15px;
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

<a href="logout.php" class="logout-btn">
    <i class="fa-solid fa-right-from-bracket me-2"></i>
    Logout
</a>

</nav>

<div class="dashboard">

<div class="page-heading">
    <h2>Faculty Management</h2>
    <p>View and manage faculty information</p>
</div>

<div class="toolbar">

<div class="row align-items-center">

<div class="col-lg-8 col-md-7">
<div class="search-box">
    <i class="fa-solid fa-magnifying-glass"></i>
    <input type="text" id="searchInput" class="form-control" placeholder="Search faculty by name, department, email or mobile">
</div>
</div>

<div class="col-lg-4 col-md-5 text-md-end">
<a href="faculty_form.php" class="add-btn">
    <i class="fa-solid fa-plus me-2"></i>
    Add New Faculty
</a>
</div>

</div>

</div>

<div class="table-card">

<div class="table-responsive">

<table class="table table-hover" id="facultyTable">

<thead>
<tr>
    <th>Photo</th>
    <th>ID</th>
    
    <th>Name</th>
    <th>Department</th>
    <th>Email</th>
    <th>Mobile</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

<?php if (mysqli_num_rows($result) > 0) { ?>

<?php while ($faculty = mysqli_fetch_assoc($result)) { ?>

<tr>

<td>
<?php
if (!empty($faculty["profile_image"])) {
    echo '<img src="' . htmlspecialchars($faculty["profile_image"]) . '" class="faculty-image">';
} else {
    echo '<div class="default-image"><i class="fa-solid fa-user-tie"></i></div>';
}
?>
</td>

<td>
<strong><?php echo htmlspecialchars($faculty["id"]); ?></strong>
</td>




<td class="name">
<?php echo htmlspecialchars($faculty["fname"]); ?>
</td>

<td>
<?php if (!empty($faculty["department"])) { ?>
<span class="department">
    <?php echo htmlspecialchars($faculty["department"]); ?>
</span>
<?php } else { ?>
<span class="text-muted">N/A</span>
<?php } ?>
</td>

<td>
<?php echo htmlspecialchars($faculty["email"]); ?>
</td>

<td>
<?php echo !empty($faculty["mobile"]) ? htmlspecialchars($faculty["mobile"]) : "N/A"; ?>
</td>

<td>

<a href="faculty_edit.php?id=<?php echo $faculty["id"]; ?>" class="action-btn edit-btn" title="Edit">
    <i class="fa-solid fa-pen"></i>
</a>

<a href="faculty_delete.php?id=<?php echo $faculty["id"]; ?>" class="action-btn delete-btn" title="Delete" onclick="return confirm('Are you sure you want to delete this faculty member?');">
    <i class="fa-solid fa-trash"></i>
</a>

</td>

</tr>

<?php } ?>

<?php } else { ?>

<tr>
<td colspan="8">

<div class="empty-data">
    <i class="fa-solid fa-user-tie"></i>
    <p>No faculty records found.</p>
</div>

</td>
</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

<div class="footer">
© 2026 College Management System
</div>

<script>
document.getElementById("searchInput").addEventListener("keyup", function () {
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll("#facultyTable tbody tr");

    rows.forEach(function (row) {
        row.style.display = row.innerText.toLowerCase().includes(value) ? "" : "none";
    });
});
</script>

</body>
</html>
