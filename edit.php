<?php

$conn = mysqli_connect("localhost","root","","student_db");

$id = $_GET['id'];

$query = "SELECT * FROM students WHERE id='$id'";

$data = mysqli_query($conn,$query);

$row = mysqli_fetch_assoc($data);

if(isset($_POST['update']))
{
    $name = $_POST['name'];
    $roll = $_POST['roll'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $update = "UPDATE students SET
    name='$name',
    roll_no='$roll',
    email='$email',
    course='$course'
    WHERE id='$id'";

    mysqli_query($conn,$update);

    header("Location:view_students.php");
}

?>

<h1>Edit Student</h1>

<form method="POST">

Name:
<input type="text" name="name"
value="<?php echo $row['name']; ?>">
<br><br>

Roll:
<input type="text" name="roll"
value="<?php echo $row['roll_no']; ?>">
<br><br>

Email:
<input type="email" name="email"
value="<?php echo $row['email']; ?>">
<br><br>

Course:
<input type="text" name="course"
value="<?php echo $row['course']; ?>">
<br><br>

<button type="submit" name="update">
Update Student
</button>

</form>