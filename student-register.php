<?php

include 'Includes/db.php';

if (isset($_POST['register'])) {

    $full_name = $_POST["full_name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];
    $department = $_POST["department"];
    $dob = $_POST["dob"];
    $gender = $_POST["gender"];
    $password = $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $sql = "INSERT INTO student(full_name, email , password, department, phone,dob, address,  gender)
            VALUES ('$full_name' ,  '$email' , '$password', '$department' , '$phone' , '$dob' ,'$address',   '$gender' )";

    $execute = mysqli_query($conn, $sql);

    if ($execute) {
        echo "<script>alert('Successfull registration')</script>";

        echo "<script>window.location.href = 'student-login.php';</script>";
        exit;

    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student - Registration</title>
</head>

<body>


    <!DOCTYPE html>
    <html>

    <head>
        <title>Student Registration</title>
        <link rel="stylesheet" href="Style/student-register.css">
    </head>

    <body>

        <?php include "Includes/component/header.php";
        ?>

        <div class="container">

            <h2>Student Registration</h2>

            <form method="POST">

                <label for="f_name">Full Name</label>
                <input type="text" id="f_name" placeholder="name" name="full_name" required>

                <label for="email">Email Address</label>
                <input type="email" id="email" placeholder="email" name="email" required>

                <label for="num">Phone Number</label>
                <input type="text" id="num" placeholder="number" name="phone" required>

                <label for="add">Address</label>
                <input type="text" id="add" name="address" placeholder="address" required>

                <label for="dep"> Department </label>
                <select name="department" id="dep" required>
                    <option value="" hidden>Select Department</option>
                    <option value="Computer Science">Computer Science</option>
                    <option value="IT">IT</option>
                    <option value="Business">Business</option>
                    <option value="Mechanical">Mechanical</option>
                    <option value="Electrical">Electrical</option>
                </select>

                <label for="dob">Date of Birth</label>
                <input type="date" id="dob" name="dob" required>

                <label id="gen">Gender</label>
                <select name="gender" for="gen" required>
                    <option value="" hidden>Select Gender</option>
                    <option value="Female">Female</option>
                    <option value="Male">Male</option>
                    <option value="Other">Other</option>
                </select>

                <label for="pass">Create Password</label>
                <input type="password" id="pass" placeholder="password" name="password" required>

                <label for="pass">Confirm Password</label>
                <input type="password" id="pass" placeholder="password" name="password" required>

                <button type="submit" name="register">Register</button>

            </form>

        </div>




        <?php include "Includes/component/Footer.php";
        ?>


    </body>

    </html>

</body>

</html>