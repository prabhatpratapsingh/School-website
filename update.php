<?php

require_once"./connection.php"; 

if(isset($_POST["id"])){
    $id=$_POST['id'];
    $sname = $_POST["sname"];
    $course = $_POST["course"];
    $mobile = $_POST["mobile"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    $query="UPDATE `students` SET `sname`='$sname',
    `course`='$course',`mobile`='$mobile',`email`='$email',`password`='$password' WHERE id=$id";

    $result= mysqli_query($connection,$query);

    if($result){
        ?>




   <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
  Swal.fire({
    title: "Data updated Successfully",
    icon: "success",
    confirmButtonText: "OK"
}).then((result) => {
    if (result.isConfirmed) {
        window.location.href = "admin.php";
    }
});
    </script>
</body>
</html>


<?php
    }
    

}

?>