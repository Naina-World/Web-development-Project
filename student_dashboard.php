<?php
session_start();
include 'Includes/db.php';
// -------- Redirect if student is not logged in --------
if (!isset($_SESSION['student_id'])) {
    header("Location: student-login.php");
    exit();
}

// -------- Fetch Logged-in Student Data --------
$student_id = $_SESSION['student_id'];
$query = mysqli_query($conn, "SELECT * FROM student WHERE id='$student_id'");
$student = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Dashboard</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;


        }

        .wrapper {
            min-height: 95vh;
            width: 100%;
            display: flex;
            flex-direction: column;
        }

        .container {
            width: 50%;
            margin: 120px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            

            h2 {
                text-align: center;
                margin-bottom: 10px;
            }
        }



        .info p {
            font-size: 17px;
            margin: 8px 0;
        }

        .logout-btn {
            display: block;
            margin: 20px auto;
            width: 120px;
            text-align: center;
            padding: 10px;
            background: #d9534f;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }

        .logout-btn:hover {
            background: #c9302c;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <?php include "Includes/component/header.php";
        ?>
        <div class="container">

            <h2>Welcome, <?php echo $student['full_name']; ?> 👋</h2>
            <hr><br>

            <div class="info">
                <p><b>Full Name:</b> <?php echo $student['full_name']; ?></p>
                <p><b>Email:</b> <?php echo $student['email']; ?></p>
                <p><b>Phone:</b> <?php echo $student['phone']; ?></p>
                <p><b>Gender:</b> <?php echo $student['gender']; ?></p>
                <p><b>Date of Birth:</b> <?php echo $student['dob']; ?></p>
                <p><b>Department:</b> <?php echo $student['department']; ?></p>
            </div>

            <a href="index.php" class="logout-btn">Logout</a>

        </div>

    </div>


    <?php include "Includes/component/Footer.php";
    ?>


</body>

</html>