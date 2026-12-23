<?php
require_once './connection.php';

$error = '';

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    $error = 'Invalid faculty ID.';
} else {
    $id = (int) $_GET['id'];
    $profileImage = '';

    $selectStatement = mysqli_prepare($connection, 'SELECT profile_image FROM faculty WHERE id = ?');
    mysqli_stmt_bind_param($selectStatement, 'i', $id);
    mysqli_stmt_execute($selectStatement);
    $faculty = mysqli_fetch_assoc(mysqli_stmt_get_result($selectStatement));
    mysqli_stmt_close($selectStatement);

    if ($faculty === null) {
        $error = 'faculty not found.';
    } else {
        $profileImage = trim($faculty['profile_image'] ?? '');
        $deleteStatement = mysqli_prepare($connection, 'DELETE FROM faculty WHERE id = ?');
        mysqli_stmt_bind_param($deleteStatement, 'i', $id);

        if (!mysqli_stmt_execute($deleteStatement)) {
            $error = 'Delete failed: ' . mysqli_stmt_error($deleteStatement);
        }

        mysqli_stmt_close($deleteStatement);
    }
}

if ($error === '' && $profileImage !== '') {
    $uploadsDirectory = realpath(__DIR__ . '/uploads');
    $profileFile = realpath(__DIR__ . '/' . $profileImage);

    // Only delete files stored by this application in its uploads directory.
    if (
        $uploadsDirectory !== false &&
        $profileFile !== false &&
        str_starts_with($profileFile, $uploadsDirectory . DIRECTORY_SEPARATOR) &&
        is_file($profileFile)
    ) {
        unlink($profileFile);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Student</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <script>
        Swal.fire({
            title: <?php echo json_encode($error === '' ? 'Data Deleted Successfully' : 'Delete Failed'); ?>,
            text: <?php echo json_encode($error); ?>,
            icon: <?php echo json_encode($error === '' ? 'success' : 'error'); ?>,
            confirmButtonText: 'OK'
        }).then(() => {
            window.location.href = 'faculty_admin.php';
        });
    </script>
</body>
</html>
