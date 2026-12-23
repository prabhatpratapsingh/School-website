<?php 
 
 require_once "./connection.php";


?>



<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>College Management System</title>

    <link rel="stylesheet" href="style.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <?php

    session_start();


if (isset($_SESSION['id']) && is_numeric($_SESSION['id'])) {
    $id = $_SESSION['id'];
}else{
header("Location: logout.php");

}


    if (isset($id)) {
        $query = "SELECT * from `students` where id=$id";
        $result = mysqli_query($connection, $query);
        $row = mysqli_fetch_assoc($result);
    }



    ?>

</head>

<body>

<div class="background">

    <div class="shape one"></div>

    <div class="shape two"></div>

</div>

<div class="container">

    <div class="register-card">

        <div class="left-side">

            <div class="logo">

                <i class="fa-solid fa-graduation-cap"></i>

            </div>

            <h1>College Management System</h1>

            <p>
                Register your account and manage everything from one modern dashboard.
            </p>

        </div>

        <div class="right-side">

            <h2>Create Account</h2>

            <p class="subtitle">Welcome! Fill the details below.</p>

            

            <form method="POST" action="update.php" id="myfrm" enctype="multipart/form-data" >

                <div class="profile">

                    <input type="file" id="profileInput" accept="image/*" hidden>

                    <label for="profileInput">

                        <!-- <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" id="preview"> -->

                        <!-- <span class="camera">

                            <i class="fa-solid fa-camera"></i> -->
                            <div class="mb-3">

                    

                    <input
                    type="hidden"
                    name="id"
                    class="form-control"
                    value="<?php echo $row['id']; ?>"> 

                </div>

                        </span>

                    </label>

                </div>

                <div class="mb-3">

                    <label>Full Name</label>

                    <input
                    type="text"
                    name="sname"
                    class="form-control"
                    value="<?php echo $row['sname']; ?>">

                </div>

                <div class="mb-3">

                    <label>Course</label>

                    <input
                    type="text"
                    name="course"
                    class="form-control"
                    value="<?php echo $row['course']; ?>">

                </div>

                <div class="mb-3">

                    <label>Mobile</label>

                    <input
                    type="text"
                    name="mobile"
                    class="form-control"
                   value="<?php echo $row['mobile']; ?>">

                </div>

                <div class="mb-3">

                    <label>Email</label>

                    <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="<?php echo $row['email']; ?>">

                </div>

                <div class="mb-4">

                    <label>Password</label>

                    <div class="input-group">

                        <input
                        type="password"
                        name="password"
                        class="form-control"
                        id="password"
                        value="<?php echo $row['password']; ?>">

                        <button
                        class="btn eye-btn"
                        type="button"
                        id="togglePassword">

                            <i class="fa-solid fa-eye"></i>

                        </button>

                    </div>

                </div>

                <button class="register-btn" name="updatebtn" onclick="finaledit(0)">

                    Update

                </button>

            </form>

        </div>

    </div>

</div>

<script>


const profileInput = document.getElementById("profileInput");

const preview = document.getElementById("preview");

profileInput.onchange = function(){

    preview.src = URL.createObjectURL(profileInput.files[0]);

}

const password = document.getElementById("password");

const toggle = document.getElementById("togglePassword");

toggle.onclick=function(){

    if(password.type==="password"){

        password.type="text";

        toggle.innerHTML='<i class="fa-solid fa-eye-slash"></i>';

    }

    else{

        password.type="password";

        toggle.innerHTML='<i class="fa-solid fa-eye"></i>';

    }

}

</script>

</body>

</html>