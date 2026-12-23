<?php

require_once "./connection.php";

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Invalid student ID.");
}

$id = (int)$_GET["id"];

$query = "SELECT * FROM students WHERE id = $id";
$result = mysqli_query($connection, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Student not found.");
}

$student = mysqli_fetch_assoc($result);


if (isset($_POST["update_profile"])) {

    $sname = trim($_POST["sname"]);
    $mobile = trim($_POST["mobile"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if ($sname == "" || $mobile == "" || $email == "") {

        echo "<script>
                alert('Name, mobile and email cannot be empty.');
              </script>";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        echo "<script>
                alert('Please enter a valid email address.');
              </script>";

    } elseif (!preg_match('/^[0-9]{10,15}$/', $mobile)) {

        echo "<script>
                alert('Please enter a valid mobile number.');
              </script>";

    } else {

        $profile_image = $student["profile_image"];


        if (
            isset($_FILES["profile_image"]) &&
            $_FILES["profile_image"]["error"] == 0
        ) {

            $file_name = $_FILES["profile_image"]["name"];
            $file_tmp = $_FILES["profile_image"]["tmp_name"];
            $file_size = $_FILES["profile_image"]["size"];

            $file_ext = strtolower(
                pathinfo($file_name, PATHINFO_EXTENSION)
            );

            $allowed_extensions = [
                "jpg",
                "jpeg",
                "png",
                "webp"
            ];


            if (!in_array($file_ext, $allowed_extensions)) {

                echo "<script>
                        alert('Only JPG, JPEG, PNG and WEBP images are allowed.');
                      </script>";

                exit;

            }


            if ($file_size > 5 * 1024 * 1024) {

                echo "<script>
                        alert('Image size must be less than 5 MB.');
                      </script>";

                exit;

            }


            $upload_folder = "uploads/";

            if (!is_dir($upload_folder)) {
                mkdir($upload_folder, 0777, true);
            }


            $new_file_name =
                "student_" .
                $id .
                "_" .
                time() .
                "." .
                $file_ext;


            $upload_path =
                $upload_folder .
                $new_file_name;


            if (move_uploaded_file($file_tmp, $upload_path)) {

                if (
                    !empty($student["profile_image"]) &&
                    file_exists($student["profile_image"])
                ) {

                    unlink($student["profile_image"]);

                }

                $profile_image = $upload_path;

            }

        }


        if ($password != "") {

            $password_value = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

        } else {

            $password_value = $student["password"];

        }


        $sname = mysqli_real_escape_string(
            $connection,
            $sname
        );

        $mobile = mysqli_real_escape_string(
            $connection,
            $mobile
        );

        $email = mysqli_real_escape_string(
            $connection,
            $email
        );

        $password_value = mysqli_real_escape_string(
            $connection,
            $password_value
        );

        $profile_image = mysqli_real_escape_string(
            $connection,
            $profile_image
        );


        $update_query = "UPDATE students SET

            sname = '$sname',

            mobile = '$mobile',

            email = '$email',

            password = '$password_value',

            profile_image = '$profile_image'

            WHERE id = $id";


        $update_result = mysqli_query(
            $connection,
            $update_query
        );


        if ($update_result) {

            echo "<script>

                    alert('Personal details updated successfully.');

                    window.location =
                    'student_profile.php?id=$id';

                  </script>";

            exit;

        } else {

            echo "<script>

                    alert('Something went wrong while updating your profile.');

                  </script>";

        }

    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

```
<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0">

<title>
    Edit Personal Details | Student Panel
</title>


<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">


<link
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    rel="stylesheet">


<link
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">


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


    .page-container {
        min-height: calc(100vh - 70px);
        display: flex;
        justify-content: center;
        padding: 40px 20px;
    }


    .edit-card {
        background: white;
        width: 100%;
        max-width: 750px;
        border-radius: 25px;
        padding: 35px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, .08);
    }


    .heading {
        text-align: center;
        margin-bottom: 30px;
    }


    .heading h2 {
        font-weight: 700;
        margin-bottom: 5px;
    }


    .heading p {
        color: #64748b;
        margin: 0;
    }


    .profile-preview {
        text-align: center;
        margin-bottom: 30px;
    }


    .profile-image {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid #2563eb;
    }


    .default-profile {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        background: #e8efff;
        color: #2563eb;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 50px;
        border: 5px solid #2563eb;
    }


    .image-input {
        margin-top: 15px;
    }


    .form-label {
        font-weight: 600;
        margin-bottom: 8px;
    }


    .form-control {
        height: 48px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
    }


    .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
    }


    .readonly-field {
        background: #f1f5f9 !important;
        cursor: not-allowed;
    }


    .readonly-note {
        font-size: 12px;
        color: #94a3b8;
        margin-top: 5px;
    }


    .security-note {
        background: #f8faff;
        border-left: 4px solid #2563eb;
        padding: 14px;
        border-radius: 8px;
        margin-bottom: 25px;
        font-size: 13px;
        color: #64748b;
    }


    .save-btn {
        background: #2563eb;
        color: white;
        border: none;
        width: 100%;
        padding: 13px;
        border-radius: 11px;
        font-weight: 600;
        font-size: 16px;
        transition: .3s;
    }


    .save-btn:hover {
        background: #1d4ed8;
        transform: translateY(-2px);
    }


    .cancel-btn {
        background: #e2e8f0;
        color: #334155;
        text-decoration: none;
        width: 100%;
        padding: 13px;
        border-radius: 11px;
        display: block;
        text-align: center;
        font-weight: 600;
    }


    .password-note {
        color: #94a3b8;
        font-size: 12px;
        margin-top: 5px;
    }


    @media(max-width: 576px) {

        .navbar-custom {
            padding: 15px;
        }


        .logo {
            font-size: 17px;
        }


        .edit-card {
            padding: 25px 18px;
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


<a
    href="student_profile.php?id=<?php echo $id; ?>"
    class="back-btn">

    <i class="fa-solid fa-arrow-left me-2"></i>

    Back to Profile

</a>
```

</nav>

<div class="page-container">

```
<div class="edit-card">


    <div class="heading">

        <h2>
            Edit Personal Details
        </h2>

        <p>
            Update your personal information
        </p>

    </div>


    <div class="security-note">

        <i class="fa-solid fa-circle-info me-2"></i>

        You can edit your personal details below.
        Academic information is controlled by the administrator.

    </div>


    <form
        method="POST"
        enctype="multipart/form-data">


        <div class="profile-preview">


            <?php

            if (!empty($student["profile_image"])) {

                echo '<img
                    src="' . htmlspecialchars($student["profile_image"]) . '"
                    class="profile-image"
                    id="preview">';

            } else {

                echo '<div
                    class="default-profile"
                    id="defaultProfile">

                    <i class="fa-solid fa-user"></i>

                </div>';

            }

            ?>


            <div class="image-input">

                <label
                    for="profile_image"
                    class="form-label">

                    Profile Picture

                </label>


                <input
                    type="file"
                    name="profile_image"
                    id="profile_image"
                    class="form-control"
                    accept="image/png,image/jpeg,image/webp">

            </div>

        </div>


        <div class="row g-4">


            <div class="col-md-6">

                <label
                    for="sname"
                    class="form-label">

                    Full Name

                </label>


                <input
                    type="text"
                    name="sname"
                    id="sname"
                    class="form-control"
                    value="<?php echo htmlspecialchars($student["sname"]); ?>"
                    required>

            </div>


            <div class="col-md-6">

                <label
                    for="mobile"
                    class="form-label">

                    Mobile Number

                </label>


                <input
                    type="tel"
                    name="mobile"
                    id="mobile"
                    class="form-control"
                    value="<?php echo htmlspecialchars($student["mobile"]); ?>"
                    maxlength="15"
                    required>

            </div>


            <div class="col-12">

                <label
                    for="email"
                    class="form-label">

                    Email Address

                </label>


                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control"
                    value="<?php echo htmlspecialchars($student["email"]); ?>"
                    required>

            </div>


            <div class="col-12">

                <label
                    for="password"
                    class="form-label">

                    New Password

                </label>


                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control"
                    placeholder="Enter new password or leave blank">


                <div class="password-note">

                    <i class="fa-solid fa-lock me-1"></i>

                    Leave blank if you don't want to change your password.

                </div>

            </div>


            <div class="col-md-6">

                <label
                    class="form-label">

                    Student ID

                </label>


                <input
                    type="text"
                    class="form-control readonly-field"
                    value="<?php echo $student["id"]; ?>"
                    readonly>


                <div class="readonly-note">

                    <i class="fa-solid fa-lock me-1"></i>

                    Student ID cannot be changed.

                </div>

            </div>


            <div class="col-md-6">

                <label
                    class="form-label">

                    Course

                </label>


                <input
                    type="text"
                    class="form-control readonly-field"
                    value="<?php echo htmlspecialchars($student["course"]); ?>"
                    readonly>


                <div class="readonly-note">

                    <i class="fa-solid fa-lock me-1"></i>

                    Course can only be changed by administrator.

                </div>

            </div>


            <div class="col-12">


                <div class="row g-3 mt-2">


                    <div class="col-md-6">

                        <a
                            href="student_profile.php?id=<?php echo $id; ?>"
                            class="cancel-btn">

                            Cancel

                        </a>

                    </div>


                    <div class="col-md-6">

                        <button
                            type="submit"
                            name="update_profile"
                            class="save-btn">

                            <i class="fa-solid fa-floppy-disk me-2"></i>

                            Save Changes

                        </button>

                    </div>


                </div>


            </div>


        </div>


    </form>


</div>
```

</div>

<script>

    let imageInput =
        document.getElementById("profile_image");


    imageInput.addEventListener(
        "change",
        function () {

            let file = this.files[0];

            if (!file) {
                return;
            }


            let allowed =
                [
                    "image/jpeg",
                    "image/png",
                    "image/webp"
                ];


            if (!allowed.includes(file.type)) {

                alert(
                    "Please select JPG, PNG or WEBP image."
                );

                this.value = "";

                return;

            }


            if (file.size > 5 * 1024 * 1024) {

                alert(
                    "Image size must be less than 5 MB."
                );

                this.value = "";

                return;

            }


            let reader =
                new FileReader();


            reader.onload =
                function (event) {

                    let preview =
                        document.getElementById(
                            "preview"
                        );

                    let defaultProfile =
                        document.getElementById(
                            "defaultProfile"
                        );


                    if (defaultProfile) {

                        defaultProfile.outerHTML =
                            '<img src="' +
                            event.target.result +
                            '" class="profile-image" id="preview">';

                    } else {

                        preview.src =
                            event.target.result;

                    }

                };


            reader.readAsDataURL(file);

        }
    );


</script>

</body>

</html>
