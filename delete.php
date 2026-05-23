<?php

$conn = mysqli_connect("localhost","root","","student_db");

$id = $_GET['id'];

$query = "DELETE FROM students WHERE id='$id'";

mysqli_query($conn,$query);

header("Location:view_students.php");

?>