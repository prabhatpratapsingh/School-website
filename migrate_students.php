<?php

include "connection.php";

mysqli_begin_transaction($connection);

try {

    $students = mysqli_query($connection, "SELECT id, email, password FROM students");

    if (!$students) {
        throw new Exception("Could not fetch students.");
    }

    while ($student = mysqli_fetch_assoc($students)) {

        $student_id = $student['id'];
        $email = $student['email'];
        $plain_password = $student['password'];

        $check = mysqli_prepare(
            $connection,
            "SELECT id FROM users WHERE email = ?"
        );

        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);
        $result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($result) > 0) {

            $user = mysqli_fetch_assoc($result);
            $user_id = $user['id'];

        } else {

            $hashed_password = password_hash(
                $plain_password,
                PASSWORD_DEFAULT
            );

            $insert = mysqli_prepare(
                $connection,
                "INSERT INTO users (email, password, role) VALUES (?, ?, 'student')"
            );

            mysqli_stmt_bind_param(
                $insert,
                "ss",
                $email,
                $hashed_password
            );

            if (!mysqli_stmt_execute($insert)) {
                throw new Exception("Failed to create user for " . $email);
            }

            $user_id = mysqli_insert_id($connection);
        }

        $update = mysqli_prepare(
            $connection,
            "UPDATE students SET user_id = ? WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $update,
            "ii",
            $user_id,
            $student_id
        );

        if (!mysqli_stmt_execute($update)) {
            throw new Exception("Failed to link student ID " . $student_id);
        }
    }

    mysqli_commit($connection);

    echo "Student migration completed successfully.";

} catch (Exception $e) {

    mysqli_rollback($connection);

    echo "Migration failed: " . $e->getMessage();
}
?>