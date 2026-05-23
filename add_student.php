<?php

$conn = mysqli_connect("localhost","root","","student_db");

if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $roll = $_POST['roll'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $attendance = $_POST['attendance'];

$query = "INSERT INTO students(name,roll_no,email,course,attendance)

VALUES('$name','$roll','$email','$course','$attendance')";

    mysqli_query($conn,$query);

    echo "Student Added Successfully";
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Add Student</title>
</head>

<body>

<h1>Add Student</h1>

<form method="POST">

    Name:
    <input type="text" name="name">
    <br><br>

    Roll Number:
    <input type="text" name="roll">
    <br><br>

    Email:
    <input type="email" name="email">
    <br><br>

    Course:
    <input type="text" name="course">
    <br><br>
    <br><br>

Attendance:
<input type="number" name="attendance">

    <button type="submit" name="submit">
        Add Student
    </button>
    <br><br>



</form>

</body>
</html>