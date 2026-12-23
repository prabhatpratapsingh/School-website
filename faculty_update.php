<?php

require_once "./connection.php";

if (isset($_POST["id"])) {

    $id = $_POST["id"];
    $fname = $_POST["fname"];
    $department = $_POST["department"];
    $mobile = $_POST["mobile"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    $query = "UPDATE faculty SET
                fname='$fname',
                department='$department',
                mobile='$mobile',
                email='$email',
                password='$password'
              WHERE id=$id";

    $result = mysqli_query($connection, $query);

    if ($result) {
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Update</title>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

<script>
Swal.fire({
    title: "Data Updated Successfully!",
    icon: "success",
    confirmButtonText: "OK"
}).then((result) => {

    if (result.isConfirmed) {
        window.location.href = "faculty_admin.php";
    }

});
</script>

</body>
</html>

<?php
    } else {

        echo "Update Error: " . mysqli_error($connection);

    }

} else {

    echo "ID not received.";

}

?>
