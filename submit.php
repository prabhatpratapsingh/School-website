<?php
require_once './connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['submit'])) {
    header('Location: form.php');
    exit;
}

$sname = trim($_POST['sname'] ?? '');
$course = trim($_POST['course'] ?? '');
$mobile = trim($_POST['mobile'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$profileImage = '';
$uploadedFilePath = null;
$error = '';

if ($sname === '' || $course === '' || $mobile === '' || $email === '' || $password === '') {
    $error = 'Please complete all required fields.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Please enter a valid email address.';
}

if ($error === '' && isset($_FILES['profile']) && $_FILES['profile']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['profile']['error'] !== UPLOAD_ERR_OK) {
        $error = 'The profile image could not be uploaded.';
    } elseif ($_FILES['profile']['size'] > 5 * 1024 * 1024) {
        $error = 'The profile image must be 5 MB or smaller.';
    } else {
        $imageInfo = @getimagesize($_FILES['profile']['tmp_name']);
        $extensions = [
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_PNG => 'png',
            IMAGETYPE_GIF => 'gif',
            IMAGETYPE_WEBP => 'webp',
        ];

        if ($imageInfo === false || !isset($extensions[$imageInfo[2]])) {
            $error = 'Please choose a JPG, PNG, GIF, or WebP image.';
        } else {
            $uploadDirectory = __DIR__ . '/uploads';

            if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true)) {
                $error = 'The upload folder could not be created.';
            } else {
                try {
                    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$imageInfo[2]];
                    $uploadedFilePath = $uploadDirectory . '/' . $filename;
                    $profileImage = 'uploads/' . $filename;

                    if (!move_uploaded_file($_FILES['profile']['tmp_name'], $uploadedFilePath)) {
                        $error = 'The profile image could not be saved.';
                        $uploadedFilePath = null;
                        $profileImage = '';
                    }
                } catch (Exception $exception) {
                    $error = 'A secure filename could not be generated for the profile image.';
                }
            }
        }
    }
}

if ($error === '') {
    $statement = mysqli_prepare(
        $connection,
        'INSERT INTO students (profile_image, sname, course, mobile, email, password) VALUES (?, ?, ?, ?, ?, ?)'
    );

    if ($statement === false) {
        $error = 'Could not prepare the student record.';
    } else {
        mysqli_stmt_bind_param($statement, 'ssssss', $profileImage, $sname, $course, $mobile, $email, $password);

        if (!mysqli_stmt_execute($statement)) {
            $error = 'Could not save the student record.';
        }

        mysqli_stmt_close($statement);
    }
}

if ($error !== '' && $uploadedFilePath !== null && file_exists($uploadedFilePath)) {
    unlink($uploadedFilePath);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <script>
        Swal.fire({
            title: <?php echo json_encode($error === '' ? 'Data Saved Successfully' : 'Registration Failed'); ?>,
            text: <?php echo json_encode($error); ?>,
            icon: <?php echo json_encode($error === '' ? 'success' : 'error'); ?>,
            confirmButtonText: 'OK'
        }).then(() => {
            window.location.href = <?php echo json_encode($error === '' ? 'admin.php' : 'form.php'); ?>;
        });
    </script>
</body>
</html>
