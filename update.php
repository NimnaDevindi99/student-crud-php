<?php
include 'config.php';

if(isset($_POST['update'])) {
    $id = $_POST['studentID'];
    $fName = $_POST['firstName'];
    $lName = $_POST['lastName'];
    $email = $_POST['email'];
    $city = $_POST['city'];
    $cName = $_POST['courseName'];

    
    $sql = "UPDATE student SET 
            firstName='$fName', 
            lastName='$lName', 
            email='$email', 
            city='$city', 
            courseName='$cName' 
            WHERE studentID=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>