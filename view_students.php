<?php

$conn = mysqli_connect("localhost","root","","student_db");

$query = "SELECT * FROM students";

if(isset($_POST['search']))
{
    $value = $_POST['search_value'];

    $query = "SELECT * FROM students
    WHERE name LIKE '%$value%'
    OR roll_no LIKE '%$value%'";
}

$data = mysqli_query($conn,$query);

?>

<h1>All Students</h1>
<form method="POST">

<input type="text"
name="search_value"
placeholder="Search Name or Roll">

<button type="submit" name="search">
Search
</button>

</form>

<br>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Roll</th>
    <th>Email</th>
    <th>Course</th>
    <th>Attendance</th>
    <th>Status</th>
    <th>Edit</th>
    <th>Delete</th>
</tr>

<?php

while($row = mysqli_fetch_assoc($data))
{
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['roll_no']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['course']; ?></td>
<td><?php echo $row['attendance']; ?>%</td>

<td>

<?php

if($row['attendance'] < 75)
{
    echo "Weak";
}
else
{
    echo "Good";
}

?>

</td>
<td>
    <a href="edit.php?id=<?php echo $row['id']; ?>">
        Edit
    </a>
</td>
<td>
    <a href="delete.php?id=<?php echo $row['id']; ?>">
        Delete
    </a>
</td>

</tr>

<?php
}
?>

</table>