<?php


session_start();



// echo "<pre>";
// print_r($_SESSION);
// die();



if (isset($_SESSION['role'])) {

    if ($_SESSION['role'] == 'student') {
        header("Location: student_profile.php");
        exit;
    }

    if ($_SESSION['role'] == 'faculty') {
        header("Location: front.php");
        exit;
    }
}


// if (isset($_SESSION['user_id'])) {
//     if ($_SESSION['role'] === 'student') {
//         header("Location: student/dashboard.php");
//         exit;
//     }

//     if ($_SESSION['role'] === 'faculty') {
//         header("Location: faculty/dashboard.php");
//         exit;
//     }
// }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Login</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #111827, #1e3a8a);
        }

        .login-box {
            width: 400px;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .login-box h1 {
            text-align: center;
            margin-bottom: 10px;
            color: #1e3a8a;
        }

        .login-box p {
            text-align: center;
            color: #777;
            margin-bottom: 25px;
        }

        .role-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
        }

        .role-buttons button {
            width: 50%;
            padding: 12px;
            border: 2px solid #1e3a8a;
            background: white;
            color: #1e3a8a;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .role-buttons button.active {
            background: #1e3a8a;
            color: white;
        }

        .input-group {
            margin-bottom: 18px;
        }

        .input-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        .input-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
        }

        .input-group input:focus {
            border-color: #1e3a8a;
        }

        .login-btn {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 8px;
            background: #1e3a8a;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .login-btn:hover {
            background: #172554;
        }

        .error {
            background: #fee2e2;
            color: #b91c1c;
            padding: 10px;
            border-radius: 7px;
            margin-bottom: 15px;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h1>Welcome Back</h1>
    <p>Login to your college account</p>

    <?php
    if (isset($_GET['error'])) {
        echo '<div class="error">Invalid email, password, or account type.</div>';
    }
    ?>

   <form action="login_process.php" method="POST">


        <input type="hidden" name="role" id="role" value="student">
      

        <div class="role-buttons">
            <button type="button" id="studentBtn" class="active" onclick="selectRole('student')">
                Student
            </button>

            <button type="button" id="facultyBtn" onclick="selectRole('faculty')">
                Faculty
            </button>
        </div>

        <div class="input-group">
            <label>Email</label>
            <input
                type="email"
                name="email"
                autocomplete="username"
                id="email"
                required
            >
        </div>

        <div class="input-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                autocomplete="current-password"
                 id="password"
                required
            >
        </div>

        <button type="submit" class="login-btn">
            Login
        </button>

    </form>

</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>

function selectRole(role) {

    document.getElementById("role").value = role;

    document.getElementById("studentBtn").classList.remove("active");
    document.getElementById("facultyBtn").classList.remove("active");

    if (role === "student") {
        document.getElementById("studentBtn").classList.add("active");
    } else {
        document.getElementById("facultyBtn").classList.add("active");
    }
}

$("form").on("submit", function(e) {

    e.preventDefault();

    $.ajax({
        method: "POST",
        url: "login_process.php",
        data: {
            role: $("#role").val(),
            email: $("#email").val(),
            password: $("#password").val(),
            action: "login"
        }

    }).done(function(data) {

        console.log(data);

        var final_data = JSON.parse(data);

        if (final_data.status == 1) {

            if (final_data.role == "student") {
                window.location.href = "student_profile.php";
            }

            else if (final_data.role == "faculty") {
                window.location.href = "faculty_profile.php";
            }

        } else {
            alert(final_data.message);
        }

    });

});
                        //     if (final_data.action == "edit") {
    //   res = res.trim();
    //     if(res === "1"){
    //        window.location.href ="clgweb.php";
    //     }
    //     else 
    //         alert("error");
//      })
// });

// ("form").on("submit", function(e) {
//             //  var id= $(this).data("id");

//      e.preventDefault();
    
// $ $.ajax({
//         method: "POST",
//         url: "login_process.php",
//         data: {
//     role: $("#role").val(),
//     email: $("#email").val(),
//     password: $("#password").val(),
//     action: 'login'
// }

//      }).done(function(data) {

//     console.log(data);

//     var final_data = JSON.parse(data);

//     if (final_data.status == 1) {

//         if (final_data.role == "student") {
//             window.location.href = "student_profile.php";
//         }

//         else if (final_data.role == "faculty") {
//             window.location.href = "front.php";
//         }

//     } else {
//         alert(final_data.message);
//     }
// });

// });
   








</script>

</body>
</html> 