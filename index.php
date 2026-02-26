<?php 
include 'config.php'; 
?>

<h2>All Registered Students</h2>
<a href="add.php">Add New Student</a><br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Actions</th>
    </tr>

    <?php

    $sql = "SELECT * FROM student";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['studentID'] . "</td>"; 
            echo "<td>" . $row['firstName'] . "</td>";
            echo "<td>" . $row['lastName'] . "</td>";
            echo "<td>" . $row['email'] . "</td>";
            echo "<td>" . $row['courseName'] . "</td>";
            echo "<td>
                    <a href='edit.php?id=" . $row['studentID'] . "'>Edit</a> | 
                    <a href='delete.php?id=" . $row['studentID'] . "'>Delete</a>
                  </td>"; 
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='6'>No students found</td></tr>";
    }
    ?>
</table>