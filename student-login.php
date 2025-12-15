<?php
session_start();
include 'Includes/db.php';
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];


    //check student exist
    $query = "SELECT *  FROM student WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $query);


    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);


        if (password_verify($password, $row['password'])) {
            $_SESSION['student_id'] = $row['id'];
            $_SESSION['student_name'] = $row['full_name'];

            header("Location: student_dashboard.php");
            exit();
        } else {
            $error = "Incorrect Password!";
        }
    } else {
        $error = "No student found with this email";
    }

}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>
    <link rel="stylesheet" href="Style/student-login.css">
</head>

<body>
    <div class="wrapper">
        <?php include 'Includes/component/header.php';
        ?>


        <div class="login-container">
            <h2>
                Student Login
            </h2>

            <form action="" method="POST">
                <label for="email">Email</label>
                <input type="email" placeholder="email" name="email" id="email" required>

                <label for="pass">
                    Password

                </label>
                <input type="password" placeholder="password" name="password">

                <button type="submit" name="login">Login</button>


            </form>

            <a href="student-register.php" class="create"><p>Create account</p> </a>

        </div>


        <?php
        if (isset($error)) {
            echo "<p style='color:red'>$error</p>";
        }
        ?>

    </div>


    <?php include 'Includes/Component/Footer.php';
    ?>



</body>

</html>