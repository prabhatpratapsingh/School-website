

<?php

require_once "./connection.php";
session_start();


if (isset($_SESSION['id']) && is_numeric($_SESSION['id'])) {
    $id = $_SESSION['id'];
}else{
header("Location: logout.php");

}


    if (isset($id)) {
        $query = "SELECT * from `faculty` where id=$id";
        $result = mysqli_query($connection, $query);
        $row = mysqli_fetch_assoc($result);
    }


?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Faculty Profile</title>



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

.back-btn,
.logout-btn {
    color: white;
    text-decoration: none;
    padding: 8px 15px;
    border-radius: 9px;
}

.back-btn:hover {
    background: rgba(255,255,255,.15);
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

.profile-card {
    background: white;
    border-radius: 22px;
    padding: 35px;
    box-shadow: 0 10px 30px rgba(0,0,0,.07);
    max-width: 900px;
    margin: auto;
}

.profile-image {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 5px solid #2563eb;
}

.default-profile {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: #e8efff;
    color: #2563eb;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 45px;
    border: 5px solid #2563eb;
    margin: auto;
}

.profile-preview {
    text-align: center;
    margin-bottom: 30px;
}

.form-label {
    font-weight: 600;
    margin-bottom: 8px;
}

.form-control {
    border-radius: 10px;
    padding: 11px 14px;
}

.readonly {
    background: #f1f5f9;
}

.save-btn {
    background: #2563eb;
    color: white;
    border: none;
    padding: 11px 22px;
    border-radius: 10px;
}

.cancel-btn {
    background: #e2e8f0;
    color: #334155;
    text-decoration: none;
    padding: 11px 22px;
    border-radius: 10px;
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

    .profile-card {
        padding: 25px 18px;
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

    <div class="d-flex gap-2">

        <a href="faculty.php" class="back-btn">
            <i class="fa-solid fa-arrow-left me-2"></i>
            Back
        </a>

        <a href="logout.php" class="logout-btn">
            <i class="fa-solid fa-right-from-bracket me-2"></i>
            Logout
        </a>

    </div>

</nav>


<div class="dashboard">

    <div class="page-heading text-center">

        <h2>Faculty Profile</h2>

        <p>
            Faculty personal and professional information
        </p>

    </div>


    <div class="profile-card">

        <div class="profile-preview">

            <div class="default-profile">
                <i class="fa-solid fa-user-tie"></i>
            </div>

        </div>


        <?php if (isset($error)) { ?>
            <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error); ?></div>
        <?php } ?>

        <form action="faculty_update.php" method="POST">
 
            <div class="row g-4">

               
 <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>">

                <div class="col-md-6">

                    <label class="form-label">
                        Full Name
                    </label>

                    <input
                        type="text"
                        name="fname"
                        class="form-control"
                        placeholder="Enter faculty name"
                        value="<?php echo htmlspecialchars($row['fname']); ?>"
                        required>

                </div>


                <div class="col-md-6">

                    <label class="form-label">
                        Department
                    </label>

                    <input
                        type="text"
                        name="department"
                        class="form-control"
                        placeholder="Enter department"
                        value="<?php echo htmlspecialchars($row['department'] ?? ''); ?>">

                </div>


                <div class="col-md-6">

                    <label class="form-label">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Enter email"
                        value="<?php echo htmlspecialchars($row['email']); ?>"
                        required>

                </div>


                <div class="col-md-6">

                    <label class="form-label">
                        Mobile
                    </label>

                    <input
                        type="text"
                        name="mobile"
                        class="form-control"
                        placeholder="Enter mobile number"
                        value="<?php echo htmlspecialchars($row['mobile'] ?? ''); ?>">

                </div>


                <div class="col-12">

                    <label class="form-label">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Leave blank to keep the current password">

                </div>

            </div>


            <div class="d-flex justify-content-end gap-2 mt-4">

                <a href="faculty.php" class="cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="save-btn" name="submit">
                    <i class="fa-solid fa-floppy-disk me-2"></i>
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</div>


<div class="footer">
    © 2026 College Management System
</div>

</body>
</html>
