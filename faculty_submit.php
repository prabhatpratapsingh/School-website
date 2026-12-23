<?php require_once "./connection.php";

if(isset($_POST["submit"])){
    $fname = $_POST["fname"];
    $department = $_POST["department"];
    $mobile = $_POST["mobile"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "INSERT INTO `faculty`(`profile_image`, `fname`, `department`, `email`, `password`, `mobile`)
     VALUES (NULL,  '$fname', '$department', '$email', '$password', '$mobile')";

    if(mysqli_query($connection, $sql)){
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
    title: "Data Saved Successfully!",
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






        
        echo "<script>window.reload();</script>";
    } else {
        echo "Error: " . mysqli_error($connection);
    }

}
?>



>