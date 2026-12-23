<?php
// require_once "./connection.php";

// session_start();

// $action = $_POST["action"];


// if ($action == "login") {


// $role = $_POST["role"];
// $email = $_POST["email"];
// $password = $_POST["password"];
// $role = $_POST["role"];

//     if($role == 'student'){
//         $query = "SELECT `id`,`profile_image`,`sname` FROM `students`
//                 WHERE `email` = '$email'
//                 AND `password` = '$password'";
//     }

//     $result = mysqli_query($connection, $query);

//     $final_Res = mysqli_fetch_assoc($result);

//      if (mysqli_num_rows($result) > 0) {
//             $res = [
//                 "status" => 1,
//                 "role" => $role,
//                 $_SESSION['id'] = $final_Res['id'],
//                 $_SESSION['profile_image'] = $final_Res['profile_image'],
//                 $_SESSION['sname'] = $final_Res['sname'],
//                 $_SESSION['role'] = $role
//             ];
        
//         } else {
//             $res = [
//                 "status" => 0,
//             ];
//         }
//         echo json_encode($res);
// }

// session_start();

// $action = $_POST["action"] ?? "";

// if ($action == "login") {

//     $role = $_POST["role"] ?? "";
//     $email = $_POST["email"] ?? "";
//     $password = $_POST["password"] ?? "";

//     if ($role == "student") {

//         $query = "SELECT id, profile_image, sname
//                   FROM students
//                   WHERE email = '$email'
//                   AND password = '$password'";

//     } elseif ($role == "faculty") {

//         $query = "SELECT id, profile_image, fname
//                   FROM faculty
//                   WHERE email = '$email'
//                   AND password = '$password'";

//     } else {

//         echo json_encode([
//             "status" => 0,
//             "message" => "Invalid role"
//         ]);

//         exit;
//     }

//     $result = mysqli_query($connection, $query);

//     if ($result && mysqli_num_rows($result) > 0) {

//         $final_Res = mysqli_fetch_assoc($result);

//         $_SESSION['id'] = $final_Res['id'];
//         $_SESSION['profile_image'] = $final_Res['profile_image'];
//         $_SESSION['role'] = $role;

//         if ($role == "student") {
//             $_SESSION['sname'] = $final_Res['sname'];
//         }

//         if ($role == "faculty") {
//             $_SESSION['fname'] = $final_Res['fname'];
//         }

//         echo json_encode([
//             "status" => 1,
//             "role" => $role
//         ]);

//     } else {

//         echo json_encode([
//             "status" => 0,
//             "message" => "Invalid email or password"
//         ]);
//     }
// }
// 







//  else {

//     echo "error in program";

// }




require_once "./connection.php";

session_start();

$action = $_POST["action"] ?? "";

if ($action == "login") {

    $role = $_POST["role"] ?? "";
    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";

    if ($role == "student") {

        $query = "SELECT id, profile_image, sname
                  FROM students
                  WHERE email = '$email'
                  AND password = '$password'";

    } elseif ($role == "faculty") {

        $query = "SELECT id, profile_image, fname
                  FROM faculty
                  WHERE email = '$email'
                  AND password = '$password'";

    } else {

        echo json_encode([
            "status" => 0,
            "message" => "Invalid role"
        ]);

        exit;
    }

    $result = mysqli_query($connection, $query);

    if ($result && mysqli_num_rows($result) > 0) {

        $final_Res = mysqli_fetch_assoc($result);

        $_SESSION['id'] = $final_Res['id'];
        $_SESSION['profile_image'] = $final_Res['profile_image'];
        $_SESSION['role'] = $role;

        if ($role == "student") {
            $_SESSION['sname'] = $final_Res['sname'];
        }

        if ($role == "faculty") {
            $_SESSION['fname'] = $final_Res['fname'];
        }

        echo json_encode([
            "status" => 1,
            "role" => $role
        ]);

    } else {

        echo json_encode([
            "status" => 0,
            "message" => "Invalid email or password"
        ]);
    }
}

?>

