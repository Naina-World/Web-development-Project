<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="vieport" content="width = device-width,initial-scale=1.0">
    <title>
        Home - Student Management System
    </title>
    <link rel="stylesheet" href="Style/home.css">
</head>

<body>

    <div class="wrapper">

        <?php include "Includes/component/header.php";
        ?>


        <section class="welcome">
            <h1>
                Welcome to Student Management System
            </h1>

            <p>
                Login or Register to continue
            </p>

        </section>



        <!-- Main section -->
        <main class="main-section">



            <div class="side_image">
                <img src="student-management-system.png" alt="">
            </div>

            <div class="box">
                <h3>
                    Student Panel
                </h3>
                <a href="student-register.php" class="btn">Student Registration</a>
                <a href="student-login.php" class="btn">Student Login</a>
            </div>


        </main>
    </div>


    <?php include "Includes/component/Footer.php";
    ?>



</body>

</html>