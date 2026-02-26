<?php 
include 'config.php'; 

if(isset($_POST['submit'])) {

    $fName = $_POST['firstName'];
    $lName = $_POST['lastName'];
    $bDate = $_POST['birthDate'];
    $email = $_POST['email'];
    $city = $_POST['city'];
    $cName = $_POST['courseName'];
    $eYear = $_POST['enrolledYear'];
    $cBy = $_POST['createdBy']; 


    $sql = "INSERT INTO student (firstName, lastName, birthDate, email, city, courseName, enrolledYear, createdBy) 
            VALUES ('$fName', '$lName', '$bDate', '$email', '$city', '$cName', '$eYear', '$cBy')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Student added successfully!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<h2>Add New Student</h2>
<form method="post">
    First Name: <input type="text" name="firstName" required><br><br>
    Last Name: <input type="text" name="lastName" required><br><br>
    Birth Date: <input type="text" name="birthDate"><br><br>
    Email: <input type="email" name="email"><br><br>
    City: <input type="text" name="city"><br><br>
    Course Name: <input type="text" name="courseName"><br><br>
    Enrolled Year: <input type="text" name="enrolledYear"><br><br>
    Created By: <input type="text" name="createdBy" required><br><br>
    <button type="submit" name="submit">Save Student</button>
</form>
<br>
<a href="index.php">Back to List</a>