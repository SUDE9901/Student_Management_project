<?php

$conn = mysqli_connect("localhost","root","","student_db");

$query = "SELECT * FROM students";

$data = mysqli_query($conn,$query);

$total = mysqli_num_rows($data);

?>

<!DOCTYPE html>
<html>

<head>

<title>Student Management System</title>

<style>

body{
    font-family:Arial;
    background:#f2f2f2;
    text-align:center;
    padding-top:50px;
}

.box{
    background:white;
    width:400px;
    margin:auto;
    padding:30px;
    border-radius:10px;
}

a{
    text-decoration:none;
    background:blue;
    color:white;
    padding:10px 20px;
    display:inline-block;
    margin:10px;
    border-radius:5px;
}

h1{
    color:blue;
}

</style>

</head>

<body>

<div class="box">

<h1>Student Management System</h1>

<h2>Total Students:
<?php echo $total; ?>
</h2>

<a href="add_student.php">
Add Student
</a>

<a href="view_students.php">
View Students
</a>

</div>

</body>
</html>