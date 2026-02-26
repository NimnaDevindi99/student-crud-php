<?php
include 'config.php';


if(isset($_GET['id'])) {
    $id = $_GET['id'];

    
    $sql = "DELETE FROM student WHERE studentID = $id";

    if ($conn->query($sql) === TRUE) {
        
        header("Location: index.php");
        exit(); 
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    echo "ID not found in URL.";
}
?>