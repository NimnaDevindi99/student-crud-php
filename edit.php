<?php 
include 'config.php'; 
$id = $_GET['id'];


$sql = "SELECT * FROM student WHERE studentID = $id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<h2>Edit Student Details</h2>
<form action="update.php" method="post">
    <input type="hidden" name="studentID" value="<?php echo $row['studentID']; ?>">

    First Name: <input type="text" name="firstName" value="<?php echo $row['firstName']; ?>" required><br><br>
    Last Name: <input type="text" name="lastName" value="<?php echo $row['lastName']; ?>" required><br><br>
    Email: <input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>
    City: <input type="text" name="city" value="<?php echo $row['city']; ?>"><br><br>
    Course Name: <input type="text" name="courseName" value="<?php echo $row['courseName']; ?>"><br><br>

    <button type="submit" name="update">Update Student</button>
</form>